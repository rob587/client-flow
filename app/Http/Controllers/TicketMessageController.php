<?php

namespace App\Http\Controllers;

use App\Events\NuovoMessaggio;
use App\Models\TicketMessage;
use Illuminate\Http\Request;

class TicketMessageController extends Controller
{
    public function store(Request $request, int $ticketId)
    {
        $validated = $request->validate([
            'messaggio' => 'required|string',
            'user_id'   => 'required|exists:users,id',
        ]);

        $message = TicketMessage::create([
            'ticket_id' => $ticketId,
            'user_id'   => $validated['user_id'],
            'messaggio' => $validated['messaggio'],
        ]);

        $message->load('user');

        // Broadcast in tempo reale
        broadcast(new NuovoMessaggio($message))->toOthers();

        return response()->json($message, 201);
    }
}