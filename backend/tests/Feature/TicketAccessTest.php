<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Department;
use App\Models\Status;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketAssignedNotification;
use App\Notifications\TicketRepliedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TicketAccessTest extends TestCase
{
    use RefreshDatabase;

    private Ticket $ticket;

    private User $owner;

    private User $agent;

    private User $outsideAgent;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['User', 'Support', 'Admin'] as $role) {
            Role::create(['name' => $role]);
        }

        $it = Department::create(['name' => 'IT', 'is_active' => true]);
        $hr = Department::create(['name' => 'HR', 'is_active' => true]);
        $category = Category::create(['name' => 'Hardware', 'department_id' => $it->id, 'is_active' => true]);
        $status = Status::create(['name' => 'Open', 'slug' => 'open', 'sort_order' => 1, 'is_closed' => false]);

        $this->owner = $this->userWithRole('User');
        $this->admin = $this->userWithRole('Admin');
        $this->agent = $this->userWithRole('Support');
        $this->agent->departments()->attach($it);
        $this->outsideAgent = $this->userWithRole('Support');
        $this->outsideAgent->departments()->attach($hr);

        $this->ticket = Ticket::create([
            'ticket_number' => 'SUP-TEST01',
            'user_id' => $this->owner->id,
            'department_id' => $it->id,
            'category_id' => $category->id,
            'status_id' => $status->id,
            'priority' => 'Low',
            'title' => 'Printer is offline',
            'description' => 'The second floor printer does not respond.',
        ]);
    }

    public function test_agent_can_view_and_update_a_ticket_in_their_department(): void
    {
        $url = "/api/tickets/{$this->ticket->id}";

        $this->actingAs($this->agent)->getJson($url)->assertOk();
        $this->actingAs($this->agent)->putJson($url, ['priority' => 'High'])->assertOk();

        $this->assertSame('High', $this->ticket->fresh()->priority);
    }

    public function test_agent_cannot_reach_a_ticket_in_another_department(): void
    {
        $url = "/api/tickets/{$this->ticket->id}";

        $this->actingAs($this->outsideAgent)->getJson($url)->assertForbidden();
        $this->actingAs($this->outsideAgent)->putJson($url, ['priority' => 'High'])->assertForbidden();
        $this->actingAs($this->outsideAgent)->getJson("{$url}/replies")->assertForbidden();
        $this->actingAs($this->outsideAgent)->postJson("{$url}/replies", ['message' => 'Hello there'])->assertForbidden();
        $this->actingAs($this->outsideAgent)->getJson("{$url}/activities")->assertForbidden();

        $this->assertSame('Low', $this->ticket->fresh()->priority);
    }

    public function test_agent_is_notified_when_assigned_and_when_the_owner_replies(): void
    {
        Notification::fake();
        $url = "/api/tickets/{$this->ticket->id}";

        $this->actingAs($this->admin)->putJson($url, ['assigned_to' => $this->agent->id])->assertOk();
        Notification::assertSentTo($this->agent, TicketAssignedNotification::class);

        $this->actingAs($this->owner)->postJson("{$url}/replies", ['message' => 'Any update?'])->assertCreated();
        Notification::assertSentTo($this->agent, TicketRepliedNotification::class);
    }

    public function test_a_ticket_cannot_be_assigned_to_a_regular_user(): void
    {
        $this->actingAs($this->agent)
            ->putJson("/api/tickets/{$this->ticket->id}", ['assigned_to' => $this->owner->id])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('assigned_to');
    }

    public function test_ticket_list_is_paginated_and_limited_to_the_agents_departments(): void
    {
        foreach (range(1, 20) as $number) {
            $copy = $this->ticket->replicate();
            $copy->ticket_number = "SUP-{$number}";
            $copy->save();
        }

        $this->actingAs($this->agent)->getJson('/api/tickets')
            ->assertOk()
            ->assertJsonCount(20, 'data')
            ->assertJsonPath('meta.total', 21)
            ->assertJsonPath('meta.last_page', 2);
        $this->actingAs($this->agent)->getJson('/api/tickets?page=2')->assertJsonCount(1, 'data');
        $this->actingAs($this->outsideAgent)->getJson('/api/tickets')->assertJsonCount(0, 'data');
    }

    public function test_public_notification_test_route_is_gone(): void
    {
        $this->getJson('/api/test-notifs')->assertNotFound();
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create()->assignRole($role);
    }
}
