<?php

namespace Tests\Unit;

use App\Services\Admin\VideoService;
use App\Services\Media\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Mockery;

class VideoUpdateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_update_video_success()
    {
        // Fake files mới
        $videoFile = UploadedFile::fake()->create('video_new.mp4', 1024, 'video/mp4');
        $thumb1 = UploadedFile::fake()->image('thumb1.jpg');
        $thumb2 = UploadedFile::fake()->image('thumb2.jpg');

        // Fake request
        $requestMock = Mockery::mock('Illuminate\Http\Request');
        $requestMock->shouldReceive('only')->andReturn([
            'name' => 'Updated Video',
            'description' => 'Updated Description',
            'status' => 'published',
        ]);
        $requestMock->shouldReceive('file')->with('video')->andReturn($videoFile);
        $requestMock->shouldReceive('hasFile')->with('thumbnails')->andReturn(true);
        $requestMock->shouldReceive('file')->with('thumbnails')->andReturn([$thumb1, $thumb2]);
        $requestMock->shouldReceive('input')->with('category_ids')->andReturn([1, 2]);

        // Fake Video instance
        $videoInstance = new class {
            public $id = 1;
            public $url = 'mocked_path/video_old.mp4';
            public $thumbnails;

            public function __construct() {
                $this->thumbnails = collect([
                    (object)['id'=>1,'url'=>'mocked_path/thumb1.jpg'],
                    (object)['id'=>2,'url'=>'mocked_path/thumb2.jpg'],
                ]);
            }

            public function update($payload) { return true; }
            public function load($relation) { return $this; }
            public function categories() { return $this; }
            public function sync($ids) { return true; }
            public function thumbnails() { return $this; }
            public function createMany($arr) { return true; }
            public function toArrayWithRelations() { return ['id'=>1,'name'=>'Old Video']; }
            public function logUpdated($old,$new) { return true; }
        };

        // Mock ImageService
        $imageServiceMock = Mockery::mock(ImageService::class);
        $imageServiceMock->shouldReceive('upload')->andReturnUsing(
            fn($folder,$file) => "mocked_path/{$file->getClientOriginalName()}"
        );

        // Partial mock VideoService + mock private methods
        $videoService = Mockery::mock(VideoService::class, [$imageServiceMock])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();

        // Mock các private method để không chạy logic thật
        $videoService->shouldReceive('setupPayloadVideo')->andReturn([
            'name' => 'Updated Video',
            'description' => 'Updated Description',
            'status' => 'published',
            'url' => 'mocked_path/video_new.mp4',
        ]);

        $videoService->shouldReceive('setupPayloadThumbnails')->andReturnUsing(function() {
            // không làm gì cả
        });

        $videoService->shouldReceive('deleteOldFiles')->andReturn(true);

        // Chạy update
        $result = $videoService->update($videoInstance, $requestMock);

        $this->assertTrue($result);
    }

    public function test_update_video_fails()
    {
        $requestMock = Mockery::mock('Illuminate\Http\Request');
        $requestMock->shouldReceive('only')->andReturn([]);
        $requestMock->shouldReceive('file')->with('video')->andReturn(null);
        $requestMock->shouldReceive('hasFile')->with('thumbnails')->andReturn(false);
        $requestMock->shouldReceive('input')->with('category_ids')->andReturn([]);

        // Fake Video instance
        $videoInstance = new class {
            public $id = 1;
            public $thumbnails;

            public function __construct() {
                $this->thumbnails = collect([]);
            }

            public function update($payload) { return false; }
            public function load($relation) { return $this; }
            public function categories() { return $this; }
            public function sync($ids) { return true; }
            public function thumbnails() { return $this; }
            public function createMany($arr) { return true; }
            public function toArrayWithRelations() { return []; }
            public function logUpdated($old,$new) { return true; }
        };

        $imageServiceMock = Mockery::mock(ImageService::class);
        $imageServiceMock->shouldReceive('upload')->andReturn(null);

        $videoService = Mockery::mock(VideoService::class, [$imageServiceMock])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();

        $result = $videoService->update($videoInstance, $requestMock);

        $this->assertFalse($result);
    }
}
