<?php

namespace Tests\Feature\Video;

use Tests\TestCase;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DeleteVideoTest extends TestCase
{
    // use RefreshDatabase;

    /** @test */
    public function guest_cannot_delete_video()
    {
        $video = Video::factory()->create();

        $response = $this->delete("/admin/videos/{$video->id}");

        $response->assertRedirect('/auth/login');
    }

    /** @test */
    public function user_can_soft_delete_video()
    {
        $user = User::factory()->create();
        auth()->login($user);

        $video = Video::factory()->create(['user_id' => $user->id]);
        $category1 = \App\Models\Category::factory()->create();
        $category2 = \App\Models\Category::factory()->create();
        $thumbnail1 = $video->thumbnails()->create(['url' => 'thumb1.jpg', 'order' => 1]);
        $thumbnail2 = $video->thumbnails()->create(['url' => 'thumb2.jpg', 'order' => 2]);
        $video->categories()->attach([$category1->id, $category2->id]);
        $response = $this->delete(route('admin.videos.destroy', $video));

        $response->assertRedirect(route('admin.videos.index'));

        $this->assertSoftDeleted($video);

        $this->assertDatabaseHas('video_thumbnails', [
            'id' => $thumbnail1->id,
            'video_id' => $video->id
        ]);

        $this->assertDatabaseHas('video_thumbnails', [
            'id' => $thumbnail2->id,
            'video_id' => $video->id
        ]);

        $this->assertDatabaseHas('category_video', [
            'category_id' => $category1->id,
            'video_id' => $video->id
        ]);

        $this->assertDatabaseHas('category_video', [
            'category_id' => $category2->id,
            'video_id' => $video->id
        ]);

        $this->assertEquals(2, $video->thumbnails()->count());
        $this->assertEquals(2, $video->categories()->count());
    }
}
