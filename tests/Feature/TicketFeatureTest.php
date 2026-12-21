<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        $category = Category::firstOrCreate(['name' => 'Jaringan']);

        return [
            'category_id' => $category->id,
            'title' => 'Wi-Fi ruang praktikum bermasalah',
            'description' => 'Koneksi terputus saat kegiatan belajar berlangsung.',
            'priority' => 'high',
        ];
    }

    private function ticketFor(User $user): Ticket
    {
        return $user->tickets()->create($this->payload() + ['status' => 'open']);
    }

    public function test_guest_is_redirected_from_web_list(): void
    {
        $this->get('/tickets')->assertRedirect('/login');
    }

    public function test_guest_api_gets_unauthorized_json(): void
    {
        $this->getJson('/api/tickets')->assertUnauthorized();
    }

    public function test_owner_is_set_by_server_even_if_input_is_forged(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $data = $this->payload() + ['user_id' => $other->id];

        $this->actingAs($owner)->post('/tickets', $data)->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'title' => $data['title'],
            'user_id' => $owner->id,
            'status' => 'open',
        ]);
        $this->assertDatabaseMissing('tickets', [
            'title' => $data['title'],
            'user_id' => $other->id,
        ]);
    }

    public function test_short_title_is_rejected_without_insert(): void
    {
        $data = $this->payload();
        $data['title'] = 'abc';

        $this->actingAs(User::factory()->create())
            ->post('/tickets', $data)
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_non_owner_cannot_read_update_or_delete(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $ticket = $this->ticketFor($owner);

        $this->actingAs($other);
        $this->get('/tickets/'.$ticket->id)->assertForbidden();
        $this->put('/tickets/'.$ticket->id, $this->payload() + ['status' => 'resolved'])->assertForbidden();
        $this->delete('/tickets/'.$ticket->id)->assertForbidden();

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'open']);
    }

    public function test_api_list_does_not_leak_other_users_ticket(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $mine = $this->ticketFor($owner);
        $theirs = $this->ticketFor($other);

        $this->actingAs($owner)
            ->getJson('/api/tickets?q=Wi-Fi')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $mine->id)
            ->assertJsonMissing(['id' => $theirs->id]);
    }

    public function test_api_create_and_invalid_input(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson('/api/tickets', $this->payload())
            ->assertCreated()
            ->assertJsonPath('data.status', 'open');

        $bad = $this->payload();
        $bad['priority'] = 'urgent';

        $this->postJson('/api/tickets', $bad)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('priority');

        $this->assertDatabaseCount('tickets', 1);
    }

    public function test_owner_can_update_then_delete(): void
    {
        $owner = User::factory()->create();
        $ticket = $this->ticketFor($owner);

        $this->actingAs($owner)
            ->put('/tickets/'.$ticket->id, $this->payload() + ['status' => 'resolved'])
            ->assertRedirect();
        $this->assertDatabaseHas('tickets', ['id' => $ticket->id, 'status' => 'resolved']);

        $this->delete('/tickets/'.$ticket->id)->assertRedirect();
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_nonexistent_category_is_rejected(): void
    {
        $data = $this->payload();
        $data['category_id'] = 999999;

        $this->actingAs(User::factory()->create())
            ->postJson('/api/tickets', $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('category_id');

        $this->assertDatabaseCount('tickets', 0);
    }
}
