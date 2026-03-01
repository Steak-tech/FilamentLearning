<x-app-layout>
    <x-slot name="title">Votre avis - {{ $event->title }}</x-slot>

    @push('styles')
        <style>
            .feedback-page {
                padding: 4rem 0;
                min-height: calc(100vh - 200px);
            }

            .feedback-layout {
                display: grid;
                grid-template-columns: 1fr 380px;
                gap: 4rem;
                align-items: start;
            }

            /* Main Card */
            .feedback-card {
                background: var(--white);
                border-radius: 24px;
                padding: 3rem;
                box-shadow: var(--shadow-md);
                animation: fadeUp 0.6s var(--ease-out);
            }

            .feedback-header {
                text-align: center;
                margin-bottom: 2.5rem;
                padding-bottom: 2rem;
                border-bottom: 1px solid var(--cream-dark);
            }

            .feedback-icon {
                width: 80px;
                height: 80px;
                margin: 0 auto 1.5rem;
                background: linear-gradient(135deg, var(--gold-light) 0%, #f5e6a3 100%);
                border-radius: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 40px;
            }

            .feedback-title {
                font-family: var(--font-display);
                font-size: 2.25rem;
                font-weight: 500;
                color: var(--ink);
                margin-bottom: 0.75rem;
                letter-spacing: -0.02em;
            }

            .feedback-subtitle {
                color: var(--ink-muted);
                font-size: 1.0625rem;
                line-height: 1.6;
                max-width: 400px;
                margin: 0 auto;
            }

            /* Rating Section */
            .rating-section {
                margin-bottom: 2.5rem;
            }

            .section-label {
                display: block;
                font-size: 0.9375rem;
                font-weight: 600;
                color: var(--ink);
                margin-bottom: 1rem;
                text-align: center;
            }

            .rating-options {
                display: flex;
                justify-content: center;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .rating-option {
                position: relative;
            }

            .rating-option input {
                position: absolute;
                opacity: 0;
                pointer-events: none;
            }

            .rating-option label {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
                padding: 1.25rem 1rem;
                background: var(--cream);
                border: 2px solid var(--cream-dark);
                border-radius: 16px;
                cursor: pointer;
                transition: all 0.3s var(--ease-out);
                min-width: 90px;
            }

            .rating-option label:hover {
                border-color: var(--gold);
                transform: translateY(-4px);
                box-shadow: 0 8px 24px rgba(201, 162, 39, 0.15);
            }

            .rating-option input:checked + label {
                background: linear-gradient(135deg, rgba(201, 162, 39, 0.15) 0%, rgba(201, 162, 39, 0.05) 100%);
                border-color: var(--gold);
                box-shadow: 0 8px 24px rgba(201, 162, 39, 0.2);
            }

            .rating-emoji {
                font-size: 2.5rem;
                transition: transform 0.3s var(--ease-out);
            }

            .rating-option label:hover .rating-emoji,
            .rating-option input:checked + label .rating-emoji {
                transform: scale(1.15);
            }

            .rating-text {
                font-size: 0.8125rem;
                font-weight: 600;
                color: var(--ink-muted);
                transition: color 0.3s var(--ease-out);
            }

            .rating-option input:checked + label .rating-text {
                color: var(--gold-dark);
            }

            /* Stars Rating */
            .stars-section {
                margin-bottom: 2.5rem;
                text-align: center;
            }

            .stars-container {
                display: inline-flex;
                gap: 0.5rem;
                padding: 1rem;
                background: var(--cream);
                border-radius: 16px;
            }

            .star-input {
                position: relative;
            }

            .star-input input {
                position: absolute;
                opacity: 0;
                pointer-events: none;
            }

            .star-input label {
                display: block;
                font-size: 2.5rem;
                cursor: pointer;
                color: var(--cream-dark);
                transition: all 0.2s var(--ease-out);
            }

            .star-input label:hover,
            .star-input input:checked ~ label,
            .stars-container:has(.star-input:hover) .star-input:hover ~ .star-input label {
                color: var(--cream-dark);
            }

            .star-input:hover label,
            .star-input:has(:checked) label,
            .stars-container:has(.star-input:hover) .star-input:not(:hover ~ .star-input) label {
                color: var(--gold);
                transform: scale(1.1);
            }

            .stars-container .star-input:has(input:checked) ~ .star-input label {
                color: var(--cream-dark);
                transform: scale(1);
            }

            /* Simpler star rating with JS */
            .stars-rating {
                display: flex;
                justify-content: center;
                gap: 0.5rem;
            }

            .star-btn {
                background: none;
                border: none;
                font-size: 2.5rem;
                cursor: pointer;
                color: var(--cream-dark);
                transition: all 0.2s var(--ease-out);
                padding: 0.25rem;
            }

            .star-btn:hover {
                transform: scale(1.15);
            }

            .star-btn.active {
                color: var(--gold);
            }

            .star-btn.hover {
                color: var(--gold);
                transform: scale(1.1);
            }

            /* Comment Section */
            .comment-section {
                margin-bottom: 2rem;
            }

            .comment-label {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 0.75rem;
            }

            .comment-label span {
                font-size: 0.9375rem;
                font-weight: 600;
                color: var(--ink);
            }

            .comment-optional {
                font-size: 0.8125rem;
                color: var(--ink-muted);
                font-weight: 400;
            }

            .comment-textarea {
                width: 100%;
                min-height: 140px;
                padding: 1rem 1.25rem;
                font-size: 1rem;
                font-family: var(--font-body);
                color: var(--ink);
                background: var(--cream);
                border: 2px solid transparent;
                border-radius: 16px;
                resize: vertical;
                transition: all 0.3s var(--ease-out);
            }

            .comment-textarea:focus {
                outline: none;
                background: var(--white);
                border-color: var(--gold);
                box-shadow: 0 0 0 4px rgba(201, 162, 39, 0.1);
            }

            .comment-textarea::placeholder {
                color: var(--ink-muted);
                opacity: 0.6;
            }

            .char-count {
                text-align: right;
                font-size: 0.75rem;
                color: var(--ink-muted);
                margin-top: 0.5rem;
            }

            /* Quick Tags */
            .quick-tags {
                margin-bottom: 2rem;
            }

            .quick-tags-label {
                font-size: 0.9375rem;
                font-weight: 600;
                color: var(--ink);
                margin-bottom: 1rem;
                display: block;
            }

            .tags-grid {
                display: flex;
                flex-wrap: wrap;
                gap: 0.625rem;
            }

            .tag-option {
                position: relative;
            }

            .tag-option input {
                position: absolute;
                opacity: 0;
                pointer-events: none;
            }

            .tag-option label {
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                padding: 0.625rem 1rem;
                background: var(--white);
                border: 1.5px solid var(--cream-dark);
                border-radius: 100px;
                font-size: 0.875rem;
                color: var(--ink-muted);
                cursor: pointer;
                transition: all 0.3s var(--ease-out);
            }

            .tag-option label:hover {
                border-color: var(--gold);
                color: var(--gold-dark);
            }

            .tag-option input:checked + label {
                background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
                border-color: var(--gold);
                color: var(--white);
            }

            .tag-option label span {
                font-size: 1rem;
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

            /* Sidebar */
            .feedback-sidebar {
                position: sticky;
                top: 100px;
                animation: fadeUp 0.6s var(--ease-out) 0.1s both;
            }

            .event-recap-card {
                background: var(--white);
                border-radius: 24px;
                overflow: hidden;
                box-shadow: var(--shadow-md);
            }

            .event-recap-image {
                position: relative;
                height: 180px;
                overflow: hidden;
            }

            .event-recap-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .event-recap-placeholder {
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, var(--ink) 0%, #1a1a1a 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
            }

            .event-recap-placeholder::before {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(circle at 30% 70%, rgba(201, 162, 39, 0.15) 0%, transparent 50%),
                    radial-gradient(circle at 70% 30%, rgba(201, 162, 39, 0.1) 0%, transparent 50%);
            }

            .event-recap-placeholder svg {
                width: 48px;
                height: 48px;
                color: var(--gold);
                opacity: 0.4;
                position: relative;
                z-index: 1;
            }

            .event-recap-badge {
                position: absolute;
                top: 1rem;
                left: 1rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
                background: rgba(34, 197, 94, 0.9);
                backdrop-filter: blur(8px);
                padding: 0.5rem 1rem;
                border-radius: 100px;
                font-size: 0.75rem;
                font-weight: 600;
                color: white;
            }

            .event-recap-badge svg {
                width: 14px;
                height: 14px;
            }

            .event-recap-content {
                padding: 1.5rem;
            }

            .event-recap-title {
                font-family: var(--font-display);
                font-size: 1.25rem;
                font-weight: 600;
                color: var(--ink);
                margin-bottom: 1rem;
                line-height: 1.3;
            }

            .event-recap-meta {
                display: flex;
                flex-direction: column;
                gap: 0.75rem;
            }

            .event-recap-meta-item {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                font-size: 0.875rem;
                color: var(--ink-muted);
            }

            .event-recap-meta-item svg {
                width: 16px;
                height: 16px;
                color: var(--gold);
                flex-shrink: 0;
            }

            /* Privacy note */
            .privacy-note {
                margin-top: 1.5rem;
                padding: 1rem 1.25rem;
                background: var(--cream);
                border-radius: 12px;
                display: flex;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .privacy-note svg {
                width: 18px;
                height: 18px;
                color: var(--gold);
                flex-shrink: 0;
                margin-top: 2px;
            }

            .privacy-note p {
                font-size: 0.8125rem;
                color: var(--ink-muted);
                line-height: 1.5;
                margin: 0;
            }

            /* Success State */
            .feedback-success {
                text-align: center;
                padding: 3rem;
            }

            .success-icon {
                width: 100px;
                height: 100px;
                margin: 0 auto 2rem;
                background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                animation: scaleIn 0.5s var(--ease-out);
            }

            .success-icon svg {
                width: 50px;
                height: 50px;
                color: white;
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

            .success-title {
                font-family: var(--font-display);
                font-size: 2rem;
                font-weight: 600;
                color: var(--ink);
                margin-bottom: 1rem;
            }

            .success-text {
                color: var(--ink-muted);
                font-size: 1.0625rem;
                line-height: 1.6;
                margin-bottom: 2rem;
            }

            /* Responsive */
            @media (max-width: 1024px) {
                .feedback-layout {
                    grid-template-columns: 1fr;
                    gap: 3rem;
                }

                .feedback-sidebar {
                    position: static;
                    order: -1;
                }
            }

            @media (max-width: 768px) {
                .feedback-page {
                    padding: 2rem 0;
                }

                .feedback-card {
                    padding: 2rem;
                }

                .rating-options {
                    gap: 0.75rem;
                }

                .rating-option label {
                    min-width: 75px;
                    padding: 1rem 0.75rem;
                }

                .rating-emoji {
                    font-size: 2rem;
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

    <section class="feedback-page">
        <div class="container">
            <div class="feedback-layout">
                <div class="feedback-main">
                    <div class="feedback-card">
                        <div class="feedback-header">
                            <div class="feedback-icon">⭐</div>
                            <h1 class="feedback-title">Donnez votre avis</h1>
                            <p class="feedback-subtitle">Votre retour nous aide a organiser des evenements toujours plus reussis !</p>
                        </div>

                        <form action="{{$currentUrl}}" method="POST" id="feedback-form">
                            @csrf

                            <!-- Global Rating -->
                            <div class="rating-section">
                                <span class="section-label">Comment avez-vous trouve cet evenement ?</span>
                                <div class="rating-options">
                                    <div class="rating-option">
                                        <input type="radio" name="rating" id="rating-5" value="5" required>
                                        <label for="rating-5">
                                            <span class="rating-emoji">😍</span>
                                            <span class="rating-text">Excellent</span>
                                        </label>
                                    </div>
                                    <div class="rating-option">
                                        <input type="radio" name="rating" id="rating-4" value="4">
                                        <label for="rating-4">
                                            <span class="rating-emoji">😊</span>
                                            <span class="rating-text">Bien</span>
                                        </label>
                                    </div>
                                    <div class="rating-option">
                                        <input type="radio" name="rating" id="rating-3" value="3">
                                        <label for="rating-3">
                                            <span class="rating-emoji">😐</span>
                                            <span class="rating-text">Moyen</span>
                                        </label>
                                    </div>
                                    <div class="rating-option">
                                        <input type="radio" name="rating" id="rating-2" value="2">
                                        <label for="rating-2">
                                            <span class="rating-emoji">😕</span>
                                            <span class="rating-text">Decevant</span>
                                        </label>
                                    </div>
                                    <div class="rating-option">
                                        <input type="radio" name="rating" id="rating-1" value="1">
                                        <label for="rating-1">
                                            <span class="rating-emoji">😞</span>
                                            <span class="rating-text">Mauvais</span>
                                        </label>
                                    </div>
                                </div>
                                @error('rating')
                                <p class="form-error" style="text-align: center; margin-top: 1rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Quick Tags -->
                            <div class="quick-tags">
                                <span class="quick-tags-label">Qu'avez-vous apprecie ? (optionnel)</span>
                                <div class="tags-grid">
                                    <div class="tag-option">
                                        <input type="checkbox" name="tags[]" id="tag-ambiance" value="ambiance">
                                        <label for="tag-ambiance"><span>🎉</span> Ambiance</label>
                                    </div>
                                    <div class="tag-option">
                                        <input type="checkbox" name="tags[]" id="tag-organisation" value="organisation">
                                        <label for="tag-organisation"><span>📋</span> Organisation</label>
                                    </div>
                                    <div class="tag-option">
                                        <input type="checkbox" name="tags[]" id="tag-lieu" value="lieu">
                                        <label for="tag-lieu"><span>📍</span> Lieu</label>
                                    </div>
                                    <div class="tag-option">
                                        <input type="checkbox" name="tags[]" id="tag-accueil" value="accueil">
                                        <label for="tag-accueil"><span>👋</span> Accueil</label>
                                    </div>
                                    <div class="tag-option">
                                        <input type="checkbox" name="tags[]" id="tag-contenu" value="contenu">
                                        <label for="tag-contenu"><span>📚</span> Contenu</label>
                                    </div>
                                    <div class="tag-option">
                                        <input type="checkbox" name="tags[]" id="tag-networking" value="networking">
                                        <label for="tag-networking"><span>🤝</span> Networking</label>
                                    </div>
                                    <div class="tag-option">
                                        <input type="checkbox" name="tags[]" id="tag-restauration" value="restauration">
                                        <label for="tag-restauration"><span>🍽️</span> Restauration</label>
                                    </div>
                                    <div class="tag-option">
                                        <input type="checkbox" name="tags[]" id="tag-horaires" value="horaires">
                                        <label for="tag-horaires"><span>⏰</span> Horaires</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Comment -->
                            <div class="comment-section">
                                <div class="comment-label">
                                    <span>Votre commentaire</span>
                                    <span class="comment-optional">Optionnel</span>
                                </div>
                                <textarea
                                    name="comment"
                                    id="comment"
                                    class="comment-textarea"
                                    placeholder="Partagez votre experience, vos suggestions d'amelioration..."
                                    maxlength="1000"
                                >{{ old('comment') }}</textarea>
                                <div class="char-count"><span id="char-count">0</span> / 1000</div>
                                @error('comment')
                                <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-actions">
                                <a href="{{ url('/') }}" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-gold btn-lg">
                                    Envoyer mon avis
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                                        <line x1="22" y1="2" x2="11" y2="13"/>
                                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <aside class="feedback-sidebar">
                    <div class="event-recap-card">
                        <div class="event-recap-image">
                            @if($event->image_url)
                                <img src="{{ $event->image_url }}" alt="{{ $event->title }}">
                            @else
                                <div class="event-recap-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="event-recap-badge">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                Evenement termine
                            </div>
                        </div>
                        <div class="event-recap-content">
                            <h3 class="event-recap-title">{{ $event->title }}</h3>
                            <div class="event-recap-meta">
                                <div class="event-recap-meta-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                    {{ $eventDate->translatedFormat('l d F Y') }}
                                </div>
                                <div class="event-recap-meta-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    {{ $event->location }}
                                </div>
                            </div>

                            <div class="privacy-note">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <p>Votre avis est anonyme et nous aide a ameliorer nos futurs evenements.</p>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            // Character counter
            const commentTextarea = document.getElementById('comment');
            const charCount = document.getElementById('char-count');

            if (commentTextarea && charCount) {
                commentTextarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length;
                });
                // Initialize
                charCount.textContent = commentTextarea.value.length;
            }

            // Add ripple effect on rating selection
            document.querySelectorAll('.rating-option input').forEach(input => {
                input.addEventListener('change', function() {
                    const label = this.nextElementSibling;
                    label.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        label.style.transform = '';
                    }, 150);
                });
            });
        </script>
    @endpush
</x-app-layout>
