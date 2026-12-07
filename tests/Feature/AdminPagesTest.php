<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_render_successfully(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->published()->for($admin, 'author')->create();

        Comment::factory()->for($post)->create();

        $this->actingAs($admin)->get(route('admin.posts.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.posts.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.posts.edit', $post))->assertOk();
        $this->actingAs($admin)->get(route('admin.comments.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.comments.index', ['status' => 'pending']))->assertOk();
    }

    public function test_guest_pages_render_successfully(): void
    {
        $this->get(route('posts.index'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }
}
