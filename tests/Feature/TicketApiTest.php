<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_api_is_unauthorized(): void
    {
        $this->getJson(route('api.tickets.index'))
            ->assertUnauthorized();
    }

    public function test_index_contract_filters_and_owner_scope(): void
    {
        $alya = User::where('email', 'alya@example.test')->firstOrFail();
        $bima = User::where('email', 'bima@example.test')->firstOrFail();

        $response = $this->actingAs($alya)
            ->getJson(route('api.tickets.index').'?status=open&priority=high')
            ->assertOk()
            ->assertJsonStructure([
                'data',
                'meta' => ['current_page', 'last_page', 'total'],
            ]);

        foreach ($response->json('data') as $ticket) {
            $this->assertSame('open', $ticket['status']);
            $this->assertSame('high', $ticket['priority']);
            $this->assertSame($alya->id, Ticket::findOrFail($ticket['id'])->user_id);
        }

        $bimaTicket = Ticket::where('user_id', $bima->id)->firstOrFail();
        $this->actingAs($alya)
            ->getJson(route('api.tickets.show', $bimaTicket))
            ->assertForbidden();

        $this->actingAs($alya)
            ->getJson(route('api.tickets.show', 999999))
            ->assertNotFound();
    }

    public function test_store_contract_and_validation(): void
    {
        $alya = User::where('email', 'alya@example.test')->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($alya)
            ->postJson(route('api.tickets.store'), [
                'user_id' => 999999,
                'category_id' => $category->id,
                'title' => 'Tiket JSON P7',
                'description' => 'Deskripsi tiket JSON P7 yang cukup panjang.',
                'priority' => 'high',
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'open')
            ->assertJsonPath('data.category', $category->name);

        $this->actingAs($alya)
            ->postJson(route('api.tickets.store'), [
                'category_id' => $category->id,
                'title' => 'abc',
                'description' => 'Deskripsi tiket JSON P7 yang cukup panjang.',
                'priority' => 'urgent',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'priority']);

        $this->assertDatabaseHas('tickets', [
            'title' => 'Tiket JSON P7',
            'user_id' => $alya->id,
        ]);
    }
}
