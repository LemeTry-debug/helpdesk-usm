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

    public function test_index_combined_filters_page_two_stays_in_owner_scope(): void
    {
        $alya = User::where('email', 'alya@example.test')->firstOrFail();
        $bima = User::where('email', 'bima@example.test')->firstOrFail();
        $category = Category::firstOrFail();

        for ($i = 1; $i <= 11; $i++) {
            $alya->tickets()->create([
                'category_id' => $category->id,
                'title' => 'Tiket filter halaman dua '.$i,
                'description' => 'Deskripsi tiket filter halaman dua untuk pengujian P7.',
                'priority' => 'high',
                'status' => 'open',
            ]);
        }

        $response = $this->actingAs($alya)
            ->getJson(route('api.tickets.index').'?status=open&priority=high&page=2')
            ->assertOk()
            ->assertJsonPath('meta.current_page', 2);

        foreach ($response->json('data') as $ticket) {
            $this->assertSame('open', $ticket['status']);
            $this->assertSame('high', $ticket['priority']);
            $this->assertSame($alya->id, Ticket::findOrFail($ticket['id'])->user_id);
            $this->assertNotSame($bima->id, Ticket::findOrFail($ticket['id'])->user_id);
        }
    }

    public function test_invalid_status_filter_is_rejected(): void
    {
        $alya = User::where('email', 'alya@example.test')->firstOrFail();

        $this->actingAs($alya)
            ->getJson(route('api.tickets.index').'?status=urgent')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');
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
