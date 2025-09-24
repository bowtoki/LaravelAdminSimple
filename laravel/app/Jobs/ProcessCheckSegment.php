<?php

namespace App\Jobs;

use App\Models\Video;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProcessCheckSegment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $m3u8Path;
    protected $videoId;

    public function __construct($m3u8Path, $videoId = null)
    {
        $this->m3u8Path = $m3u8Path;
        $this->videoId = $videoId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $masterContent = Storage::disk('hls')->get($this->m3u8Path);
            $variantPlaylists = $this->parseMasterPlaylist($masterContent);
            if (!$this->checkAllVariants($variantPlaylists)) {
                $this->handleError("Not all resolutions were generated");
                return;
            }
            $allVariantsValid = true;
            $variantErrors = [];
            foreach ($variantPlaylists as $variant) {
                $variantPath = dirname($this->m3u8Path) . '/' . $variant;
                if (!$this->checkVariantPlaylist($variantPath)) {
                    $allVariantsValid = false;
                    $variantErrors[] = "Variant {$variant} is incomplete or missing";
                }
            }

            if ($allVariantsValid) {
                $this->handleSuccess();
            } else {
                $this->handleError("Some variant playlists are incomplete: " . implode(', ', $variantErrors));
            }

        } catch (\Throwable $th) {
            $this->handleError($th->getMessage());
        }
    }

    private function parseMasterPlaylist(string $content): array
    {
        $variants = [];
        $lines = explode("\n", trim($content));

        foreach ($lines as $line) {
            $line = trim($line);
            if (strpos($line, '.m3u8') !== false &&
                !strpos($line, 'master.m3u8') &&
                !empty($line) &&
                !str_starts_with($line, '#')) {
                $variants[] = $line;
            }
        }

        return $variants;
    }

    private function checkVariantPlaylist(string $variantPath): bool
    {
        try {
            if (!Storage::disk('hls')->exists($variantPath)) {
                Log::error("Variant playlist not found: " . $variantPath);
                return false;
            }

            $variantContent = Storage::disk('hls')->get($variantPath);
            $lines = explode("\n", trim($variantContent));

            $segmentFiles = [];
            $hasEndList = false;

            foreach ($lines as $line) {
                $line = trim($line);

                if (strpos($line, '.ts') !== false && !str_starts_with($line, '#')) {
                    $segmentFiles[] = $line;
                }

                if (strpos($line, '#EXT-X-ENDLIST') !== false) {
                    $hasEndList = true;
                }
            }

            Log::info("Variant {$variantPath} has " . count($segmentFiles) . " segments, ENDLIST: " . ($hasEndList ? 'YES' : 'NO'));

            $directory = dirname($variantPath);
            $allSegmentsExist = true;

            foreach ($segmentFiles as $segment) {
                $segmentPath = $directory . '/' . $segment;

                if (!Storage::disk('hls')->exists($segmentPath)) {
                    Log::error("Segment file missing: " . $segmentPath);
                    $allSegmentsExist = false;
                    break;
                }

                $size = Storage::disk('hls')->size($segmentPath);
                if ($size == 0) {
                    Log::error("Segment file is empty: " . $segmentPath);
                    $allSegmentsExist = false;
                    break;
                }
            }

            return $allSegmentsExist && $hasEndList;

        } catch (\Throwable $th) {
            Log::error("Error checking variant {$variantPath}: " . $th->getMessage());
            return false;
        }
    }

    private function handleSuccess(): void
    {
        if ($this->videoId) {
            $video = Video::find($this->videoId);
            if ($video) {
                $video->update(['status' => 'ready']);
            }
        }
    }

    private function checkAllVariants(array $variants): bool
    {
        return !empty($variants);
    }

    private function handleError(string $message): void
    {
        if ($this->videoId) {
            $video = Video::find($this->videoId);
            if ($video) {
                $video->update(['status' => 'error_converted']);
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        $this->handleError("Job failed: " . $exception->getMessage());
    }
}
