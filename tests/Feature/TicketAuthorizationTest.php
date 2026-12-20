<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('tickets.index'))->assertRedirect(route('login'));
    }

    public function test_owner_isolation_and_spoofed_user_id(): void
    {
        $alya = User::where('email', 'alya@example.test')->firstOrFail();
        $bima = User::where('email', 'bima@example.test')->firstOrFail();
        $alyaTicket = Ticket::where('user_id', $alya->id)->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($bima)
            ->get(route('tickets.show', $alyaTicket))
            ->assertForbidden();

        $this->actingAs($bima)
            ->put(route('tickets.update', $alyaTicket), [
                'category_id' => $category->id,
                'title' => 'Judul tidak boleh diubah',
                'description' => 'Deskripsi yang cukup panjang.',
                'priority' => 'medium',
                'status' => 'open',
            ])
            ->assertForbidden();

        $this->actingAs($bima)
            ->delete(route('tickets.destroy', $alyaTicket))
            ->assertForbidden();

        $before = Ticket::count();
        $this->actingAs($alya)
            ->post(route('tickets.store'), [
                'user_id' => $bima->id,
                'category_id' => $category->id,
                'title' => 'Tiket kepemilikan server',
                'description' => 'Deskripsi yang cukup panjang.',
                'priority' => 'medium',
            ])
            ->assertRedirect();

        $this->assertSame($before + 1, Ticket::count());
        $this->assertDatabaseHas('tickets', [
            'title' => 'Tiket kepemilikan server',
            'user_id' => $alya->id,
        ]);
    }
}
