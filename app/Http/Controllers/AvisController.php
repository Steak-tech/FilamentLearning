<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function getRegistration(Request $request,$eventId, $guestId) {
        $event = Event::findOrFail($eventId);
        $guest = Guest::findOrFail($guestId);
        $currentUrl = $request->fullUrl();

        return view('avis.register', compact('event', 'guest', 'currentUrl'));
    }

    public function storeRegistration($eventId, $guestId) {
        $validated = request()->validate([
            'notes' => ['required', 'integer', 'min:1'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string'],
            'message' => ['required', 'string'],
        ]);

        Avis::create([
            'event_id' => $eventId,
            'guest_id' => $guestId,
            'note' => $validated['notes'],
            'message' => $validated['message'],
            'tags' => $validated['tags']?? [],
        ]);

        return redirect(route('events.show', $eventId));
    }

}
