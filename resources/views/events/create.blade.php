<x-app-layout>
    <x-slot name="title">Creer un evenement</x-slot>

@push('styles')
<style>
    .create-page {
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

    .create-header {
        margin-bottom: 3rem;
    }

    .create-title {
        font-family: var(--font-display);
        font-size: 2.5rem;
        font-weight: 500;
        color: var(--ink);
        margin-bottom: 0.75rem;
        letter-spacing: -0.02em;
    }

    .create-subtitle {
        color: var(--ink-muted);
        font-size: 1.0625rem;
    }

    .create-form-card {
        background: var(--white);
        border-radius: 24px;
        padding: 3rem;
        box-shadow: var(--shadow-md);
        animation: fadeUp 0.6s var(--ease-out);
    }

    .form-section {
        margin-bottom: 2.5rem;
        padding-bottom: 2.5rem;
        border-bottom: 1px solid var(--cream-dark);
    }

    .form-section:last-of-type {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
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

    .form-row-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 1.25rem;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-textarea {
        min-height: 150px;
        resize: vertical;
    }

    .form-hint {
        font-size: 0.8125rem;
        color: var(--ink-muted);
        margin-top: 0.5rem;
    }

    /* Image Upload */
    .image-upload {
        position: relative;
    }

    .image-upload-zone {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem 2rem;
        background: var(--cream);
        border: 2px dashed var(--cream-dark);
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.3s var(--ease-out);
    }

    .image-upload-zone:hover {
        border-color: var(--gold);
        background: rgba(201, 162, 39, 0.03);
    }

    .image-upload-zone.dragover {
        border-color: var(--gold);
        background: rgba(201, 162, 39, 0.08);
    }

    .image-upload-icon {
        width: 64px;
        height: 64px;
        background: var(--white);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-sm);
    }

    .image-upload-icon svg {
        width: 28px;
        height: 28px;
        color: var(--gold);
    }

    .image-upload-text {
        font-size: 1rem;
        font-weight: 500;
        color: var(--ink);
        margin-bottom: 0.25rem;
    }

    .image-upload-hint {
        font-size: 0.8125rem;
        color: var(--ink-muted);
    }

    .image-upload input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }

    .image-preview {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        display: none;
    }

    .image-preview.active {
        display: block;
    }

    .image-preview img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .image-preview-remove {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 36px;
        height: 36px;
        background: var(--white);
        border: none;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: var(--shadow-md);
        transition: all 0.3s var(--ease-out);
    }

    .image-preview-remove:hover {
        background: var(--error-light);
        color: var(--error);
    }

    .image-preview-remove svg {
        width: 18px;
        height: 18px;
    }

    /* Radio Cards */
    .radio-cards {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .radio-card {
        position: relative;
    }

    .radio-card input {
        position: absolute;
        opacity: 0;
    }

    .radio-card-content {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem;
        background: var(--cream);
        border: 2px solid transparent;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.3s var(--ease-out);
    }

    .radio-card input:checked + .radio-card-content {
        background: rgba(201, 162, 39, 0.08);
        border-color: var(--gold);
    }

    .radio-card-content:hover {
        background: var(--cream-dark);
    }

    .radio-card input:checked + .radio-card-content:hover {
        background: rgba(201, 162, 39, 0.12);
    }

    .radio-card-icon {
        width: 44px;
        height: 44px;
        background: var(--white);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .radio-card-icon svg {
        width: 22px;
        height: 22px;
        color: var(--ink-muted);
    }

    .radio-card input:checked + .radio-card-content .radio-card-icon svg {
        color: var(--gold);
    }

    .radio-card-text {
        flex: 1;
    }

    .radio-card-title {
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 0.125rem;
    }

    .radio-card-desc {
        font-size: 0.8125rem;
        color: var(--ink-muted);
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 1rem;
        padding-top: 2rem;
        border-top: 1px solid var(--cream-dark);
        margin-top: 2.5rem;
    }

    .form-actions .btn-secondary {
        min-width: 140px;
    }

    .form-actions .btn-gold {
        flex: 1;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .create-page {
            padding: 2rem 0;
        }

        .create-form-card {
            padding: 2rem;
        }

        .create-title {
            font-size: 2rem;
        }

        .form-row,
        .form-row-3 {
            grid-template-columns: 1fr;
        }

        .radio-cards {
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

    <section class="create-page">
        <div class="container">
            <a href="{{ url('/') }}" class="back-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                Retour aux evenements
            </a>

            <div class="create-header">
                <h1 class="create-title">Creer un evenement</h1>
                <p class="create-subtitle">Remplissez les informations ci-dessous pour creer votre evenement.</p>
            </div>

            <div class="create-form-card">
                <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" id="create-event-form">
                    @csrf

                    <!-- Informations generales -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </div>
                            <h2 class="form-section-title">Informations generales</h2>
                        </div>

                        <div class="form-group">
                            <label for="title" class="form-label">Titre de l'evenement</label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="form-input"
                                   placeholder="Ex: Soiree de lancement, Conference Tech..."
                                   value="{{ old('title') }}"
                                   required>
                            @error('title')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description"
                                      name="description"
                                      class="form-input form-textarea"
                                      placeholder="Decrivez votre evenement, le programme, ce que les participants peuvent attendre...">{{ old('description') }}</textarea>
                            <p class="form-hint">Une bonne description aide les participants a comprendre l'interet de votre evenement.</p>
                            @error('description')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Date et lieu -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                            </div>
                            <h2 class="form-section-title">Date et lieu</h2>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="event_date" class="form-label">Date</label>
                                <input type="date"
                                       id="event_date"
                                       name="event_date"
                                       class="form-input"
                                       value="{{ old('event_date') }}"
                                       required>
                                @error('event_date')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="event_time" class="form-label">Heure</label>
                                <input type="time"
                                       id="event_time"
                                       name="event_time"
                                       class="form-input"
                                       value="{{ old('event_time', '19:00') }}"
                                       required>
                                @error('event_time')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="location" class="form-label">Lieu</label>
                            <input type="text"
                                   id="location"
                                   name="location"
                                   class="form-input"
                                   placeholder="Ex: 123 Rue de Paris, 75001 Paris"
                                   value="{{ old('location') }}"
                                   required>
                            @error('location')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Image -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                    <circle cx="8.5" cy="8.5" r="1.5"/>
                                    <polyline points="21 15 16 10 5 21"/>
                                </svg>
                            </div>
                            <h2 class="form-section-title">Image de couverture</h2>
                        </div>

                        <div class="form-group">
                            <div class="image-upload">
                                <div class="image-upload-zone" id="upload-zone">
                                    <div class="image-upload-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="17 8 12 3 7 8"/>
                                            <line x1="12" y1="3" x2="12" y2="15"/>
                                        </svg>
                                    </div>
                                    <p class="image-upload-text">Glissez une image ou cliquez pour parcourir</p>
                                    <p class="image-upload-hint">PNG, JPG jusqu'a 5MB</p>
                                    <input type="file"
                                           id="image"
                                           name="image"
                                           accept="image/png,image/jpeg,image/jpg">
                                </div>
                                <div class="image-preview" id="image-preview">
                                    <img src="" alt="Preview" id="preview-img">
                                    <button type="button" class="image-preview-remove" id="remove-image">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="18" y1="6" x2="6" y2="18"/>
                                            <line x1="6" y1="6" x2="18" y2="18"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            @error('image')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Capacite -->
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
                            <h2 class="form-section-title">Capacite</h2>
                        </div>

                        <div class="form-group">
                            <label for="max_capacity" class="form-label">Nombre maximum de participants</label>
                            <input type="number"
                                   id="max_capacity"
                                   name="max_capacity"
                                   class="form-input"
                                   placeholder="Laissez vide pour illimite"
                                   value="{{ old('max_capacity') }}"
                                   min="1">
                            <p class="form-hint">Definissez une limite ou laissez vide pour un nombre illimite de participants.</p>
                            @error('max_capacity')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Parametres -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="form-section-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="3"/>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                                </svg>
                            </div>
                            <h2 class="form-section-title">Parametres</h2>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Visibilite</label>
                            <div class="radio-cards">
                                <label class="radio-card">
                                    <input type="radio" name="visibility" value="PUBLIC" {{ old('visibility', 'PUBLIC') === 'PUBLIC' ? 'checked' : '' }}>
                                    <div class="radio-card-content">
                                        <div class="radio-card-icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"/>
                                                <line x1="2" y1="12" x2="22" y2="12"/>
                                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                                            </svg>
                                        </div>
                                        <div class="radio-card-text">
                                            <div class="radio-card-title">Public</div>
                                            <div class="radio-card-desc">Visible par tous</div>
                                        </div>
                                    </div>
                                </label>
                                <label class="radio-card">
                                    <input type="radio" name="visibility" value="PRIVATE" {{ old('visibility') === 'PRIVATE' ? 'checked' : '' }}>
                                    <div class="radio-card-content">
                                        <div class="radio-card-icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                            </svg>
                                        </div>
                                        <div class="radio-card-text">
                                            <div class="radio-card-title">Prive</div>
                                            <div class="radio-card-desc">Sur invitation uniquement</div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            @error('visibility')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group" style="margin-top: 1.5rem;">
                            <label class="form-label">Statut</label>
                            <div class="radio-cards">
                                <label class="radio-card">
                                    <input type="radio" name="status" value="DRAFT" {{ old('status', 'DRAFT') === 'DRAFT' ? 'checked' : '' }}>
                                    <div class="radio-card-content">
                                        <div class="radio-card-icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                        </div>
                                        <div class="radio-card-text">
                                            <div class="radio-card-title">Brouillon</div>
                                            <div class="radio-card-desc">Non visible, a finaliser</div>
                                        </div>
                                    </div>
                                </label>
                                <label class="radio-card">
                                    <input type="radio" name="status" value="PUBLISHED" {{ old('status') === 'PUBLISHED' ? 'checked' : '' }}>
                                    <div class="radio-card-content">
                                        <div class="radio-card-icon">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        </div>
                                        <div class="radio-card-text">
                                            <div class="radio-card-title">Publie</div>
                                            <div class="radio-card-desc">Visible et ouvert aux inscriptions</div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            @error('status')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ url('/') }}" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-gold btn-lg">
                            Creer l'evenement
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 18px; height: 18px;">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

@push('scripts')
<script>
    // Image upload preview
    const uploadZone = document.getElementById('upload-zone');
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    const previewImg = document.getElementById('preview-img');
    const removeBtn = document.getElementById('remove-image');

    // Drag and drop
    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });

    uploadZone.addEventListener('dragleave', () => {
        uploadZone.classList.remove('dragover');
    });

    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            imageInput.files = files;
            showPreview(files[0]);
        }
    });

    // File input change
    imageInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            showPreview(e.target.files[0]);
        }
    });

    // Show preview
    function showPreview(file) {
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                uploadZone.style.display = 'none';
                imagePreview.classList.add('active');
            };
            reader.readAsDataURL(file);
        }
    }

    // Remove image
    removeBtn.addEventListener('click', () => {
        imageInput.value = '';
        previewImg.src = '';
        imagePreview.classList.remove('active');
        uploadZone.style.display = 'flex';
    });
</script>
@endpush
</x-app-layout>
