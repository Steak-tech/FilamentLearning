<x-app-layout>
    <x-slot name="title">Participation declinee</x-slot>

@push('styles')
<style>
    .decline-page {
        padding: 5rem 0;
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .decline-page::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100vw;
        height: 400px;
        background: radial-gradient(ellipse 60% 100% at 50% 0%, rgba(239, 68, 68, 0.08) 0%, transparent 70%);
        pointer-events: none;
    }

    .decline-wrapper {
        max-width: 680px;
        margin: 0 auto;
        position: relative;
    }

    .decline-card {
        background: var(--white);
        border-radius: 32px;
        padding: 3.5rem;
        text-align: center;
        box-shadow: var(--shadow-lg);
        animation: fadeUp 0.6s var(--ease-out);
        position: relative;
        overflow: hidden;
    }

    .decline-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--error) 0%, #f87171 50%, var(--error) 100%);
    }

    /* Error Icon */
    .error-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 2rem;
        position: relative;
    }

    .error-icon-circle {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--error-light) 0%, #fecaca 100%);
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

    .error-icon svg {
        width: 48px;
        height: 48px;
        color: var(--error);
        animation: shakeIn 0.5s var(--ease-out) 0.5s both;
    }

    @keyframes shakeIn {
        0% {
            opacity: 0;
            transform: scale(0.5);
        }
        50% {
            transform: scale(1.1);
        }
        70% {
            transform: scale(0.95) rotate(-3deg);
        }
        85% {
            transform: scale(1.02) rotate(2deg);
        }
        100% {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    .error-rings {
        position: absolute;
        inset: -20px;
        border: 2px solid var(--error-light);
        border-radius: 50%;
        animation: ringPulse 2s ease-out infinite;
    }

    .error-rings:nth-child(2) {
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

    .decline-title {
        font-family: var(--font-display);
        font-size: 2.5rem;
        font-weight: 500;
        color: var(--ink);
        margin-bottom: 0.75rem;
        letter-spacing: -0.02em;
        animation: fadeUp 0.6s var(--ease-out) 0.3s both;
    }

    .decline-subtitle {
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
        color: var(--error);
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

    /* Reason Box */
    .reason-box {
        background: var(--white);
        border-radius: 16px;
        padding: 1.5rem;
        border-left: 4px solid var(--error);
    }

    .reason-box-title {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--error);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .reason-box-title svg {
        width: 16px;
        height: 16px;
    }

    .reason-box-text {
        font-size: 0.9375rem;
        color: var(--ink);
        line-height: 1.6;
    }

    /* Actions */
    .decline-actions {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        animation: fadeUp 0.6s var(--ease-out) 0.6s both;
    }

    /* Contact Notice */
    .contact-notice {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, rgba(107, 114, 128, 0.08) 0%, rgba(107, 114, 128, 0.03) 100%);
        border: 1px solid rgba(107, 114, 128, 0.15);
        border-radius: 16px;
        text-align: left;
        margin-top: 2rem;
        animation: fadeUp 0.6s var(--ease-out) 0.7s both;
    }

    .contact-notice-icon {
        width: 40px;
        height: 40px;
        background: var(--white);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .contact-notice-icon svg {
        width: 20px;
        height: 20px;
        color: var(--ink-muted);
    }

    .contact-notice-content {
        flex: 1;
    }

    .contact-notice-title {
        font-weight: 600;
        color: var(--ink);
        font-size: 0.9375rem;
        margin-bottom: 0.25rem;
    }

    .contact-notice-text {
        font-size: 0.875rem;
        color: var(--ink-muted);
        line-height: 1.5;
    }

    .contact-notice-text a {
        color: var(--ink);
        font-weight: 500;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .contact-notice-text a:hover {
        color: var(--gold-dark);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .decline-page {
            padding: 3rem 0;
        }

        .decline-card {
            padding: 2.5rem 1.5rem;
            border-radius: 24px;
        }

        .decline-title {
            font-size: 2rem;
        }

        .event-details-header {
            flex-direction: column;
            text-align: center;
        }

        .decline-actions {
            gap: 0.75rem;
        }
    }
</style>
@endpush

    @php
        $eventDate = \Carbon\Carbon::parse($event->event_date);
    @endphp

    <section class="decline-page">
        <div class="container">
            <div class="decline-wrapper">
                <div class="decline-card">
                    <div class="error-icon">
                        <div class="error-rings"></div>
                        <div class="error-rings"></div>
                        <div class="error-icon-circle">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"/>
                                <line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </div>
                    </div>

                    <h1 class="decline-title">Participation declinée</h1>
                    <p class="decline-subtitle">Nous avons bien pris en compte votre reponse. Merci de nous avoir prevenu !</p>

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

                        @if(isset($reason) && $reason)
                        <div class="reason-box">
                            <h4 class="reason-box-title">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="12" y1="8" x2="12" y2="12"/>
                                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                                </svg>
                                Votre message
                            </h4>
                            <p class="reason-box-text">{{ $reason }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="decline-actions">
                        <a href="{{ url('/') }}" class="btn btn-primary btn-lg">
                            Decouvrir d'autres evenements
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                        <a href="{{ route('events.show', $event->event_id) }}" class="btn btn-secondary btn-lg">
                            Retour a l'evenement
                        </a>
                    </div>

                    <div class="contact-notice">
                        <div class="contact-notice-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
                                <path d="M12 6v6l4 2"/>
                            </svg>
                        </div>
                        <div class="contact-notice-content">
                            <div class="contact-notice-title">Vous changez d'avis ?</div>
                            <p class="contact-notice-text">
                                Si vos disponibilites changent, vous pouvez toujours vous inscrire a cet evenement tant que des places sont disponibles.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
