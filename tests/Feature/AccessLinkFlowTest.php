<?php

namespace Tests\Feature;

use App\Contracts\RandomNumberGenerator;
use App\Models\AccessLink;
use App\Models\LuckyAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Random\RandomException;
use Tests\TestCase;

class AccessLinkFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verify registration creates a user and redirects to a unique access link.
     */
    public function test_user_can_register_and_receive_unique_access_link(): void
    {
        $response = $this->post(route('registration.store'), [
            'username' => 'john',
            'phone_number' => '+1234567890',
        ]);

        $accessLink = AccessLink::query()->firstOrFail();

        $response->assertRedirect(route('access-links.show', ['token' => $accessLink->token]));
        $this->assertDatabaseHas('users', [
            'username' => 'john',
            'phone_number' => '+1234567890',
        ]);
        $this->assertTrue($accessLink->expires_at->isSameSecond(now()->addDays(7)));
    }

    /**
     * Verify expired links are rejected with HTTP 410.
     */
    public function test_access_link_page_is_rejected_after_expiration(): void
    {
        $accessLink = $this->accessLink(['expires_at' => now()->subSecond()]);

        $this->get(route('access-links.show', ['token' => $accessLink->token]))
            ->assertGone();
    }

    /**
     * Verify deactivation prevents subsequent API usage of the same link.
     */
    public function test_access_link_can_be_deactivated(): void
    {
        $accessLink = $this->accessLink();

        $this->postJson(route('api.links.deactivate', ['token' => $accessLink->token]))
            ->assertOk()
            ->assertJsonPath('message', 'The link has been deactivated.');

        $this->assertNotNull($accessLink->fresh()->deactivated_at);

        $this->postJson(route('api.links.lucky', ['token' => $accessLink->token]))
            ->assertGone();
    }

    /**
     * Verify regeneration creates a replacement token and retires the old link.
     */
    public function test_access_link_can_be_regenerated_and_old_link_stops_working(): void
    {
        $accessLink = $this->accessLink();

        $response = $this->postJson(route('api.links.regenerate', ['token' => $accessLink->token]))
            ->assertOk()
            ->assertJsonStructure(['data' => ['token', 'url', 'expires_at']]);

        $newToken = $response->json('data.token');

        $this->assertNotSame($accessLink->token, $newToken);
        $this->assertNotNull($accessLink->fresh()->deactivated_at);
        $this->assertDatabaseHas('access_links', ['token' => $newToken]);

        $this->get(route('access-links.show', ['token' => $accessLink->token]))
            ->assertGone();
    }

    /**
     * Verify the lucky endpoint persists and returns the calculated attempt.
     */
    public function test_lucky_endpoint_creates_attempt_with_generated_number(): void
    {
        $this->app->bind(RandomNumberGenerator::class, fn () => new class implements RandomNumberGenerator
        {
            /**
             * Return a fixed winning number for deterministic HTTP testing.
             */
            public function generate(int $min, int $max): int
            {
                return 800;
            }
        });

        $accessLink = $this->accessLink();

        $this->postJson(route('api.links.lucky', ['token' => $accessLink->token]))
            ->assertCreated()
            ->assertJsonPath('data.random_number', 800)
            ->assertJsonPath('data.result', LuckyAttempt::RESULT_WIN)
            ->assertJsonPath('data.win_amount', 400);

        $this->assertDatabaseHas('lucky_attempts', [
            'access_link_id' => $accessLink->id,
            'random_number' => 800,
            'result' => LuckyAttempt::RESULT_WIN,
            'win_amount' => 400,
        ]);
    }

    /**
     * Verify history returns only the latest three lucky attempts.
     */
    public function test_history_returns_latest_three_lucky_attempts(): void
    {
        $accessLink = $this->accessLink();

        foreach ([100, 200, 300, 400] as $index => $number) {
            $accessLink->luckyAttempts()->create([
                'random_number' => $number,
                'result' => LuckyAttempt::RESULT_WIN,
                'win_amount' => 10,
                'created_at' => now()->addMinutes($index),
                'updated_at' => now()->addMinutes($index),
            ]);
        }

        $this->getJson(route('api.links.history', ['token' => $accessLink->token]))
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('data.0.random_number', 400)
            ->assertJsonPath('data.1.random_number', 300)
            ->assertJsonPath('data.2.random_number', 200);
    }

    /**
     * Create a persisted access link for feature tests.
     *
     * @param  array<string, mixed>  $attributes
     *
     * @throws RandomException
     */
    private function accessLink(array $attributes = []): AccessLink
    {
        $user = User::factory()->create();

        return AccessLink::query()->create(array_merge([
            'user_id' => $user->id,
            'token' => 'token-'.bin2hex(random_bytes(8)),
            'expires_at' => now()->addDays(7),
        ], $attributes));
    }
}
