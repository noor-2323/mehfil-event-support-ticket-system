<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
    {
        $tickets = Ticket::latest()->take(10)->get();

        $openTicketsCount = Ticket::where('status', 'Open')->count();

        $closedTicketsCount = Ticket::where('status', 'Closed')->count();

        return view('dashboard', compact(
            'tickets',
            'openTicketsCount',
            'closedTicketsCount'
        ));
    }
}