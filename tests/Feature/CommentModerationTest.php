<?php

namespace Tests\Feature;

use App\Enums\CommentStatus;
use App\Events\CommentApproved;
use App\Mail\CommentModerated;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Notifications\CommentAwaitingModeration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_comment_on_published_post_is_created_as_pending_and_notifies_moderators(): void
    {
        Notification::fake();

        $post = Post::factory()->published()->create();
        $admin = User::factory()->admin()->create();

        $this->post(route('comments.store', $post), $this->validCommentPayload([
            'status' => CommentStatus::Approved->value,
        ]))->assertRedirect();

        $comment = Comment::query()->sole();

        $this->assertSame(CommentStatus::Pending, $comment->status);
        $this->assertSame($post->getKey(), $comment->post_id);

        Notification::assertSentTo($admin, CommentAwaitingModeration::class);
    }

    public function test_comment_cannot_be_left_on_a_draft(): void
    {
        $post = Post::factory()->draft()->create();

        $this->post(route('comments.store', $post), $this->validCommentPayload())
            ->assertNotFound();

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_only_approved_comments_are_visible_on_the_post_page(): void
    {
        $post = Post::factory()->published()->create();

        Comment::factory()->approved()->for($post)->create([
            'body' => 'Одобренный комментарий читателя.',
        ]);

        Comment::factory()->for($post)->create([
            'body' => 'Комментарий, который ещё ждёт модерации.',
        ]);

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee('Одобренный комментарий читателя.')
            ->assertDontSee('Комментарий, который ещё ждёт модерации.');
    }

    public function test_admin_can_approve_a_comment(): void
    {
        Event::fake([CommentApproved::class]);

        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.comments.approve', $comment))
            ->assertRedirect();

        $comment->refresh();

        $this->assertSame(CommentStatus::Approved, $comment->status);
        $this->assertSame($admin->getKey(), $comment->moderated_by);
        $this->assertNotNull($comment->moderated_at);
        Event::assertDispatched(CommentApproved::class, fn (CommentApproved $event) => $event->comment->is($comment));
    }

    public function test_admin_can_reject_a_comment_and_the_author_is_notified_by_email(): void
    {
        Mail::fake();

        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($admin)
            ->patch(route('admin.comments.reject', $comment))
            ->assertRedirect();

        $this->assertSame(CommentStatus::Rejected, $comment->refresh()->status);

        Mail::assertSent(
            CommentModerated::class,
            fn (CommentModerated $mail) => $mail->comment->is($comment) && $mail->approved === false,
        );
    }

    public function test_regular_user_cannot_moderate_comments(): void
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($user)->get(route('admin.comments.index'))->assertForbidden();
        $this->actingAs($user)->patch(route('admin.comments.approve', $comment))->assertForbidden();
        $this->actingAs($user)->patch(route('admin.comments.reject', $comment))->assertForbidden();
        $this->actingAs($user)->delete(route('admin.comments.destroy', $comment))->assertForbidden();
    }

    public function test_admin_can_delete_a_comment(): void
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.comments.destroy', $comment))
            ->assertRedirect();

        $this->assertModelMissing($comment);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validCommentPayload(array $overrides = []): array
    {
        return [
            'author_name' => 'Иван Петров',
            'author_email' => 'ivan@example.com',
            'body' => 'Отличная статья, спасибо за подробности!',
            ...$overrides,
        ];
    }
}
