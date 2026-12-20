<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketCreateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'alya@example.test')->firstOrFail());
    }

    public function test_create_validation_matrix(): void
    {
        $categoryId = Category::where('name', 'Jaringan')->firstOrFail()->id;

        $before = Ticket::count();

        $ticket = $this->post(route('tickets.store'), [
            'category_id' => $categoryId,
            'title' => 'Judul tiket valid',
            'description' => 'Deskripsi tiket yang cukup panjang.',
            'priority' => 'high',
        ]);

        $ticket->assertRedirect();
        $this->assertSame($before + 1, Ticket::count());
        $this->assertDatabaseHas('tickets', ['title' => 'Judul tiket valid', 'status' => 'open']);

        $before = Ticket::count();

        $this->from(route('tickets.create'))
            ->post(route('tickets.store'), [
                'category_id' => $categoryId,
                'title' => 'abc',
                'description' => 'Deskripsi tiket yang cukup panjang.',
                'priority' => 'medium',
            ])
            ->assertSessionHasErrors('title')
            ->assertSessionHasInput('title', 'abc');
        $this->assertSame($before, Ticket::count());

        $this->post(route('tickets.store'), [
            'category_id' => $categoryId,
            'title' => 'Judul tiket valid',
            'description' => '',
            'priority' => 'medium',
        ])->assertSessionHasErrors('description');
        $this->assertSame($before, Ticket::count());

        $this->post(route('tickets.store'), [
            'category_id' => 999999,
            'title' => 'Judul tiket valid',
            'description' => 'Deskripsi tiket yang cukup panjang.',
            'priority' => 'medium',
        ])->assertSessionHasErrors('category_id');
        $this->assertSame($before, Ticket::count());

        $this->post(route('tickets.store'), [
            'category_id' => $categoryId,
            'title' => 'Judul tiket valid',
            'description' => 'Deskripsi tiket yang cukup panjang.',
            'priority' => 'urgent',
        ])->assertSessionHasErrors('priority');
        $this->assertSame($before, Ticket::count());
    }
}
