<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Events\PostPublished;
use App\Events\PostScheduled;
use App\Events\PostUnpublished;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class PostManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_posts(): void
    {
        $this->get(route('admin.posts.index'))->assertRedirect(route('login'));
        $this->post(route('admin.posts.store'), $this->validPayload())->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_a_draft(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('admin.posts.store'), $this->validPayload([
            'action' => 'save',
        ]));

        $response->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->sole();

        $this->assertSame($user->getKey(), $post->user_id);
        $this->assertSame(PostStatus::Draft, $post->status);
        $this->assertNull($post->published_at);
        $this->assertSame('kak-sozdat-blog-na-laravel', $post->slug);
    }

    public function test_user_can_publish_a_post(): void
    {
        Event::fake([PostPublished::class]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.posts.store'), $this->validPayload(['action' => 'publish']))
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->sole();

        $this->assertSame(PostStatus::Published, $post->status);
        $this->assertNotNull($post->published_at);
        Event::assertDispatched(PostPublished::class, fn (PostPublished $event) => $event->post->is($post));
    }

    public function test_user_can_schedule_a_post(): void
    {
        Event::fake([PostScheduled::class]);

        $user = User::factory()->create();
        $publishAt = now()->addDay()->startOfMinute();

        $this->actingAs($user)
            ->post(route('admin.posts.store'), $this->validPayload([
                'action' => 'schedule',
                'published_at' => $publishAt->format('Y-m-d\TH:i'),
            ]))
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->sole();

        $this->assertSame(PostStatus::Scheduled, $post->status);
        $this->assertTrue($post->published_at->equalTo($publishAt));
        Event::assertDispatched(PostScheduled::class, fn (PostScheduled $event) => $event->post->is($post));
    }

    public function test_user_can_unpublish_a_post(): void
    {
        Event::fake([PostUnpublished::class]);

        $post = Post::factory()->published()->create();

        $this->actingAs($post->author)
            ->patch(route('admin.posts.unpublish', $post))
            ->assertRedirect();

        $post->refresh();

        $this->assertSame(PostStatus::Draft, $post->status);
        $this->assertNull($post->published_at);
        Event::assertDispatched(PostUnpublished::class, fn (PostUnpublished $event) => $event->post->is($post));
    }

    public function test_user_cannot_manage_someone_elses_post(): void
    {
        $post = Post::factory()->create();
        $intruder = User::factory()->create();

        $this->actingAs($intruder)
            ->get(route('admin.posts.edit', $post))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put(route('admin.posts.update', $post), $this->validPayload())
            ->assertForbidden();

        $this->actingAs($intruder)
            ->delete(route('admin.posts.destroy', $post))
            ->assertForbidden();
    }

    public function test_user_can_update_and_delete_own_post(): void
    {
        $post = Post::factory()->create();
        $author = $post->author;

        $this->actingAs($author)
            ->put(route('admin.posts.update', $post), $this->validPayload([
                'title' => 'Обновлённый заголовок',
                'action' => 'save',
            ]))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertSame('Обновлённый заголовок', $post->refresh()->title);

        $this->actingAs($author)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertModelMissing($post);
    }

    public function test_public_site_only_shows_published_posts(): void
    {
        $published = Post::factory()->published()->create(['title' => 'Опубликованная статья']);
        $draft = Post::factory()->draft()->create(['title' => 'Секретный черновик']);

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Опубликованная статья')
            ->assertDontSee('Секретный черновик');

        $this->get(route('posts.show', $published))->assertOk();
        $this->get(route('posts.show', $draft))->assertNotFound();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return [
            'title' => 'Как создать блог на Laravel',
            'excerpt' => 'Короткое описание статьи.',
            'body' => 'Достаточно длинный текст публикации для успешной валидации.',
            'action' => 'save',
            ...$overrides,
        ];
    }
}
