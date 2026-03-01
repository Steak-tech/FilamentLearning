<x-app-layout>

    <x-slot name="title">Evenements exclusifs</x-slot>
@push('styles')
<style>
    /* Hero Section */
    .hero {
        position: relative;
        min-height: 85vh;
        display: flex;
        align-items: center;
        overflow: hidden;
        background-image: url('/images/bg-image.png');
        background-position: left center;
    }

    .hero-pattern {
        position: absolute;
        inset: 0;
        background-size: 60px 60px;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        padding: 6rem 0;
    }

    .hero-inner {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .hero-text {
        animation: fadeUp 0.8s var(--ease-out);
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: rgba(201, 162, 39, 0.1);
        border: 1px solid rgba(201, 162, 39, 0.2);
        border-radius: 100px;
        font-size: 0.8125rem;
        font-weight: 500;
        color: var(--gold);
        margin-bottom: 2rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .hero-label svg {
        width: 14px;
        height: 14px;
    }

    .hero-title {
        font-family: var(--font-display);
        font-size: clamp(3rem, 6vw, 5rem);
        font-weight: 500;
        line-height: 1.05;
        color: var(--cream);
        margin-bottom: 1.5rem;
        letter-spacing: -0.02em;
    }

    .hero-title span {
        color: var(--gold);
        font-style: italic;
    }

    .hero-description {
        font-size: 1.125rem;
        line-height: 1.8;
        color: rgba(250, 249, 247, 0.65);
        max-width: 480px;
        margin-bottom: 2.5rem;
    }

    .hero-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .hero-stats {
        display: flex;
        gap: 3rem;
        margin-top: 4rem;
        padding-top: 3rem;
        border-top: 1px solid rgba(250, 249, 247, 0.1);
    }

    .hero-stat {
        animation: fadeUp 0.8s var(--ease-out);
    }

    .hero-stat:nth-child(2) { animation-delay: 0.1s; }
    .hero-stat:nth-child(3) { animation-delay: 0.2s; }

    .hero-stat-value {
        font-family: var(--font-display);
        font-size: 2.5rem;
        font-weight: 600;
        color: var(--cream);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .hero-stat-label {
        font-size: 0.875rem;
        color: rgba(250, 249, 247, 0.5);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .hero-visual {
        position: relative;
        animation: fadeUp 0.8s var(--ease-out) 0.2s both;
    }

    .hero-cards {
        position: relative;
        height: 500px;
    }

    .hero-card {
        position: absolute;
        width: 280px;
        background: var(--white);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0,0,0,0.4);
        transition: transform 0.5s var(--ease-out);
    }

    .hero-card:nth-child(1) {
        top: 0;
        left: 0;
        transform: rotate(-6deg);
        z-index: 1;
    }

    .hero-card:nth-child(2) {
        top: 80px;
        left: 120px;
        transform: rotate(3deg);
        z-index: 2;
    }

    .hero-card:nth-child(3) {
        top: 160px;
        left: 40px;
        transform: rotate(-2deg);
        z-index: 3;
    }

    .hero-visual:hover .hero-card:nth-child(1) {
        transform: rotate(-8deg) translateY(-10px);
    }

    .hero-visual:hover .hero-card:nth-child(2) {
        transform: rotate(5deg) translateX(10px);
    }

    .hero-visual:hover .hero-card:nth-child(3) {
        transform: rotate(0deg) translateY(10px);
    }

    .hero-card-image {
        width: 100%;
        height: 160px;
        object-fit: cover;
    }

    .hero-card-placeholder {
        width: 100%;
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-card-placeholder:nth-child(1) { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); }
    .hero-card:nth-child(2) .hero-card-placeholder { background: linear-gradient(135deg, #2d6a4f 0%, #40916c 100%); }
    .hero-card:nth-child(3) .hero-card-placeholder { background: linear-gradient(135deg, #9d0208 0%, #d00000 100%); }

    .hero-card-placeholder svg {
        width: 40px;
        height: 40px;
        color: rgba(255,255,255,0.3);
    }

    .hero-card-content {
        padding: 1.25rem;
    }

    .hero-card-date {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--gold);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .hero-card-title {
        font-family: var(--font-display);
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--ink);
        line-height: 1.3;
    }

    /* Events Section */
    .events-section {
        padding: 6rem 0;
        position: relative;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 3rem;
        gap: 2rem;
    }

    .section-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        color: var(--gold);
        margin-bottom: 0.75rem;
    }

    .section-title {
        font-family: var(--font-display);
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 500;
        color: var(--ink);
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    .section-subtitle {
        color: var(--ink-muted);
        font-size: 1.0625rem;
        margin-top: 1rem;
        max-width: 500px;
    }

    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
        gap: 2rem;
    }

    .event-card {
        display: flex;
        flex-direction: column;
        border-radius: 24px;
        overflow: hidden;
        background: var(--white);
        transition: all 0.5s var(--ease-out);
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        animation: fadeUp 0.6s var(--ease-out) both;
    }

    .event-card:nth-child(1) { animation-delay: 0.1s; }
    .event-card:nth-child(2) { animation-delay: 0.15s; }
    .event-card:nth-child(3) { animation-delay: 0.2s; }
    .event-card:nth-child(4) { animation-delay: 0.25s; }
    .event-card:nth-child(5) { animation-delay: 0.3s; }
    .event-card:nth-child(6) { animation-delay: 0.35s; }

    .event-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.12);
    }

    .event-image-wrapper {
        position: relative;
        overflow: hidden;
    }

    .event-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: transform 0.6s var(--ease-out);
    }

    .event-card:hover .event-image {
        transform: scale(1.05);
    }

    .event-image-placeholder {
        width: 100%;
        height: 220px;
        background: linear-gradient(135deg, var(--ink) 0%, #1a1a1a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .event-image-placeholder::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 30% 70%, rgba(201, 162, 39, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 70% 30%, rgba(201, 162, 39, 0.1) 0%, transparent 50%);
    }

    .event-image-placeholder svg {
        width: 48px;
        height: 48px;
        color: var(--gold);
        opacity: 0.4;
        position: relative;
        z-index: 1;
    }

    .event-date-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: var(--white);
        padding: 0.75rem 1rem;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        min-width: 60px;
    }

    .event-date-day {
        font-family: var(--font-display);
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1;
        margin-bottom: 0.125rem;
    }

    .event-date-month {
        font-size: 0.6875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--ink-muted);
    }

    .event-content {
        padding: 1.75rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .event-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .event-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8125rem;
        color: var(--ink-muted);
    }

    .event-meta-item svg {
        width: 14px;
        height: 14px;
        color: var(--gold);
    }

    .event-title {
        font-family: var(--font-display);
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: var(--ink);
        line-height: 1.25;
        letter-spacing: -0.01em;
    }

    .event-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.3s;
    }

    .event-title a:hover {
        color: var(--gold-dark);
    }

    .event-description {
        color: var(--ink-muted);
        font-size: 0.9375rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .event-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1.25rem;
        border-top: 1px solid var(--cream-dark);
    }

    .event-capacity {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .capacity-bar {
        width: 60px;
        height: 4px;
        background: var(--cream-dark);
        border-radius: 2px;
        overflow: hidden;
    }

    .capacity-fill {
        height: 100%;
        background: var(--gold);
        border-radius: 2px;
        transition: width 0.5s var(--ease-out);
    }

    .capacity-fill.warning {
        background: var(--warning);
    }

    .capacity-fill.full {
        background: var(--error);
    }

    .capacity-text {
        font-size: 0.8125rem;
        color: var(--ink-muted);
    }

    .capacity-text strong {
        color: var(--ink);
        font-weight: 600;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 6rem 2rem;
        background: var(--white);
        border-radius: 24px;
        animation: fadeUp 0.6s var(--ease-out);
    }

    .empty-icon {
        width: 100px;
        height: 100px;
        background: var(--cream);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
    }

    .empty-icon svg {
        width: 48px;
        height: 48px;
        color: var(--ink-muted);
        opacity: 0.5;
    }

    .empty-state h3 {
        font-family: var(--font-display);
        font-size: 1.75rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 0.75rem;
    }

    .empty-state p {
        color: var(--ink-muted);
        font-size: 1.0625rem;
        max-width: 400px;
        margin: 0 auto;
    }

    /* Pagination */
    .pagination-wrapper {
        margin-top: 4rem;
        display: flex;
        justify-content: center;
    }

    .pagination-wrapper nav {
        display: flex;
        gap: 0.5rem;
    }

    .pagination-wrapper a,
    .pagination-wrapper span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
        height: 44px;
        padding: 0 1rem;
        border-radius: 12px;
        font-size: 0.9375rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s var(--ease-out);
    }

    .pagination-wrapper a {
        background: var(--white);
        color: var(--ink);
        border: 1px solid var(--cream-dark);
    }

    .pagination-wrapper a:hover {
        background: var(--ink);
        color: var(--white);
        border-color: var(--ink);
    }

    .pagination-wrapper span[aria-current="page"] span {
        background: var(--ink);
        color: var(--white);
        min-width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }

    .pagination-wrapper span[aria-disabled="true"] span {
        background: var(--cream);
        color: var(--ink-muted);
        min-width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        cursor: not-allowed;
    }

    @media (max-width: 1200px) {
        .hero-inner {
            grid-template-columns: 1fr;
            gap: 3rem;
        }

        .hero-visual {
            display: none;
        }

        .hero {
            min-height: auto;
        }

        .hero-content {
            padding: 5rem 0;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }

        .hero-stats {
            flex-direction: column;
            gap: 1.5rem;
        }

        .events-grid {
            grid-template-columns: 1fr;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .hero-actions {
            flex-direction: column;
        }

        .hero-actions .btn {
            width: 100%;
        }
    }
</style>
@endpush

    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-pattern"></div>
        <div class="hero-content">
            <div class="container">
                <div class="hero-inner">
                    <div class="hero-text">
                        <div class="hero-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>
                            Evenements exclusifs
                        </div>
                        <h1 class="hero-title">
                            Creez des <span>moments</span> inoubliables
                        </h1>
                        <p class="hero-description">
                            Decouvrez une selection d'evenements soigneusement curates. Des experiences uniques qui transformeront votre quotidien en souvenirs extraordinaires.
                        </p>
                        <div class="hero-actions">
                            <a href="#events" class="btn btn-gold btn-lg">
                                Explorer les evenements
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </a>

                        </div>

                        <div class="hero-stats">
                            <div class="hero-stat">
                                <div class="hero-stat-value">{{ $events->total() }}+</div>
                                <div class="hero-stat-label">Evenements</div>
                            </div>
                            <div class="hero-stat">
                                <div class="hero-stat-value">500+</div>
                                <div class="hero-stat-label">Participants</div>
                            </div>
                            <div class="hero-stat">
                                <div class="hero-stat-value">98%</div>
                                <div class="hero-stat-label">Satisfaits</div>
                            </div>
                        </div>
                    </div>

                    <div class="hero-visual">
                        <div class="hero-cards">
                            <div class="hero-card">
                                <div class="hero-card-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                </div>
                                <div class="hero-card-content">
                                    <div class="hero-card-date">15 Fev 2025</div>
                                    <div class="hero-card-title">Soiree de lancement</div>
                                </div>
                            </div>
                            <div class="hero-card">
                                <div class="hero-card-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                </div>
                                <div class="hero-card-content">
                                    <div class="hero-card-date">22 Mar 2025</div>
                                    <div class="hero-card-title">Conference Tech</div>
                                </div>
                            </div>
                            <div class="hero-card">
                                <div class="hero-card-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                </div>
                                <div class="hero-card-content">
                                    <div class="hero-card-date">08 Avr 2025</div>
                                    <div class="hero-card-title">Gala de charite</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(Auth::check())
    <section class="creat-event pt-10">
        <div class="container">
            <div class="section-header">
                <div>
                    <div class="section-label">Organisateurs</div>
                    <h2 class="section-title">Creez votre propre evenement</h2>
                    <p class="section-subtitle">Rejoignez notre plateforme et partagez vos evenements uniques avec une audience passionnee.</p>
                </div>
                <a href="{{ route('events.create') }}" class="btn btn-gold">
                    Creer un evenement
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
    @endif

    <section id="events" class="events-section">
        <div class="container">
            <div class="section-header">
                <div>
                    <div class="section-label">A venir</div>
                    <h2 class="section-title">Evenements a decouvrir</h2>
                    <p class="section-subtitle">Explorez notre selection et reservez votre place pour les experiences qui vous inspirent.</p>
                </div>
            </div>

            @if($events->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <h3>Aucun evenement pour le moment</h3>
                    <p>De nouveaux evenements seront bientot disponibles. Revenez nous voir prochainement!</p>
                </div>
            @else
                <div class="events-grid">
                    @foreach($events as $event)
                        @php
                            $eventDate = \Carbon\Carbon::parse($event->event_date);
                            $registrationsCount = $event->registrations_count ?? 0;
                            $percentage = $event->max_capacity ? min(($registrationsCount / $event->max_capacity) * 100, 100) : 0;
                            $capacityClass = $percentage >= 100 ? 'full' : ($percentage >= 80 ? 'warning' : '');
                        @endphp
                        <article class="event-card">
                            <div class="event-image-wrapper">
                                @if($event->image_url)
                                    <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="event-image">
                                @else
                                    <div class="event-image-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="event-date-badge">
                                    <div class="event-date-day">{{ $eventDate->format('d') }}</div>
                                    <div class="event-date-month">{{ $eventDate->translatedFormat('M') }}</div>
                                </div>
                            </div>

                            <div class="event-content">
                                <div class="event-meta">
                                    <span class="event-meta-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"/>
                                            <polyline points="12 6 12 12 16 14"/>
                                        </svg>
                                        {{ $eventDate->format('H:i') }}
                                    </span>
                                    <span class="event-meta-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                            <circle cx="12" cy="10" r="3"/>
                                        </svg>
                                        {{ $event->location }}
                                    </span>
                                </div>

                                <h3 class="event-title">
                                    <a href="{{ route('events.show', $event->event_id) }}">{{ $event->title }}</a>
                                </h3>

                                <p class="event-description">
                                    {{ $event->description ?? 'Decouvrez cet evenement exceptionnel et rejoignez-nous pour une experience unique.' }}
                                </p>

                                <div class="event-footer">
                                    @if($event->max_capacity)
                                        <div class="event-capacity">
                                            <div class="capacity-bar">
                                                <div class="capacity-fill {{ $capacityClass }}" style="width: {{ $percentage }}%"></div>
                                            </div>
                                            <span class="capacity-text">
                                                <strong>{{ $registrationsCount }}</strong> / {{ $event->max_capacity }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="capacity-text">Places illimitees</span>
                                    @endif

                                    <a href="{{ route('events.show', $event->event_id) }}" class="btn btn-primary btn-sm">
                                        Decouvrir
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($events->hasPages())
                    <div class="pagination-wrapper">
                        {{ $events->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-app-layout>
