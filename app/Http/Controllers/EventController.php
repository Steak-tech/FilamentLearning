<?php

namespace App\Http\Controllers;

use App\Mail\EventAttendanceConfirmation;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\EventInvitation;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('status', 'PUBLISHED')
            ->where('visibility', 'PUBLIC')
            ->where('event_date', '>=', now())
            ->withCount('registrations')
            ->orderBy('event_date', 'asc')
            ->paginate(12);

        return view('welcome', compact('events'));
    }

    public function show($id)
    {
        $event = Event::with('user')
            ->withCount('registrations')
            ->findOrFail($id);

        return view('events.show', compact('event'));
    }

    public function register($id)
    {
        $event = Event::withCount('registrations')->findOrFail($id);

        if ($event->status !== 'PUBLISHED') {
            return redirect()->route('events.show', $id)
                ->with('error', 'Cet evenement n\'est pas disponible pour l\'inscription.');
        }

        if ($event->max_capacity && $event->registrations_count >= $event->max_capacity) {
            return redirect()->route('events.show', $id)
                ->with('error', 'Cet evenement est complet.');
        }

        if (\Carbon\Carbon::parse($event->event_date)->isPast()) {
            return redirect()->route('events.show', $id)
                ->with('error', 'Cet evenement est deja passe.');
        }

        return view('events.register', compact('event'));
    }


    public function storeRegistration(Request $request, $id)
    {
        Log::info("Début storeRegistration pour l'événement ID: $id", ['email' => $request->contact_email]);

        try {
            $event = Event::withCount('registrations')->findOrFail($id);

            if ($event->status !== 'PUBLISHED') {
                Log::warning("Tentative d'inscription sur un événement non publié ID: $id");
                return redirect()->route('events.show', $id)
                    ->with('error', 'Cet evenement n\'est pas disponible pour l\'inscription.');
            }

            $validated = $request->validate([
                'contact_name' => 'required|string|max:255',
                'contact_email' => 'required|email|max:255',
                'guests' => 'required|array|min:1',
                'guests.*.full_name' => 'required|string|max:255',
                'guests.*.dietary_notes' => 'nullable|string|max:255',
                'guests.*.is_primary' => 'required|boolean',
                'guests.*.email' => 'required|email|max:255',
            ]);

            Log::info("Validation réussie pour " . count($validated['guests']) . " participants");

            // Vérification capacité
            $guestCount = count($validated['guests']);
            if ($event->max_capacity) {
                $availableSpots = $event->max_capacity - $event->registrations_count;
                if ($guestCount > $availableSpots) {
                    Log::notice("Capacité insuffisante pour l'event $id. Demandé: $guestCount, Dispo: $availableSpots");
                    return back()->withInput()->with('error', "Il ne reste que {$availableSpots} place(s) disponible(s).");
                }
            }

            // Vérification doublon
            $existingRegistration = Registration::where('event_id', $id)
                ->where('contact_email', $validated['contact_email'])
                ->where('status', 'CONFIRMED')
                ->first();

            if ($existingRegistration) {
                Log::notice("Doublon détecté pour l'email: {$validated['contact_email']}");
                return back()->withInput()->with('error', 'Vous etes deja inscrit a cet evenement.');
            }

            DB::beginTransaction();
            Log::debug("Transaction DB démarrée");

            $registration = Registration::create([
                'event_id' => $id,
                'contact_name' => $validated['contact_name'],
                'contact_email' => $validated['contact_email'],
                'status' => 'CONFIRMED',
            ]);

            $primaryGuestId = null;

            foreach ($validated['guests'] as $index => $guestData) {
                $guest = Guest::create([
                    'registration_id' => $registration->registration_id,
                    'full_name' => $guestData['full_name'],
                    'dietary_notes' => $guestData['dietary_notes'] ?? null,
                    'is_primary' => $guestData['is_primary'],
                    'invited_by_id' => $guestData['is_primary'] ? null : $primaryGuestId,
                    'email' => $guestData['email']
                ]);

                if ($guestData['is_primary']) {
                    $primaryGuestId = $guest->guest_id;
                }
                Log::debug("Guest créé index $index : ID {$guest->guest_id}");
            }

            DB::commit();

            foreach ($validated['guests'] as $guestData) {
                Mail::to($guestData['email'])->send(
                    new EventAttendanceConfirmation($guestData['full_name'], $guest->guest_id ?? 'unknown')
                );
            }

            return redirect()->route('events.confirmation', [
                'event' => $id,
                'registration' => $registration->registration_id
            ])->with('success', 'Votre inscription a ete confirmee.');

        } catch (\Exception $e) {
            DB::rollBack();

            // C'EST ICI QUE TU SAURAS POURQUOI CA ECHOUE
            Log::error("ÉCHEC CRITIQUE storeRegistration : " . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de l\'inscription.');
        }
    }

    public function confirmation($eventId, $registrationId)
    {
        $event = Event::findOrFail($eventId);
        $registration = Registration::with('guests')
            ->where('event_id', $eventId)
            ->findOrFail($registrationId);

        return view('events.confirmation', compact('event', 'registration'));
    }

    public function store(Request $request)
    {
        $validated = request()->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date|after:now',
            'event_time' => 'nullable|date_format:H:i',
            'location' => 'nullable|string|max:255',
            'max_capacity' => 'nullable|integer|min:1',
            'visibility' => 'required|in:PUBLIC,PRIVATE',
            'status' => 'required|in:DRAFT,PUBLISHED,CANCELLED',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $hash = sha1_file($file->getRealPath());

            $extension = $file->getClientOriginalExtension();
            $fileName = $hash . '.' . $extension;

            $path = $file->storeAs('events', $fileName, 'public');

            $imageUrl = Storage::url($path);
        }

        $validated['event_date'] = $validated['event_date'].' '.$validated['event_time'];

        $event = Event::create([
            'organizer_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'event_date' => $validated['event_date'],
            'location' => $validated['location'] ?? null,
            'max_capacity' => $validated['max_capacity'] ?? null,
            'visibility' => $validated['visibility'],
            'status' => $validated['status'],
            'image_url' => $imageUrl ?? null,
        ]);

        return redirect()->route('events.show', $event->event_id)
            ->with('success', 'Evenement cree avec succes.');
    }

    public function registerByMail($eventId) {
        $event = Event::findOrFail($eventId);
        return view('events.registerByMail', compact('event'));
    }

    public function storeByMail($eventId) {
        $validated = request()->validate([
            'emails' => 'nullable|array',
            'emails.*' => 'nullable|email',
        ]);
        $event = Event::find($eventId);
        foreach ($validated['emails'] as $email) {
            Mail::to($email)->send(new EventInvitation($event));
        }
        return redirect()->route('events.show', $event->event_id);
    }
}
