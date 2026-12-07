<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Events\PostPublished;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ScheduledPublicationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_command_publishes_only_posts_whose_time_has_come(): void
    {
        Carbon::setTestNow('2026-06-01 12:00:00');
        Event::fake([PostPublished::class]);

        $due = Post::factory()->scheduled()->create([
            'title' => 'Пора публиковать',
            'published_at' => now()->subMinutes(5),
        ]);

        $scheduledForFuture = Post::factory()->scheduled()->create([
            'title' => 'Ещё рано',
            'published_at' => now()->addHour(),
        ]);

        $draft = Post::factory()->draft()->create();

        $this->artisan('posts:publish-scheduled')
            ->expectsOutput('Published posts: 1.')
            ->assertSuccessful();

        $this->assertSame(PostStatus::Published, $due->refresh()->status);
        $this->assertSame(PostStatus::Scheduled, $scheduledForFuture->refresh()->status);
        $this->assertSame(PostStatus::Draft, $draft->refresh()->status);

        Event::assertDispatchedTimes(PostPublished::class, 1);
        Event::assertDispatched(PostPublished::class, fn (PostPublished $event) => $event->post->is($due));
    }

    public function test_command_does_nothing_when_no_posts_are_due(): void
    {
        Carbon::setTestNow('2026-06-01 12:00:00');

        Post::factory()->scheduled()->create(['published_at' => now()->addHour()]);

        $this->artisan('posts:publish-scheduled')
            ->expectsOutput('No posts are due for publication.')
            ->assertSuccessful();
    }

    public function test_dry_run_does_not_change_posts(): void
    {
        Carbon::setTestNow('2026-06-01 12:00:00');

        $post = Post::factory()->scheduled()->create([
            'published_at' => now()->subMinute(),
        ]);

        $this->artisan('posts:publish-scheduled', ['--dry-run' => true])
            ->assertSuccessful();

        $this->assertSame(PostStatus::Scheduled, $post->refresh()->status);
    }

    public function test_command_is_scheduled_to_run_every_minute(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('posts:publish-scheduled')
            ->assertSuccessful();
    }
}
