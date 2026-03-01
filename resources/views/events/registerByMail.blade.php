<x-app-layout>
    <x-slot name="title">Inscription par Email - {{ $event->title }}</x-slot>

@push('styles')
<style>
    .register-mail-page {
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

    .register-mail-layout {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 4rem;
        align-items: start;
    }

    /* Form Card */
    .register-mail-card {
        background: var(--white);
        border-radius: 24px;
        padding: 3rem;
        box-shadow: var(--shadow-md);
        animation: fadeUp 0.6s var(--ease-out);
    }

    .register-mail-header {
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--cream-dark);
    }

    .register-mail-title {
        font-family: var(--font-display);
        font-size: 2.25rem;
        font-weight: 500;
        color: var(--ink);
        margin-bottom: 0.75rem;
        letter-spacing: -0.02em;
    }

    .register-mail-subtitle {
        color: var(--ink-muted);
        font-size: 1.0625rem;
        line-height: 1.6;
    }

    /* Email Input Section */
    .email-input-section {
        margin-bottom: 2rem;
    }

    .email-input-wrapper {
        display: flex;
        gap: 0.75rem;
        align-items: flex-start;
    }

    .email-input-container {
        flex: 1;
        position: relative;
    }

    .email-input-container .form-input {
        padding-right: 3rem;
    }

    .email-input-icon {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        color: var(--ink-muted);
        opacity: 0.5;
        pointer-events: none;
    }

    .add-email-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.875rem 1.5rem;
        background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
        color: var(--white);
        border: none;
        border-radius: 12px;
        font-size: 0.9375rem;
        font-weight: 600;
        font-family: var(--font-body);
        cursor: pointer;
        transition: all 0.3s var(--ease-out);
        white-space: nowrap;
    }

    .add-email-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(201, 162, 39, 0.4);
    }

    .add-email-btn:active {
        transform: translateY(0);
    }

    .add-email-btn svg {
        width: 18px;
        height: 18px;
    }

    .email-error {
        font-size: 0.8125rem;
        color: var(--error);
        margin-top: 0.5rem;
        display: none;
        align-items: center;
        gap: 0.375rem;
    }

    .email-error.show {
        display: flex;
    }

    .email-error svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    /* Email Tags Section */
    .email-tags-section {
        margin-bottom: 2rem;
    }

    .email-tags-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .email-tags-label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.9375rem;
        font-weight: 600;
        color: var(--ink);
    }

    .email-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        height: 24px;
        padding: 0 0.5rem;
        background: linear-gradient(135deg, var(--gold-light) 0%, #f5e6a3 100%);
        color: var(--gold-dark);
        font-size: 0.75rem;
        font-weight: 700;
        border-radius: 12px;
    }

    .clear-all-btn {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        background: transparent;
        border: 1px solid var(--cream-dark);
        border-radius: 8px;
        color: var(--ink-muted);
        font-size: 0.8125rem;
        font-weight: 500;
        font-family: var(--font-body);
        cursor: pointer;
        transition: all 0.3s var(--ease-out);
    }

    .clear-all-btn:hover {
        background: var(--error-light);
        border-color: var(--error);
        color: var(--error);
    }

    .clear-all-btn svg {
        width: 14px;
        height: 14px;
    }

    .email-tags-container {
        display: flex;
        flex-wrap: wrap;
        gap: 0.625rem;
        padding: 1.5rem;
        background: var(--cream);
        border-radius: 16px;
        min-height: 80px;
        border: 2px dashed transparent;
        transition: all 0.3s var(--ease-out);
    }

    .email-tags-container.empty {
        align-items: center;
        justify-content: center;
        border-color: var(--cream-dark);
        background: linear-gradient(135deg, var(--cream) 0%, rgba(245, 245, 244, 0.5) 100%);
    }

    .email-tags-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        color: var(--ink-muted);
        text-align: center;
    }

    .email-tags-placeholder svg {
        width: 32px;
        height: 32px;
        opacity: 0.4;
    }

    .email-tags-placeholder span {
        font-size: 0.875rem;
    }

    /* Email Tag */
    .email-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 0.75rem 0.625rem 1rem;
        background: var(--white);
        border: 1px solid var(--cream-dark);
        border-radius: 100px;
        font-size: 0.875rem;
        color: var(--ink);
        animation: tagIn 0.3s var(--ease-out);
        transition: all 0.2s var(--ease-out);
    }

    .email-tag:hover {
        border-color: var(--gold);
        box-shadow: 0 2px 8px rgba(201, 162, 39, 0.15);
    }

    .email-tag-icon {
        width: 16px;
        height: 16px;
        color: var(--gold);
        flex-shrink: 0;
    }

    .email-tag-text {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .email-tag-remove {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        background: var(--cream);
        border: none;
        border-radius: 50%;
        color: var(--ink-muted);
        cursor: pointer;
        transition: all 0.2s var(--ease-out);
        flex-shrink: 0;
    }

    .email-tag-remove:hover {
        background: var(--error);
        color: var(--white);
        transform: scale(1.1);
    }

    .email-tag-remove svg {
        width: 12px;
        height: 12px;
    }

    @keyframes tagIn {
        from {
            opacity: 0;
            transform: scale(0.8) translateY(-5px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    @keyframes tagOut {
        from {
            opacity: 1;
            transform: scale(1);
        }
        to {
            opacity: 0;
            transform: scale(0.8);
        }
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 1rem;
        padding-top: 2rem;
        border-top: 1px solid var(--cream-dark);
    }

    .form-actions .btn-secondary {
        min-width: 120px;
    }

    .form-actions .btn-gold {
        flex: 1;
    }

    .form-actions .btn-gold:disabled {
        background: var(--cream-dark);
        color: var(--ink-muted);
        cursor: not-allowed;
        box-shadow: none;
    }

    .form-actions .btn-gold:disabled:hover {
        transform: none;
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

    /* Info Card */
    .info-card {
        margin-top: 1.5rem;
        padding: 1.25rem;
        background: linear-gradient(135deg, rgba(201, 162, 39, 0.08) 0%, rgba(201, 162, 39, 0.03) 100%);
        border: 1px solid rgba(201, 162, 39, 0.2);
        border-radius: 16px;
    }

    .info-card-header {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        margin-bottom: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--gold-dark);
    }

    .info-card-header svg {
        width: 18px;
        height: 18px;
    }

    .info-card-text {
        font-size: 0.8125rem;
        color: var(--ink-muted);
        line-height: 1.6;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .register-mail-layout {
            grid-template-columns: 1fr;
            gap: 3rem;
        }

        .event-summary {
            position: static;
            order: -1;
        }
    }

    @media (max-width: 768px) {
        .register-mail-page {
            padding: 2rem 0;
        }

        .register-mail-card {
            padding: 2rem;
        }

        .email-input-wrapper {
            flex-direction: column;
        }

        .add-email-btn {
            width: 100%;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn-secondary {
            order: 2;
        }

        .email-tag-text {
            max-width: 150px;
        }
    }
</style>
@endpush

    @php
        $eventDate = \Carbon\Carbon::parse($event->event_date);
    @endphp

    <section class="register-mail-page">
        <div class="container">
            <a href="{{ route('events.show', $event->event_id) }}" class="back-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                Retour a l'evenement
            </a>

            <div class="register-mail-layout">
                <div class="register-mail-form">
                    <div class="register-mail-card">
                        <div class="register-mail-header">
                            <h1 class="register-mail-title">Inviter par email</h1>
                            <p class="register-mail-subtitle">Ajoutez les adresses email des personnes que vous souhaitez inviter a cet evenement. Elles recevront une invitation personnalisee.</p>
                        </div>

                        <form action="{{ route('events.register.mail.store', $event->event_id) }}" method="POST" id="email-registration-form">
                            @csrf

                            <!-- Email Input -->
                            <div class="email-input-section">
                                <label class="form-label">Adresse email</label>
                                <div class="email-input-wrapper">
                                    <div class="email-input-container">
                                        <input type="email"
                                               id="email-input"
                                               class="form-input"
                                               placeholder="exemple@email.com"
                                               autocomplete="off">
                                        <svg class="email-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                            <polyline points="22,6 12,13 2,6"/>
                                        </svg>
                                    </div>
                                    <button type="button" class="add-email-btn" id="add-email-btn">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="12" y1="5" x2="12" y2="19"/>
                                            <line x1="5" y1="12" x2="19" y2="12"/>
                                        </svg>
                                        Ajouter
                                    </button>
                                </div>
                                <p class="email-error" id="email-error">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <line x1="12" y1="8" x2="12" y2="12"/>
                                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    <span id="email-error-text">Email invalide</span>
                                </p>
                            </div>

                            <!-- Email Tags -->
                            <div class="email-tags-section">
                                <div class="email-tags-header">
                                    <span class="email-tags-label">
                                        Emails ajoutes
                                        <span class="email-count" id="email-count">0</span>
                                    </span>
                                    <button type="button" class="clear-all-btn" id="clear-all-btn" style="display: none;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg>
                                        Tout effacer
                                    </button>
                                </div>
                                <div class="email-tags-container empty" id="email-tags-container">
                                    <div class="email-tags-placeholder" id="email-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                            <polyline points="22,6 12,13 2,6"/>
                                        </svg>
                                        <span>Aucun email ajoute pour le moment</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden inputs container for form submission -->
                            <div id="hidden-emails-container"></div>

                            <div class="form-actions">
                                <a href="{{ route('events.show', $event->event_id) }}" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-gold btn-lg" id="submit-btn" disabled>
                                    Envoyer les invitations
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                                        <line x1="22" y1="2" x2="11" y2="13"/>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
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
                            </div>

                            <div class="info-card">
                                <div class="info-card-header">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <line x1="12" y1="16" x2="12" y2="12"/>
                                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                                    </svg>
                                    Comment ca marche ?
                                </div>
                                <p class="info-card-text">
                                    Les personnes invitees recevront un email avec un lien personnalise pour confirmer leur participation a l'evenement.
                                </p>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

@push('scripts')
<script>
    const emails = new Set();
    const emailInput = document.getElementById('email-input');
    const addEmailBtn = document.getElementById('add-email-btn');
    const emailError = document.getElementById('email-error');
    const emailErrorText = document.getElementById('email-error-text');
    const emailTagsContainer = document.getElementById('email-tags-container');
    const emailPlaceholder = document.getElementById('email-placeholder');
    const emailCount = document.getElementById('email-count');
    const clearAllBtn = document.getElementById('clear-all-btn');
    const submitBtn = document.getElementById('submit-btn');
    const hiddenEmailsContainer = document.getElementById('hidden-emails-container');

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function showError(message) {
        emailErrorText.textContent = message;
        emailError.classList.add('show');
        emailInput.style.borderColor = 'var(--error)';
    }

    function hideError() {
        emailError.classList.remove('show');
        emailInput.style.borderColor = '';
    }

    function updateUI() {
        const count = emails.size;
        emailCount.textContent = count;

        if (count > 0) {
            emailTagsContainer.classList.remove('empty');
            emailPlaceholder.style.display = 'none';
            clearAllBtn.style.display = 'flex';
            submitBtn.disabled = false;
        } else {
            emailTagsContainer.classList.add('empty');
            emailPlaceholder.style.display = 'flex';
            clearAllBtn.style.display = 'none';
            submitBtn.disabled = true;
        }

        // Update hidden inputs
        hiddenEmailsContainer.innerHTML = '';
        let index = 0;
        emails.forEach(email => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `emails[${index}]`;
            input.value = email;
            hiddenEmailsContainer.appendChild(input);
            index++;
        });
    }

    function createEmailTag(email) {
        const tag = document.createElement('div');
        tag.className = 'email-tag';
        tag.dataset.email = email;

        tag.innerHTML = `
            <svg class="email-tag-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
            </svg>
            <span class="email-tag-text" title="${email}">${email}</span>
            <button type="button" class="email-tag-remove" title="Supprimer">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        `;

        tag.querySelector('.email-tag-remove').addEventListener('click', () => {
            removeEmail(email, tag);
        });

        return tag;
    }

    function addEmail() {
        const email = emailInput.value.trim().toLowerCase();
        hideError();

        if (!email) {
            showError('Veuillez entrer une adresse email');
            return;
        }

        if (!isValidEmail(email)) {
            showError('Adresse email invalide');
            return;
        }

        if (emails.has(email)) {
            showError('Cet email a deja ete ajoute');
            return;
        }

        emails.add(email);
        const tag = createEmailTag(email);
        emailTagsContainer.appendChild(tag);

        emailInput.value = '';
        emailInput.focus();
        updateUI();
    }

    function removeEmail(email, tagElement) {
        emails.delete(email);
        tagElement.style.animation = 'tagOut 0.2s var(--ease-out) forwards';
        setTimeout(() => {
            tagElement.remove();
            updateUI();
        }, 200);
    }

    function clearAllEmails() {
        const tags = emailTagsContainer.querySelectorAll('.email-tag');
        tags.forEach((tag, index) => {
            setTimeout(() => {
                tag.style.animation = 'tagOut 0.15s var(--ease-out) forwards';
            }, index * 30);
        });

        setTimeout(() => {
            emails.clear();
            emailTagsContainer.querySelectorAll('.email-tag').forEach(tag => tag.remove());
            updateUI();
        }, tags.length * 30 + 150);
    }

    // Event listeners
    addEmailBtn.addEventListener('click', addEmail);

    emailInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            addEmail();
        }
    });

    emailInput.addEventListener('input', hideError);

    clearAllBtn.addEventListener('click', clearAllEmails);

    // Form submission validation
    document.getElementById('email-registration-form').addEventListener('submit', (e) => {
        if (emails.size === 0) {
            e.preventDefault();
            showError('Ajoutez au moins une adresse email');
        }
    });
</script>
@endpush
</x-app-layout>
