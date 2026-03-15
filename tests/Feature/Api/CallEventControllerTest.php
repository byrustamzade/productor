<?php

namespace Tests\Feature\Api;

use App\Jobs\Api\LogCallEventsJob;
use App\Models\ApiUser;
use App\Services\Api\RabbitMQCallEventService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Mockery\MockInterface;
use Tests\TestCase;

class CallEventControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_store_call_event_successfully()
    {
        Queue::fake();

        $this->mock(RabbitMQCallEventService::class, function (MockInterface $mock) {
            $mock->shouldReceive('publishCallEvent')->once();
        });

        $user = ApiUser::create([
            'username' => 'testuser',
            'password' => 'password',
            'is_active' => true,
            'name' => 'Test User'
        ]);

        Passport::actingAs($user);

        $payload = [
            'call_id' => '1234567890',
            'caller_phone_number' => '+1234567890',
            'called_to_phone_number' => '+0987654321',
            'event_type' => 'call_started',
            'timestamp' => '2023-10-27 10:00:00',
        ];

        $response = $this->postJson('/api/call-events', $payload);

        $response->assertStatus(200)
            ->assertJson([
                'error' => false,
                'message' => 'Call event received and queued successfully',
                'data' => ['status' => 'queued']
            ]);

        Queue::assertPushed(LogCallEventsJob::class, function ($job) use ($payload) {
            $reflection = new \ReflectionClass($job);
            $property = $reflection->getProperty('payload');
            $property->setAccessible(true);
            return $property->getValue($job) == $payload;
        });
    }

    public function test_store_call_event_validation_errors()
    {
        $user = ApiUser::create([
            'username' => 'testuser',
            'password' => 'password',
            'is_active' => true,
            'name' => 'Test User'
        ]);

        Passport::actingAs($user);

        $response = $this->postJson('/api/call-events', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['call_id', 'caller_phone_number', 'called_to_phone_number', 'event_type', 'timestamp']);
    }

    public function test_store_call_event_unauthorized()
    {
        $response = $this->postJson('/api/call-events', []);

        $response->assertStatus(401);
    }

    public function test_store_call_event_duration_required_if_call_ended()
    {
        $user = ApiUser::create([
            'username' => 'testuser',
            'password' => 'password',
            'is_active' => true,
            'name' => 'Test User'
        ]);

        Passport::actingAs($user);

        $payload = [
            'call_id' => '1234567890',
            'caller_phone_number' => '+1234567890',
            'called_to_phone_number' => '+0987654321',
            'event_type' => 'call_ended',
            'timestamp' => '2023-10-27 10:00:00',
            // duration is missing
        ];

        $response = $this->postJson('/api/call-events', $payload);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['duration']);
    }
}
