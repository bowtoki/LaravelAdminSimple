<?php

namespace Tests\Feature\Admin\Video;

use App\Models\Category;
use Tests\TestCase;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class updateVideoTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guest_cannot_access_update_video()
    {
        $video = Video::factory()->create();

        $payload = [
            'name' => 'Updated Video Name',
            'description' => 'Updated description',
            'status' => Video::STATUS_DRAFT,
        ];

        $response = $this->put(route('admin.videos.update', $video->id), $payload);

        $response->assertRedirect('/auth/login/');
    }

    /** @test */
    public function user_can_update_video()
    {
        $disk = config('media.videos.storage_disk');
        Storage::fake($disk);

        $admin = User::factory()->create();
        $categories = Category::factory()->count(2)->create();
        $this->actingAs($admin);

        $video = Video::factory()->create([
            'name' => 'Old Video',
            'url' => 'old_video.mp4',
        ]);

        $newVideoFile = UploadedFile::fake()->create('new_video.mp4', 1000, 'video/mp4');
        $newThumbnail1 = UploadedFile::fake()->image('new_thumb1.jpg');
        $newThumbnail2 = UploadedFile::fake()->image('new_thumb2.jpg');

        $payload = [
            'name' => 'Updated Video Name',
            'description' => 'Updated description',
            'status' => Video::STATUS_DRAFT,
            'video' => $newVideoFile,
            'thumbnails' => [
                $newThumbnail1,
                $newThumbnail2,
            ],
            'all_thumbnail' => json_encode([]),
            'category_ids' => $categories->pluck('id')->toArray(),
        ];

        $response = $this->put(route('admin.videos.update', $video->id), $payload);
        $response->assertRedirect(route('admin.videos.index'));

        $this->assertDatabaseHas('videos', [
            'id' => $video->id,
            'name' => 'Updated Video Name',
            'status' => Video::STATUS_DRAFT,
        ]);

        $this->assertDatabaseCount('video_thumbnails', 2);
        foreach ($categories as $category) {
            $this->assertDatabaseHas('category_video', [
                'category_id' => $category->id,
                'video_id' => $video->id,
            ]);
        }
        $video = $video->fresh();

        Storage::disk($disk)->assertExists($video->url);

        foreach ($video->thumbnails as $thumbnail) {
            Storage::disk($disk)->assertExists($thumbnail->url);
        }
    }
}
