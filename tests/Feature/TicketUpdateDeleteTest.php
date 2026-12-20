<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketUpdateDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'alya@example.test')->firstOrFail());
    }

    public function test_update_status_validation_delete_and_404(): void
    {
        $ticket = Ticket::firstOrFail();
        $categoryId = Category::firstOrFail()->id;
        $before = Ticket::count();

        $this->put(route('tickets.update', $ticket), [
            'category_id' => $categoryId,
            'title' => 'Judul tiket diperbarui',
            'description' => 'Deskripsi tiket diperbarui dengan panjang cukup.',
            'priority' => 'high',
            'status' => 'in_progress',
        ])
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertSame($before, Ticket::count());
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'title' => 'Judul tiket diperbarui',
            'status' => 'in_progress',
        ]);

        $this->put(route('tickets.update', $ticket), [
            'category_id' => $categoryId,
            'title' => 'Judul tiket tidak valid',
            'description' => 'Deskripsi tiket tidak valid dengan panjang cukup.',
            'priority' => 'low',
            'status' => 'urgent',
        ])->assertSessionHasErrors('status');

        $this->assertSame($before, Ticket::count());

        $this->delete(route('tickets.destroy', $ticket))
            ->assertRedirect(route('tickets.index'));
        $this->assertSame($before - 1, Ticket::count());
        $this->get(route('tickets.show', $ticket))->assertNotFound();
    }
}
