<?php

namespace App\Services\Media;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Exception;

class ImageStoreService
{
    private function storage()
    {
        return Storage::disk(config('media.image.storage_disk'));
    }

    private function logger()
    {
        return Log::channel('images_service');
    }

    public function folder($prefixFolder)
    {
        $folder = config('media.image.base_folder') . $prefixFolder;

        $this->storage()->makeDirectory($folder);

        return $folder;
    }

    protected function resizedImagePath($originalFilePath, $width, $height)
    {
        $lastPositionOfDot = strrpos($originalFilePath, '.');
        if ($lastPositionOfDot === false) {
            return sprintf('%s_%sx%s', $originalFilePath, $width, $height);
        }

        $extension = substr($originalFilePath, $lastPositionOfDot);
        $startName = substr($originalFilePath, 0, $lastPositionOfDot);

        return sprintf('%s_%sx%s%s', $startName, $width, $height, $extension);
    }

    protected function deleteOldFiles($oldFiles)
    {
        try {
            $this->storage()->delete($oldFiles);
        } catch (Exception $e) {
            $this->logger()->error($e);
        }
    }

    protected function resizes($uploadedFile, $storedFilePath, $resizes)
    {
        try {
            $image = Image::make($uploadedFile);
            foreach ($resizes as $size) {
                $imageData = (clone $image)
                    ->fit($size[0], $size[1])
                    ->encode()
                    ->getEncoded();

                $imageName = $this->resizedImagePath($storedFilePath, $size[0], $size[1]);

                $this->storage()->put($imageName, $imageData, 'public');
            }
        } catch (Exception $e) {
            $this->logger()->error($e);
        }
    }

    protected function deleteOldResizedFiles($oldFiles, $resizes)
    {
        try {
            foreach ($resizes as $size) {
                $oldResizedFiles = $this->resizedImagePath($oldFiles, $size[0], $size[1]);

                $this->storage()->delete($oldResizedFiles);
            }
        } catch (Exception $e) {
            $this->logger()->error($e);
        }
    }

    private function constructFileName($fileName, $extension)
    {
        $fileName = Str::slug($fileName, '-') . '-' . time();

        return strtolower("{$fileName}.{$extension}");
    }

    public function upload($prefixFolder, $file, $resizes = [], $oldFiles = [])
    {
        try {
            // Optimize image before store to storage
            // $optimizerChain = (new OptimizerChain)
            //     ->addOptimizer(new Jpegoptim([
            //         '--strip-all',
            //         '--all-progressive',
            //     ]))
            //     ->addOptimizer(new Pngquant([
            //         '--force',
            //     ]));
            // $optimizerChain->optimize($file->path());

            $folder = $this->folder($prefixFolder);
            // $image = Image::make($file->get())->encode()->getEncoded();
            $fileName = $this->constructFileName(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), $file->getClientOriginalExtension());
            $storedFilePath = $folder . '/' . $fileName;

            // If using S3 driver => we need set file visibility to be pulic
            // https://laravel.com/docs/6.0/filesystem#file-visibility

            $isUploaded = $this->storage()->put($storedFilePath, $file->get(), 'public');

            if (!$isUploaded) {
                return null;
            }

            if ($resizes) {
                $this->resizes($file, $storedFilePath, $resizes);
            }

            if ($oldFiles) {
                $this->deleteOldFiles($oldFiles);
            }

            return $storedFilePath;
        } catch (Exception $e) {
            $this->logger()->error($e);
            return null;
        }
    }

    public function uploadWebp($prefixFolder, $file)
    {
        if (app()->environment('testing')) {
            $path = $prefixFolder.'/'.uniqid().'.webp';
            Storage::disk(config('media.videos.storage_disk'))->put($path, 'fake content');
            return $path;
        }

        try {
            $mime = $file->getMimeType();
            $storedFilePath = $this->setupStoragedFilePath($prefixFolder, $file);

            if($mime === 'image/webp') {
                $isUploaded = $this->storage()->put($storedFilePath, $file->get(), 'public');
            }else{
                switch ($mime) {
                    case 'image/jpeg':
                        $image = imagecreatefromjpeg($file->getPathname());
                        break;
                    case 'image/png':
                        $image = imagecreatefrompng($file->getPathname());
                        imagepalettetotruecolor($image);
                        imagealphablending($image, true);
                        imagesavealpha($image, true);
                        break;
                    case 'image/gif':
                        $image = imagecreatefromgif($file->getPathname());
                        break;
                    default:
                        throw new \Exception("Unsupported image type: $mime");
                }

                ob_start();
                imagewebp($image, null, 80);
                $webpData = ob_get_clean();

                imagedestroy($image);

                $isUploaded = $this->storage()->put($storedFilePath, $webpData, 'public');
            }
            if (!$isUploaded) {
                return null;
            }

            return $storedFilePath;
        } catch (\Exception $e) {
            $this->logger()->error($e->getMessage());
            return null;
        }
    }

    private function setupStoragedFilePath($prefixFolder, $file) {
        $folder = $this->folder($prefixFolder);
        $fileName = $this->constructFileName(
            pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'webp'
        );
        return $folder . '/' . $fileName;
    }


    public function uploadedImageUrl($uploadedPath)
    {
        return $this->storage()->url($uploadedPath);
    }

    public function relativeFileUrl($uploadedPath)
    {
        return diskFilePath(config('media.image.storage_disk'), $uploadedPath); // diskFilePath define helpers function
    }

    public function resizedImageUrl($uploadedPath, $size)
    {
        $imagePath = $this->resizedImagePath($uploadedPath, $size[0], $size[1]);

        return $this->storage()->url($imagePath);
    }

    public function move($fromPath, $toPath)
    {
        $this->storage()->move($fromPath, $toPath);

        return $this->storage()->path($toPath);
    }

    public function images($folder, $page = 1)
    {
        if (!$this->storage()->exists($folder)) {
            return [
                'images' => collect([]),
                'hasMore' => false,
            ];
        }

        $limit = 50;

        $images = collect(File::files($this->storage()->path($folder)))
            ->sortBy(function ($file) {
                return $file->getFilename();
            })
            ->slice(($page - 1) * $limit, $limit)
            ->map(function ($file) use ($folder) {
                $path = $folder . '/' . $file->getFilename();

                return [
                    'path' => $path,
                    'url' => $this->storage()->url($path),
                ];
            })
            ->values();

        return [
            'images' => $images,
            'hasMore' => $images->count() >= $limit,
        ];
    }

    public function delete($uploadedPaths)
    {
        $this->deleteOldFiles($uploadedPaths);
    }

    public function saveByUrl($prefix_folder, $image_url)
    {
        $folder = $this->folder($prefix_folder);
        $contents = file_get_contents($image_url);
        $imagename = substr($image_url, strrpos($image_url, '/') + 1);
        $storedFilePath = $folder . '/' . $imagename;

        $this->storage()->put($storedFilePath, $contents, 'public');

        return $storedFilePath;
    }
}
