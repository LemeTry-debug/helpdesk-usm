<?php

namespace App\Http\Controllers;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = [
            ['id' => 1, 'title' => 'Wi-Fi lab tidak tersambung'],
            ['id' => 2, 'title' => 'Proyektor ruang belajar redup'],
        ];

        return view('tickets.index', compact('tickets'));
    }
}