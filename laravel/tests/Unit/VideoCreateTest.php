<?php

namespace Tests\Unit;

use App\Services\Admin\VideoService;
use App\Services\Media\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Mockery;

class VideoCreateTest extends TestCase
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

    public function test_create_video_success()
    {
        //Fake files
        $videoFile = UploadedFile::fake()->create('video.mp4', 1024, 'video/mp4');
        $thumb1 = UploadedFile::fake()->image('thumb1.jpg');
        $thumb2 = UploadedFile::fake()->image('thumb2.jpg');

        //Fake request
        $requestMock = Mockery::mock('Illuminate\Http\Request');
        $requestMock->shouldReceive('only')->andReturn([
            'name' => 'Test Video',
            'description' => 'Test Description',
            'status' => 'draft',
        ]);
        $requestMock->shouldReceive('file')->with('video')->andReturn($videoFile);
        $requestMock->shouldReceive('hasFile')->with('thumbnails')->andReturn(true);
        $requestMock->shouldReceive('file')->with('thumbnails')->andReturn([$thumb1, $thumb2]);
        $requestMock->shouldReceive('input')->with('category_ids')->andReturn([1, 2]);

        //Fake Video instance (mock object, không DB)
        $videoInstance = new class {
            public $id = 1;
            public function categories() { return $this; }
            public function attach($ids) { return true; }
            public function thumbnails() { return $this; }
            public function createMany($arr) { return true; }
            public function logCreated() { return true; }
        };

        //Mock ImageService
        $imageServiceMock = Mockery::mock(ImageService::class);
        $imageServiceMock->shouldReceive('upload')->andReturnUsing(
            fn($folder, $file) => "mocked_path/{$file->getClientOriginalName()}"
        );
        $imageServiceMock->shouldReceive('uploadWebp')->andReturnUsing(
            fn($folder, $file) => "mocked_path/{$file->getClientOriginalName()}"
        );

        //Partial mock VideoService
        $videoService = Mockery::mock(VideoService::class, [$imageServiceMock])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();

        $videoService->shouldReceive('setupPayloadVideo')->andReturn(true);

        //Mock phần Video::create bên trong service
        $videoService->shouldReceive('Video::create')
            ->andReturn($videoInstance);

        //Run create()
        $result = $videoService->create($requestMock);

        //Assertions
        $this->assertTrue($result);
    }

    public function test_create_video_fails()
    {
        $videoFile = UploadedFile::fake()->create('video.mp4', 1024, 'video/mp4');
        //Fake request thiếu dữ liệu
        $requestMock = Mockery::mock('Illuminate\Http\Request');
        $requestMock->shouldReceive('only')->andReturn([]);
        $requestMock->shouldReceive('file')->with('video')->andReturn($videoFile);
        $requestMock->shouldReceive('hasFile')->with('thumbnails')->andReturn(false);
        $requestMock->shouldReceive('input')->with('category_ids')->andReturn([]);

        //Fake Video instance
        $videoInstance = new class {
            public $id = 1;
            public function categories() { return $this; }
            public function attach($ids) { return true; }
            public function thumbnails() { return $this; }
            public function createMany($arr) { return true; }
            public function logCreated() { return true; }
        };

        //Mock ImageService
        $imageServiceMock = Mockery::mock(ImageService::class);
        $imageServiceMock->shouldReceive('upload')->andReturnUsing(
            fn($folder, $file) => "mocked_path/{$file->getClientOriginalName()}"
        );

        //Partial mock VideoService
        $videoService = Mockery::mock(VideoService::class, [$imageServiceMock])
            ->makePartial()
            ->shouldAllowMockingProtectedMethods();

        // //Mock phần Video::create bên trong service
        // $videoService->shouldReceive('Video::create')
        //     ->andReturn($videoInstance);

        //Run create()
        $result = $videoService->create($requestMock);

        //Assertion: create sẽ trả về false do thiếu dữ liệu
        $this->assertFalse($result);
    }
}
