<?php

namespace App\Jobs;

use App\Models\Video;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use FFMpeg\Format\Video\X264;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessConvertVideoHLS implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $storedFilePath;
    protected $videoId;

    public function __construct($storedFilePath, $videoId = null)
    {
        $this->storedFilePath = $storedFilePath;
        $this->videoId = $videoId;
    }

    public function handle()
    {
        $fileName = pathinfo($this->storedFilePath, PATHINFO_FILENAME);
        $resolutions = [
            '180p'  => ['width' => 320, 'height' => 180, 'bitrate' => 300],
            '360p'  => ['width' => 640, 'height' => 360, 'bitrate' => 800],
            '720p'  => ['width' => 1280, 'height' => 720, 'bitrate' => 2000],
            '1080p' => ['width' => 1920, 'height' => 1080, 'bitrate' => 5000],
        ];

        try {
            // Lấy video
            $video = $this->videoId
                ? Video::find($this->videoId)
                : Video::where('url', $this->storedFilePath)->first();

            if (!$video) {
                Log::error("Video not found: " . $this->storedFilePath);
                return;
            }

            $inputPath = Storage::disk('public')->path($this->storedFilePath);
            $media = FFMpeg::fromDisk('public')->open($this->storedFilePath);
            $streams = $media->getStreams();
            $format = $media->getFormat();

            // Get stream original video
            $videoStream = collect($streams)->first(fn($s) => $s->get('codec_type') === 'video');
            if (!$videoStream) {
                $video->update(attributes: ['status' => 'error_converted']);
                return;
            }

            $originalHeight = $videoStream->get('height');
            $originalWidth = $videoStream->get('width');
            $duration = $videoStream->get('duration') ?? $format->get('duration');
            $bitRate = $videoStream->get('bit_rate') ?? $format->get('bit_rate');
            $codecName = $videoStream->get('codec_name');
            $fileSizeBytes = $format->get('size');

            unset($media, $streams, $videoStream, $format);
            gc_collect_cycles();
            // resolutions <= original video
            $availableResolutions = array_filter($resolutions, fn($cfg) => $cfg['height'] <= $originalHeight);
            if (empty($availableResolutions)) {
                Log::error("No available resolutions for video: " . $this->storedFilePath);
                $video->update(['status' => 'error_converted']);
                return;
            }

            $availableQualities = array_keys($availableResolutions);

            // Create folder HLS
            $hlsBasePath = Storage::disk('hls')->path($fileName);
            Storage::disk('hls')->makeDirectory($fileName);
            foreach ($availableResolutions as $quality => $cfg) {
                Storage::disk('hls')->makeDirectory("{$fileName}/{$quality}");
            }

            // Build filter_complex
            $filterComplex = "";
            $i = 0;
            foreach ($availableResolutions as $quality => $cfg) {
                $filterComplex .= "[0:v]scale={$cfg['width']}:{$cfg['height']}[v{$i}];";
                $i++;
            }
            $filterComplex = rtrim($filterComplex, ';');

            // Build FFmpeg command multi HLS
            $ffmpegCmd = [
                'ffmpeg',
                '-i', $inputPath,
                '-filter_complex', $filterComplex,
                '-preset', 'ultrafast',
                '-tune', 'fastdecode',
                '-crf', '25',
                '-threads', '2',
                '-movflags', '+faststart',
                '-x264-params', 'ref=2:bframes=0:keyint=30:min-keyint=30'
            ];

            $i = 0;
            foreach ($availableResolutions as $quality => $cfg) {
                $ffmpegCmd[] = '-map';
                $ffmpegCmd[] = "[v{$i}]";
                $ffmpegCmd[] = '-map';
                $ffmpegCmd[] = '0:a?';
                $ffmpegCmd[] = '-c:v:' . $i;
                $ffmpegCmd[] = 'libx264';
                $ffmpegCmd[] = '-b:v:' . $i;
                $ffmpegCmd[] = $cfg['bitrate'] . 'k';
                $ffmpegCmd[] = '-maxrate:' . $i;
                $ffmpegCmd[] = intval($cfg['bitrate'] * 1.2) . 'k';
                $ffmpegCmd[] = '-bufsize:' . $i;
                $ffmpegCmd[] = intval($cfg['bitrate'] * 2) . 'k';
                $ffmpegCmd[] = '-c:a:' . $i;
                $ffmpegCmd[] = 'aac';
                $ffmpegCmd[] = '-b:a:' . $i;
                $ffmpegCmd[] = '96k';

                $ffmpegCmd[] = '-f';
                $ffmpegCmd[] = 'hls';
                $ffmpegCmd[] = '-hls_time';
                $ffmpegCmd[] = '10';
                $ffmpegCmd[] = '-hls_list_size';
                $ffmpegCmd[] = '0';
                $ffmpegCmd[] = '-hls_playlist_type';
                $ffmpegCmd[] = 'vod';
                $ffmpegCmd[] = '-hls_segment_filename';
                $ffmpegCmd[] = "{$hlsBasePath}/{$quality}/segment_%03d.ts";
                $ffmpegCmd[] = "{$hlsBasePath}/{$quality}/{$quality}.m3u8";

                $i++;
            }

            $ffmpegCmd[] = '-y';

            // Run FFmpeg
            $process = new \Symfony\Component\Process\Process($ffmpegCmd);
            $process->setTimeout(10800);
            $process->run();

            // Create master playlist
            $masterPlaylistContent = "#EXTM3U\n#EXT-X-VERSION:3\n\n";
            foreach ($availableResolutions as $quality => $cfg) {
                $bandwidth = $cfg['bitrate'] * 1000;
                $masterPlaylistContent .= "#EXT-X-STREAM-INF:BANDWIDTH={$bandwidth},RESOLUTION={$cfg['width']}x{$cfg['height']}\n";
                $masterPlaylistContent .= "{$quality}/{$quality}.m3u8\n\n";
            }
            Storage::disk('hls')->put("{$fileName}/master.m3u8", $masterPlaylistContent);

            // Update database
            $video->update([
                'size' => $fileSizeBytes,
                'duration' => $duration,
                'metadata' => [
                    'original_resolution' => ['width' => $originalWidth, 'height' => $originalHeight],
                    'bit_rate' => $bitRate,
                    'codec_name' => $codecName,
                    'available_qualities' => $availableQualities,
                    'available_resolutions' => $availableResolutions,
                    'converted_at' => now()->toISOString()
                ],
                'status' => 'converted'
            ]);

            // Dispatch check segment
            ProcessCheckSegment::dispatch("{$fileName}/master.m3u8", $video->id);

        } catch (\Exception $e) {
            if (isset($video)) {
                $video->update(['status' => 'error_converted']);
            }
            Log::error("HLS convert failed: " . $e->getMessage());
        }
    }
}
