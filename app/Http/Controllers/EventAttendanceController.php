<?php

namespace App\Http\Controllers;

use App\Models\Guest;

class EventAttendanceController extends Controller
{

    public function decline(int $id)
    {
        $guest = Guest::where('guest_id', $id )->firstOrFail();
        $event = $guest->registration->event;

        if ($guest->status !== 'declined') {
            $guest->update([
                'status' => 'declined',
            ]);
        }

        return view('events.decline', compact('guest', 'event'));
    }
}
