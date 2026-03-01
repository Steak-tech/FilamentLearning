<x-app-layout>
    <x-slot name="title">Inscription - {{ $event->title }}</x-slot>

@push('styles')
<style>
    .register-page {
        padding: 4rem 0;
        min-height: calc(100vh - 200px);
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--ink-muted);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 2rem;
        padding: 0.5rem 0;
        transition: all 0.3s var(--ease-out);
    }

    .back-link:hover {
        color: var(--ink);
    }

    .back-link svg {
        width: 16px;
        height: 16px;
        transition: transform 0.3s var(--ease-out);
    }

    .back-link:hover svg {
        transform: translateX(-4px);
    }

    .register-layout {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 4rem;
        align-items: start;
    }

    /* Form Section */
    .register-form-card {
        background: var(--white);
        border-radius: 24px;
        padding: 3rem;
        box-shadow: var(--shadow-md);
        animation: fadeUp 0.6s var(--ease-out);
    }

    .register-header {
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--cream-dark);
    }

    .register-title {
        font-family: var(--font-display);
        font-size: 2.25rem;
        font-weight: 500;
        color: var(--ink);
        margin-bottom: 0.75rem;
        letter-spacing: -0.02em;
    }

    .register-subtitle {
        color: var(--ink-muted);
        font-size: 1.0625rem;
    }

    .form-section {
        margin-bottom: 2.5rem;
    }

    .form-section-header {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        margin-bottom: 1.5rem;
    }

    .form-section-icon {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, var(--gold-light) 0%, #f5e6a3 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-section-icon svg {
        width: 22px;
        height: 22px;
        color: var(--gold-dark);
    }

    .form-section-title {
        font-family: var(--font-display);
        font-size: 1.375rem;
        font-weight: 600;
        color: var(--ink);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
    }

    /* Guest Cards */
    .guest-card {
        background: var(--cream);
        border-radius: 16px;
        padding: 1.75rem;
        margin-bottom: 1rem;
        position: relative;
        border: 2px solid transparent;
        transition: all 0.3s var(--ease-out);
        animation: fadeUp 0.4s var(--ease-out);
    }

    .guest-card:hover {
        border-color: var(--cream-dark);
    }

    .guest-card.primary {
        background: linear-gradient(135deg, rgba(201, 162, 39, 0.08) 0%, rgba(201, 162, 39, 0.03) 100%);
        border-color: rgba(201, 162, 39, 0.2);
    }

    .guest-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .guest-card-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        font-size: 0.9375rem;
        color: var(--ink);
    }

    .guest-card-title.primary {
        color: var(--gold-dark);
    }

    .guest-card-title svg {
        width: 18px;
        height: 18px;
    }

    .remove-guest {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: var(--white);
        border: none;
        border-radius: 8px;
        color: var(--error);
        cursor: pointer;
        transition: all 0.3s var(--ease-out);
    }

    .remove-guest:hover {
        background: var(--error-light);
        transform: scale(1.05);
    }

    .remove-guest svg {
        width: 18px;
        height: 18px;
    }

    .add-guest-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        width: 100%;
        padding: 1.25rem;
        background: var(--white);
        border: 2px dashed var(--cream-dark);
        border-radius: 16px;
        color: var(--ink-muted);
        font-size: 0.9375rem;
        font-weight: 500;
        font-family: var(--font-body);
        cursor: pointer;
        transition: all 0.3s var(--ease-out);
    }

    .add-guest-btn:hover {
        border-color: var(--gold);
        color: var(--gold-dark);
        background: rgba(201, 162, 39, 0.03);
    }

    .add-guest-btn svg {
        width: 22px;
        height: 22px;
    }

    .helper-text {
        font-size: 0.8125rem;
        color: var(--ink-muted);
        margin-top: 0.75rem;
        line-height: 1.5;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 1rem;
        padding-top: 2rem;
        border-top: 1px solid var(--cream-dark);
        margin-top: 0.5rem;
    }

    .form-actions .btn-secondary {
        min-width: 120px;
    }

    .form-actions .btn-gold {
        flex: 1;
    }

    /* Sidebar */
    .event-summary {
        position: sticky;
        top: 100px;
        animation: fadeUp 0.6s var(--ease-out) 0.1s both;
    }

    .event-summary-card {
        background: var(--white);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .event-summary-image {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .event-summary-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .event-summary-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--ink) 0%, #1a1a1a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .event-summary-placeholder::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 30% 70%, rgba(201, 162, 39, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 70% 30%, rgba(201, 162, 39, 0.1) 0%, transparent 50%);
    }

    .event-summary-placeholder svg {
        width: 48px;
        height: 48px;
        color: var(--gold);
        opacity: 0.4;
        position: relative;
        z-index: 1;
    }

    .event-summary-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: var(--white);
        padding: 0.75rem 1rem;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    }

    .event-summary-badge-day {
        font-family: var(--font-display);
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1;
    }

    .event-summary-badge-month {
        font-size: 0.6875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--gold);
    }

    .event-summary-content {
        padding: 1.75rem;
    }

    .event-summary-title {
        font-family: var(--font-display);
        font-size: 1.375rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 1.25rem;
        line-height: 1.3;
    }

    .event-summary-meta {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .event-summary-meta-item {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        font-size: 0.9375rem;
        color: var(--ink-muted);
    }

    .event-summary-meta-item svg {
        width: 18px;
        height: 18px;
        color: var(--gold);
        flex-shrink: 0;
    }

    /* Trust Badges */
    .trust-badges {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--cream-dark);
        display: flex;
        flex-direction: column;
        gap: 0.875rem;
    }

    .trust-badge {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.8125rem;
        color: var(--ink-muted);
    }

    .trust-badge svg {
        width: 16px;
        height: 16px;
        color: var(--success);
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .register-layout {
            grid-template-columns: 1fr;
            gap: 3rem;
        }

        .event-summary {
            position: static;
            order: -1;
        }
    }

    @media (max-width: 768px) {
        .register-page {
            padding: 2rem 0;
        }

        .register-form-card {
            padding: 2rem;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn-secondary {
            order: 2;
        }
    }
</style>
@endpush
    @php
        $eventDate = \Carbon\Carbon::parse($event->event_date);
    @endphp

    <section class="register-page">
        <div class="container">
            <a href="{{ route('events.show', $event->event_id) }}" class="back-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                Retour a l'evenement
            </a>

            <div class="register-layout">
                <div class="register-form">
                    <div class="register-form-card">
                        <div class="register-header">
                            <h1 class="register-title">Finalisez votre inscription</h1>
                            <p class="register-subtitle">Completez les informations ci-dessous pour confirmer votre participation.</p>
                        </div>

                        <form action="{{ route('events.register.store', $event->event_id) }}" method="POST" id="registration-form">
                            @csrf

                            <div class="form-section">
                                <div class="form-section-header">
                                    <div class="form-section-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                    </div>
                                    <h2 class="form-section-title">Vos coordonnees</h2>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="contact_name" class="form-label">Nom complet</label>
                                        <input type="text"
                                               id="contact_name"
                                               name="contact_name"
                                               class="form-input"
                                               placeholder="Jean Dupont"
                                               value="{{ old('contact_name') }}"
                                               required>
                                        @error('contact_name')
                                            <p class="form-error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="contact_email" class="form-label">Adresse email</label>
                                        <input type="email"
                                               id="contact_email"
                                               name="contact_email"
                                               class="form-input"
                                               placeholder="jean.dupont@email.com"
                                               value="{{ old('contact_email') }}"
                                               required>
                                        @error('contact_email')
                                            <p class="form-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-section">
                                <div class="form-section-header">
                                    <div class="form-section-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                            <circle cx="9" cy="7" r="4"/>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                        </svg>
                                    </div>
                                    <h2 class="form-section-title">Participants</h2>
                                </div>

                                <div id="guests-container">
                                    <div class="guest-card primary" data-guest-index="0">
                                        <div class="guest-card-header">
                                            <span class="guest-card-title primary">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                                </svg>
                                                Participant principal
                                            </span>
                                        </div>
                                        <input type="hidden" name="guests[0][is_primary]" value="1">
                                        <div class="form-row">
                                            <div class="form-group" style="margin-bottom: 0;">
                                                <label class="form-label">Nom complet</label>
                                                <input type="text"
                                                       name="guests[0][full_name]"
                                                       class="form-input"
                                                       placeholder="Jean Dupont"
                                                       value="{{ old('guests.0.full_name') }}"
                                                       required>
                                                @error('guests.0.full_name')
                                                    <p class="form-error">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="form-group" style="margin-bottom: 0;">
                                                <label class="form-label">Regime alimentaire</label>
                                                <input type="text"
                                                       name="guests[0][dietary_notes]"
                                                       class="form-input"
                                                       placeholder="Vegetarien, allergies..."
                                                       value="{{ old('guests.0.dietary_notes') }}">
                                            </div>
                                            <div class="form-group" style="display: none; ">
                                                <label class="form-label">Email</label>
                                                <input type="text"
                                                       id="primary_guest_email"
                                                       name="guests[0][email]"
                                                       class="form-input"
                                                       value="{{ old('contact_email') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" class="add-guest-btn" id="add-guest-btn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <line x1="12" y1="8" x2="12" y2="16"/>
                                        <line x1="8" y1="12" x2="16" y2="12"/>
                                    </svg>
                                    Ajouter un accompagnant
                                </button>
                                <p class="helper-text">Vous pouvez inscrire des personnes qui vous accompagneront a cet evenement.</p>
                            </div>

                            <div class="form-actions">
                                <a href="{{ route('events.show', $event->event_id) }}" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-gold btn-lg">
                                    Confirmer l'inscription
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <aside class="event-summary">
                    <div class="event-summary-card">
                        <div class="event-summary-image">
                            @if($event->image_url)
                                <img src="{{ $event->image_url }}" alt="{{ $event->title }}">
                            @else
                                <div class="event-summary-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="event-summary-badge">
                                <div class="event-summary-badge-day">{{ $eventDate->format('d') }}</div>
                                <div class="event-summary-badge-month">{{ $eventDate->translatedFormat('M') }}</div>
                            </div>
                        </div>
                        <div class="event-summary-content">
                            <h3 class="event-summary-title">{{ $event->title }}</h3>
                            <div class="event-summary-meta">
                                <div class="event-summary-meta-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                    {{ $eventDate->translatedFormat('l d F Y') }}
                                </div>
                                <div class="event-summary-meta-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    {{ $eventDate->format('H:i') }}
                                </div>
                                <div class="event-summary-meta-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    {{ $event->location }}
                                </div>
                                @if($event->max_capacity)
                                    <div class="event-summary-meta-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                            <circle cx="9" cy="7" r="4"/>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                        </svg>
                                        {{ $event->registrations_count ?? 0 }} / {{ $event->max_capacity }} places
                                    </div>
                                @endif
                            </div>

                            <div class="trust-badges">
                                <div class="trust-badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    Inscription gratuite
                                </div>
                                <div class="trust-badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    Confirmation immediate
                                </div>
                                <div class="trust-badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    Annulation flexible
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

@push('scripts')
<script>
    let guestIndex = 1;

    // Synchroniser l'email du contact avec l'email du participant principal
    const contactEmailInput = document.getElementById('contact_email');
    const primaryGuestEmailInput = document.getElementById('primary_guest_email');

    // Initialiser avec la valeur actuelle
    if (contactEmailInput && primaryGuestEmailInput) {
        primaryGuestEmailInput.value = contactEmailInput.value;

        contactEmailInput.addEventListener('input', function() {
            primaryGuestEmailInput.value = this.value;
        });
    }

    document.getElementById('add-guest-btn').addEventListener('click', function() {
        const container = document.getElementById('guests-container');
        const guestCard = document.createElement('div');
        guestCard.className = 'guest-card';
        guestCard.dataset.guestIndex = guestIndex;

        guestCard.innerHTML = `
            <div class="guest-card-header">
                <span class="guest-card-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    Accompagnant ${guestIndex}
                </span>
                <button type="button" class="remove-guest" onclick="removeGuest(this)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>
            <input type="hidden" name="guests[${guestIndex}][is_primary]" value="0">
            <div class="form-row">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Nom complet</label>
                    <input type="text"
                           name="guests[${guestIndex}][full_name]"
                           class="form-input"
                           placeholder="Nom de l'accompagnant"
                           required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Regime alimentaire</label>
                    <input type="text"
                           name="guests[${guestIndex}][dietary_notes]"
                           class="form-input"
                           placeholder="Vegetarien, allergies...">
                </div>
                 <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Email</label>
                    <input type="text"
                           name="guests[${guestIndex}][email]"
                           class="form-input"
                           placeholder="jeandupont@gmail.com"
                            required>
                </div>
            </div>
        `;

        container.appendChild(guestCard);
        guestIndex++;

        // Scroll to new guest card
        guestCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    function removeGuest(button) {
        const guestCard = button.closest('.guest-card');
        guestCard.style.opacity = '0';
        guestCard.style.transform = 'translateY(-10px)';
        setTimeout(() => guestCard.remove(), 200);
    }
</script>
@endpush
</x-app-layout>
