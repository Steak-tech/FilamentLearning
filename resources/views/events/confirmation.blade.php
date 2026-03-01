<x-app-layout>
    <x-slot name="title">Inscription confirmee</x-slot>

@push('styles')
<style>
    .confirmation-page {
        padding: 5rem 0;
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .confirmation-page::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100vw;
        height: 400px;
        background: radial-gradient(ellipse 60% 100% at 50% 0%, rgba(201, 162, 39, 0.08) 0%, transparent 70%);
        pointer-events: none;
    }

    .confirmation-wrapper {
        max-width: 680px;
        margin: 0 auto;
        position: relative;
    }

    .confirmation-card {
        background: var(--white);
        border-radius: 32px;
        padding: 3.5rem;
        text-align: center;
        box-shadow: var(--shadow-lg);
        animation: fadeUp 0.6s var(--ease-out);
        position: relative;
        overflow: hidden;
    }

    .confirmation-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--gold) 0%, var(--gold-light) 50%, var(--gold) 100%);
    }

    /* Success Animation */

    .success-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 2rem;
        position: relative;
    }

    .success-icon-circle {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--success-light) 0%, #b7e4c7 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: scaleIn 0.5s var(--ease-out) 0.2s both;
    }

    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .success-icon svg {
        width: 48px;
        height: 48px;
        color: var(--success);
        animation: checkmark 0.5s var(--ease-out) 0.5s both;
    }

    @keyframes checkmark {
        from {
            stroke-dashoffset: 50;
            opacity: 0;
        }
        to {
            stroke-dashoffset: 0;
            opacity: 1;
        }
    }

    .success-icon svg polyline {
        stroke-dasharray: 50;
    }

    .success-rings {
        position: absolute;
        inset: -20px;
        border: 2px solid var(--success-light);
        border-radius: 50%;
        animation: ringPulse 2s ease-out infinite;
    }

    .success-rings:nth-child(2) {
        animation-delay: 0.5s;
    }

    @keyframes ringPulse {
        0% {
            transform: scale(0.8);
            opacity: 1;
        }
        100% {
            transform: scale(1.5);
            opacity: 0;
        }
    }

    .confirmation-title {
        font-family: var(--font-display);
        font-size: 2.5rem;
        font-weight: 500;
        color: var(--ink);
        margin-bottom: 0.75rem;
        letter-spacing: -0.02em;
        animation: fadeUp 0.6s var(--ease-out) 0.3s both;
    }

    .confirmation-subtitle {
        font-size: 1.125rem;
        color: var(--ink-muted);
        margin-bottom: 2.5rem;
        animation: fadeUp 0.6s var(--ease-out) 0.4s both;
    }

    /* Event Details */
    .event-details {
        background: var(--cream);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        text-align: left;
        animation: fadeUp 0.6s var(--ease-out) 0.5s both;
    }

    .event-details-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    }

    .event-details-badge {
        background: var(--white);
        padding: 0.875rem 1rem;
        border-radius: 12px;
        text-align: center;
        min-width: 70px;
        box-shadow: var(--shadow-sm);
    }

    .event-details-badge-day {
        font-family: var(--font-display);
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1;
    }

    .event-details-badge-month {
        font-size: 0.6875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--gold);
    }

    .event-details-info h3 {
        font-family: var(--font-display);
        font-size: 1.375rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .event-details-info p {
        font-size: 0.875rem;
        color: var(--ink-muted);
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .detail-item {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 1rem;
        background: var(--white);
        border-radius: 12px;
    }

    .detail-item-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, var(--gold-light) 0%, #f5e6a3 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .detail-item-icon svg {
        width: 18px;
        height: 18px;
        color: var(--gold-dark);
    }

    .detail-item-content {
        flex: 1;
        min-width: 0;
    }

    .detail-item-label {
        font-size: 0.6875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--ink-muted);
        margin-bottom: 0.25rem;
    }

    .detail-item-value {
        font-size: 0.9375rem;
        font-weight: 500;
        color: var(--ink);
    }

    /* Guests List */
    .guests-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(0, 0, 0, 0.06);
    }

    .guests-title {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--gold);
        margin-bottom: 1rem;
    }

    .guest-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.875rem 1rem;
        background: var(--white);
        border-radius: 12px;
        margin-bottom: 0.5rem;
    }

    .guest-item:last-child {
        margin-bottom: 0;
    }

    .guest-avatar {
        width: 40px;
        height: 40px;
        background: var(--cream-dark);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-display);
        font-weight: 600;
        font-size: 1rem;
        color: var(--ink);
    }

    .guest-avatar.primary {
        background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
        color: var(--white);
    }

    .guest-info {
        flex: 1;
    }

    .guest-name {
        font-weight: 500;
        color: var(--ink);
        font-size: 0.9375rem;
    }

    .guest-badges {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.25rem;
    }

    .guest-badge {
        font-size: 0.6875rem;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
    }

    /* Actions */
    .confirmation-actions {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        animation: fadeUp 0.6s var(--ease-out) 0.6s both;
    }

    /* Email Notice */
    .email-notice {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, rgba(201, 162, 39, 0.08) 0%, rgba(201, 162, 39, 0.03) 100%);
        border: 1px solid rgba(201, 162, 39, 0.15);
        border-radius: 16px;
        text-align: left;
        margin-top: 2rem;
        animation: fadeUp 0.6s var(--ease-out) 0.7s both;
    }

    .email-notice-icon {
        width: 40px;
        height: 40px;
        background: var(--white);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .email-notice-icon svg {
        width: 20px;
        height: 20px;
        color: var(--gold);
    }

    .email-notice-content {
        flex: 1;
    }

    .email-notice-title {
        font-weight: 600;
        color: var(--ink);
        font-size: 0.9375rem;
        margin-bottom: 0.25rem;
    }

    .email-notice-text {
        font-size: 0.875rem;
        color: var(--ink-muted);
        line-height: 1.5;
    }

    .email-notice-text strong {
        color: var(--ink);
    }

    /* Confetti Animation */
    .confetti {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        overflow: hidden;
        z-index: 1000;
    }

    .confetti-piece {
        position: absolute;
        width: 10px;
        height: 10px;
        top: -20px;
        animation: confettiFall 3s linear forwards;
    }

    @keyframes confettiFall {
        0% {
            transform: translateY(0) rotate(0deg);
            opacity: 1;
        }
        100% {
            transform: translateY(100vh) rotate(720deg);
            opacity: 0;
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .confirmation-page {
            padding: 3rem 0;
        }

        .confirmation-card {
            padding: 2.5rem 1.5rem;
            border-radius: 24px;
        }

        .confirmation-title {
            font-size: 2rem;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .event-details-header {
            flex-direction: column;
            text-align: center;
        }

        .confirmation-actions {
            gap: 0.75rem;
        }
    }
</style>
@endpush
    @php
        $eventDate = \Carbon\Carbon::parse($event->event_date);
    @endphp

    <div class="confetti" id="confetti"></div>

    <section class="confirmation-page">
        <div class="container">
            <div class="confirmation-wrapper">
                <div class="confirmation-card">
                    <div class="success-icon">
                        <div class="success-rings"></div>
                        <div class="success-rings"></div>
                        <div class="success-icon-circle">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </div>
                    </div>

                    <h1 class="confirmation-title">Inscription confirmee !</h1>
                    <p class="confirmation-subtitle">Votre place est reservee. Nous avons hate de vous y voir !</p>

                    <div class="event-details">
                        <div class="event-details-header">
                            <div class="event-details-badge">
                                <div class="event-details-badge-day">{{ $eventDate->format('d') }}</div>
                                <div class="event-details-badge-month">{{ $eventDate->translatedFormat('M') }}</div>
                            </div>
                            <div class="event-details-info">
                                <h3>{{ $event->title }}</h3>
                                <p>{{ $eventDate->translatedFormat('l d F Y') }}</p>
                            </div>
                        </div>

                        <div class="detail-grid">
                            <div class="detail-item">
                                <div class="detail-item-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                </div>
                                <div class="detail-item-content">
                                    <div class="detail-item-label">Heure</div>
                                    <div class="detail-item-value">{{ $eventDate->format('H:i') }}</div>
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-item-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                </div>
                                <div class="detail-item-content">
                                    <div class="detail-item-label">Lieu</div>
                                    <div class="detail-item-value">{{ $event->location }}</div>
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-item-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                        <polyline points="22,6 12,13 2,6"/>
                                    </svg>
                                </div>
                                <div class="detail-item-content">
                                    <div class="detail-item-label">Contact</div>
                                    <div class="detail-item-value">{{ $registration->contact_email }}</div>
                                </div>
                            </div>

                            <div class="detail-item">
                                <div class="detail-item-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                </div>
                                <div class="detail-item-content">
                                    <div class="detail-item-label">Participants</div>
                                    <div class="detail-item-value">{{ $registration->guests ? $registration->guests->count() : 1 }} personne(s)</div>
                                </div>
                            </div>
                        </div>

                        @if($registration->guests && $registration->guests->count() > 0)
                            <div class="guests-section">
                                <h4 class="guests-title">Participants inscrits</h4>
                                @foreach($registration->guests as $guest)
                                    <div class="guest-item">
                                        <div class="guest-avatar {{ $guest->is_primary ? 'primary' : '' }}">
                                            {{ strtoupper(substr($guest->full_name, 0, 1)) }}
                                        </div>
                                        <div class="guest-info">
                                            <div class="guest-name">{{ $guest->full_name }}</div>
                                            <div class="guest-badges">
                                                @if($guest->is_primary)
                                                    <span class="badge badge-gold guest-badge">Principal</span>
                                                @endif
                                                @if($guest->dietary_notes)
                                                    <span class="badge badge-info guest-badge">{{ $guest->dietary_notes }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="confirmation-actions">
                        <a href="{{ route('events.show', $event->event_id) }}" class="btn btn-gold btn-lg">
                            Voir l'evenement
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                        <a href="{{ url('/') }}" class="btn btn-secondary btn-lg">
                            Decouvrir d'autres evenements
                        </a>
                    </div>

                    <div class="email-notice">
                        <div class="email-notice-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <div class="email-notice-content">
                            <div class="email-notice-title">Confirmation par email</div>
                            <p class="email-notice-text">
                                Un email de confirmation a ete envoye a <strong>{{ $registration->contact_email }}</strong>. Verifiez vos spams si vous ne le trouvez pas.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@push('scripts')
<script>
    // Confetti animation
    function createConfetti() {
        const confettiContainer = document.getElementById('confetti');
        const colors = ['#c9a227', '#e8d48a', '#2d6a4f', '#0a0a0a', '#faf9f7'];
        const shapes = ['square', 'circle'];

        for (let i = 0; i < 50; i++) {
            setTimeout(() => {
                const confetti = document.createElement('div');
                confetti.className = 'confetti-piece';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.borderRadius = shapes[Math.floor(Math.random() * shapes.length)] === 'circle' ? '50%' : '2px';
                confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
                confetti.style.animationDelay = Math.random() * 0.5 + 's';
                confetti.style.transform = `rotate(${Math.random() * 360}deg)`;
                confettiContainer.appendChild(confetti);

                setTimeout(() => confetti.remove(), 5000);
            }, i * 50);
        }
    }

    // Trigger confetti on page load
    window.addEventListener('load', () => {
        setTimeout(createConfetti, 500);
    });
</script>
@endpush
</x-app-layout>
