<?php

namespace Tests\Feature\Admin\Video;

use App\Models\Category;
use Tests\TestCase;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CreateVideoTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guest_cannot_access_create_video()
    {
        $response = $this->post(route('admin.videos.store'), [
            'name' => 'Test Video',
            'url' => 'videos/test.mp4',
        ]);

        $response->assertRedirect('/auth/login/');
    }

    /** @test */
    public function user_can_create_video()
    {
        $disk = config('media.videos.storage_disk');
        Storage::fake($disk);

        $admin = User::factory()->create();
        $this->actingAs($admin);
        $categories = Category::factory()->count(2)->create();
        $videoFile = UploadedFile::fake()->create('test_video.mp4', 1000, 'video/mp4');

        $thumbnailFile1 = UploadedFile::fake()->image('thumb1.jpg');
        $thumbnailFile2 = UploadedFile::fake()->image('thumb2.jpg');

        $payload = [
            'name' => 'Video Test',
            'description' => 'Test description',
            'status' => Video::STATUS_DRAFT,
            'video' => $videoFile,
            'thumbnails' => [
                $thumbnailFile1,
                $thumbnailFile2,
            ],
            'category_ids' => $categories->pluck('id')->toArray(),
        ];

        $response = $this->post(route('admin.videos.store'), $payload);

        $response->assertRedirect(route('admin.videos.index'));

        $this->assertDatabaseHas('videos', [
            'name' => 'Video Test',
            'status' => Video::STATUS_DRAFT,
        ]);

        $this->assertDatabaseCount('video_thumbnails', 2);
        $this->assertDatabaseCount('category_video', 2);
        $video = Video::where('name', 'Video Test')->first();

        // Kiểm tra file video đã upload (lấy đường dẫn từ DB)
        Storage::disk($disk)->assertExists($video->url);

        // Kiểm tra file thumbnails đã upload
        foreach ($video->thumbnails as $thumbnail) {
            Storage::disk($disk)->assertExists($thumbnail->url);
        }
    }
}
