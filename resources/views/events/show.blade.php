<x-app-layout>
    <x-slot name="title">{{ $event->title }}</x-slot>

@push('styles')
<style>
    .event-hero {
        position: relative;
        min-height: 70vh;
        display: flex;
        align-items: flex-end;
        overflow: hidden;
    }

    .event-hero-bg {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, var(--ink) 0%, #0d0d0d 100%);
    }

    .event-hero-image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.6;
    }

    .event-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(10, 10, 10, 1) 0%,
            rgba(10, 10, 10, 0.9) 20%,
            rgba(10, 10, 10, 0.4) 60%,
            rgba(10, 10, 10, 0.2) 100%
        );
    }

    .event-hero-pattern {
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 20% 80%, rgba(201, 162, 39, 0.08) 0%, transparent 40%),
            radial-gradient(circle at 80% 20%, rgba(201, 162, 39, 0.05) 0%, transparent 30%);
    }

    .event-hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        padding: 4rem 0;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        color: rgba(250, 249, 247, 0.6);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 2.5rem;
        padding: 0.625rem 1rem;
        border-radius: 100px;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s var(--ease-out);
    }

    .back-link:hover {
        color: var(--cream);
        background: rgba(255, 255, 255, 0.1);
        transform: translateX(-4px);
    }

    .back-link svg {
        width: 16px;
        height: 16px;
        transition: transform 0.3s var(--ease-out);
    }

    .back-link:hover svg {
        transform: translateX(-4px);
    }

    .event-hero-header {
        display: flex;
        align-items: flex-start;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .event-date-badge {
        background: var(--white);
        padding: 1.25rem 1.5rem;
        border-radius: 16px;
        text-align: center;
        min-width: 90px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        flex-shrink: 0;
    }

    .event-date-day {
        font-family: var(--font-display);
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1;
        margin-bottom: 0.25rem;
    }

    .event-date-month {
        font-size: 0.8125rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--gold);
    }

    .event-date-year {
        font-size: 0.75rem;
        color: var(--ink-muted);
        margin-top: 0.25rem;
    }

    .event-hero-info {
        flex: 1;
    }

    .event-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 500;
        line-height: 1.1;
        color: var(--cream);
        margin-bottom: 1.5rem;
        letter-spacing: -0.02em;
    }

    .event-title .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        font-family: var(--font-body);
        font-size: 0.8125rem;
        font-weight: 600;
        border-radius: 100px;
        vertical-align: middle;
        margin-left: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .status-cancelled {
        background: rgba(157, 2, 8, 0.2);
        color: #ff6b6b;
        border: 1px solid rgba(157, 2, 8, 0.3);
    }

    .status-draft {
        background: rgba(255, 255, 255, 0.1);
        color: rgba(250, 249, 247, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .event-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .event-meta-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1rem;
        color: rgba(250, 249, 247, 0.8);
    }

    .event-meta-item svg {
        width: 20px;
        height: 20px;
        color: var(--gold);
    }

    /* Event Page Content */
    .event-page {
        padding: 4rem 0;
        background: var(--cream);
    }

    .event-layout {
        display: grid;
        grid-template-columns: 1fr 420px;
        gap: 4rem;
        align-items: start;
    }

    .event-main {
        animation: fadeUp 0.6s var(--ease-out);
    }

    .event-section {
        margin-bottom: 3rem;
    }

    .event-section-title {
        font-family: var(--font-display);
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .event-section-title::before {
        content: '';
        width: 4px;
        height: 28px;
        background: var(--gold);
        border-radius: 2px;
    }

    .event-description {
        color: var(--ink-muted);
        line-height: 1.9;
        font-size: 1.0625rem;
        white-space: pre-line;
    }

    /* Organizer Card */
    .organizer-card {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1.5rem;
        background: var(--white);
        border-radius: 16px;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s var(--ease-out);
    }

    .organizer-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .organizer-avatar {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-family: var(--font-display);
        font-weight: 700;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .organizer-info {
        flex: 1;
    }

    .organizer-label {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--gold);
        margin-bottom: 0.25rem;
    }

    .organizer-name {
        font-family: var(--font-display);
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--ink);
    }

    /* Sidebar */
    .event-sidebar {
        position: sticky;
        top: 100px;
        animation: fadeUp 0.6s var(--ease-out) 0.1s both;
    }

    .registration-card {
        background: var(--white);
        border-radius: 24px;
        padding: 2rem;
        box-shadow: var(--shadow-md);
    }

    .registration-header {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--cream-dark);
    }

    .registration-title {
        font-family: var(--font-display);
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 0.5rem;
    }

    .registration-price {
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
    }

    .price-label {
        font-size: 0.875rem;
        color: var(--ink-muted);
    }

    .price-value {
        font-family: var(--font-display);
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--gold);
    }

    .registration-info {
        margin-bottom: 1.5rem;
    }

    .registration-info-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid var(--cream-dark);
    }

    .registration-info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.9375rem;
        color: var(--ink-muted);
    }

    .info-label svg {
        width: 18px;
        height: 18px;
        color: var(--gold);
    }

    .info-value {
        font-weight: 600;
        color: var(--ink);
        font-size: 0.9375rem;
    }

    /* Capacity */
    .capacity-section {
        margin: 1.5rem 0;
        padding: 1.25rem;
        background: var(--cream);
        border-radius: 16px;
    }

    .capacity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .capacity-label {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--ink-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .capacity-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--ink);
    }

    .capacity-bar {
        height: 8px;
        background: rgba(0, 0, 0, 0.08);
        border-radius: 4px;
        overflow: hidden;
    }

    .capacity-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--gold) 0%, var(--gold-light) 100%);
        border-radius: 4px;
        transition: width 0.8s var(--ease-out);
    }

    .capacity-fill.warning {
        background: linear-gradient(90deg, var(--warning) 0%, #d4a373 100%);
    }

    .capacity-fill.full {
        background: linear-gradient(90deg, var(--error) 0%, #ff6b6b 100%);
    }

    .btn-block {
        width: 100%;
    }

    .btn-disabled {
        background: var(--cream-dark);
        color: var(--ink-muted);
        cursor: not-allowed;
        box-shadow: none;
    }

    .btn-disabled:hover {
        transform: none;
        box-shadow: none;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .event-layout {
            grid-template-columns: 1fr;
            gap: 3rem;
        }

        .event-sidebar {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .event-hero {
            min-height: 60vh;
        }

        .event-hero-header {
            flex-direction: column;
            gap: 1.5rem;
        }

        .event-date-badge {
            align-self: flex-start;
        }

        .event-title {
            font-size: 2rem;
        }

        .event-hero-meta {
            flex-direction: column;
            gap: 1rem;
        }

        .event-page {
            padding: 2rem 0;
        }
    }
</style>
@endpush
    @php
        $eventDate = \Carbon\Carbon::parse($event->event_date);
        $registrationsCount = $event->registrations_count ?? 0;
        $percentage = $event->max_capacity ? min(($registrationsCount / $event->max_capacity) * 100, 100) : 0;
        $capacityClass = $percentage >= 100 ? 'full' : ($percentage >= 80 ? 'warning' : '');
    @endphp

    @if(session('success'))
        <div class="container mt-4">
            <div class="alert alert-success rounded-lg p-4">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <section class="event-hero">
        <div class="event-hero-bg"></div>
        @if($event->image_url)
            <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="event-hero-image">
        @endif
        <div class="event-hero-overlay"></div>
        <div class="event-hero-pattern"></div>

        <div class="event-hero-content">
            <div class="container">
                <a href="{{ url('/') }}" class="back-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="19" y1="12" x2="5" y2="12"/>
                        <polyline points="12 19 5 12 12 5"/>
                    </svg>
                    Retour aux evenements
                </a>

                <div class="event-hero-header">
                    <div class="event-date-badge">
                        <div class="event-date-day">{{ $eventDate->format('d') }}</div>
                        <div class="event-date-month">{{ $eventDate->translatedFormat('M') }}</div>
                        <div class="event-date-year">{{ $eventDate->format('Y') }}</div>
                    </div>

                    <div class="event-hero-info">
                        <h1 class="event-title">
                            {{ $event->title }}
                            @if($event->status === 'CANCELLED')
                                <span class="status-badge status-cancelled">Annule</span>
                            @elseif($event->status === 'DRAFT')
                                <span class="status-badge status-draft">Brouillon</span>
                            @endif
                        </h1>

                        <div class="event-hero-meta">
                            <div class="event-meta-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                {{ $eventDate->format('H:i') }}
                            </div>
                            <div class="event-meta-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                {{ $event->location }}
                            </div>
                            <div class="event-meta-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                {{ $eventDate->translatedFormat('l d F Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="event-page">
        <div class="container">
            <div class="event-layout">
                <div class="event-main">
                    <div class="event-section">
                        <h2 class="event-section-title">A propos</h2>
                        <div class="event-description">
                            {{ $event->description ?? 'Aucune description disponible pour cet evenement. Contactez l\'organisateur pour plus d\'informations.' }}
                        </div>
                    </div>

                    @if($event->user)
                        <div class="event-section">
                            <h2 class="event-section-title">Organisateur</h2>
                            <div class="organizer-card">
                                <div class="organizer-avatar">
                                    {{ strtoupper(substr($event->user->name, 0, 1)) }}
                                </div>
                                <div class="organizer-info">
                                    <div class="organizer-label">Organise par</div>
                                    <div class="organizer-name">{{ $event->user->name }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <aside class="event-sidebar">
                    <div class="registration-card">
                        <div class="registration-header">
                            <h3 class="registration-title">Inscription</h3>
                            <div class="registration-price">
                                <span class="price-label">Tarif</span>
                                <span class="price-value">Gratuit</span>
                            </div>
                        </div>

                        <div class="registration-info">
                            <div class="registration-info-item">
                                <span class="info-label">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                    Date
                                </span>
                                <span class="info-value">{{ $eventDate->translatedFormat('d M Y') }}</span>
                            </div>
                            <div class="registration-info-item">
                                <span class="info-label">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    Heure
                                </span>
                                <span class="info-value">{{ $eventDate->format('H:i') }}</span>
                            </div>
                            <div class="registration-info-item">
                                <span class="info-label">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    Lieu
                                </span>
                                <span class="info-value">{{ $event->location }}</span>
                            </div>
                            @if($event->visibility === 'PRIVATE')
                                <div class="registration-info-item">
                                    <span class="info-label">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                        Acces
                                    </span>
                                    <span class="info-value">Prive</span>
                                </div>
                            @endif
                        </div>

                        @if($event->max_capacity)
                            <div class="capacity-section">
                                <div class="capacity-header">
                                    <span class="capacity-label">Places disponibles</span>
                                    <span class="capacity-value">{{ $registrationsCount }} / {{ $event->max_capacity }}</span>
                                </div>
                                <div class="capacity-bar">
                                    <div class="capacity-fill {{ $capacityClass }}" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @endif

                        @if($event->status === 'CANCELLED')
                            <button class="btn btn-disabled btn-block btn-lg" disabled>
                                Evenement annule
                            </button>
                        @elseif($event->status === 'DRAFT')
                            <button class="btn btn-disabled btn-block btn-lg" disabled>
                                Bientot disponible
                            </button>
                        @elseif($event->max_capacity && ($event->registrations_count ?? 0) >= $event->max_capacity)
                            <button class="btn btn-disabled btn-block btn-lg" disabled>
                                Complet
                            </button>
                        @elseif(\Carbon\Carbon::parse($event->event_date)->isPast())
                            <button class="btn btn-disabled btn-block btn-lg" disabled>
                                Evenement termine
                            </button>
                        @elseif($event->visibility === 'PRIVATE' && $event->organizer_id != Auth::id())
                            <button class="btn btn-disabled btn-block btn-lg" disabled>
                                Evenement privé
                            </button>
                        @elseif($event->organizer_id === Auth::id())
                            <a href="{{ route('events.register.mail', $event->event_id) }}" class="btn btn-gold btn-block btn-lg">
                                Envoyer des inscriptions par email
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('events.register', $event->event_id) }}" class="btn btn-gold btn-block btn-lg">
                                S'inscrire maintenant
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-app-layout>
