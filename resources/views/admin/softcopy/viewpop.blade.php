{{-- Soft copy requests: request details modal --}}
@include('admin.assets.request-modal-styles')

@php
    $statusMap = [
        0 => ['Pending review', 'warning', 'hourglass_top', 'Waiting for the UCO team to review this request.'],
        1 => ['Approved / Sent', 'success', 'task_alt', 'The photo has been released to the requester.'],
        2 => ['Rejected', 'danger', 'block', 'The request was declined and the requester was notified.'],
    ];
    $schoolLevelMap = [
        'college' => 'College',
        'gradstudies' => 'Graduate Studies',
    ];
@endphp

@once
<style>
    /* Soft copy modal: identity strip, summary rail and framed ID preview.
       Scoped to this request type so the other modals keep the shared look. */

    body.layout-app .request-modal--softcopy .softcopy-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, .9fr);
        gap: 1rem;
        align-items: start;
    }

    body.layout-app .request-modal--softcopy .softcopy-column {
        min-width: 0;
    }

    /* ---------- Requester identity ---------- */
    body.layout-app .request-modal--softcopy .softcopy-person {
        display: flex;
        align-items: center;
        gap: .85rem;
        padding-bottom: .95rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid #EDF1E8;
    }

    body.layout-app .request-modal--softcopy .softcopy-person__avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 25%, #3B6B4A 0%, #1B3524 70%);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18);
        color: #F2D493;
        font-size: .95rem;
        font-weight: 700;
        letter-spacing: .06em;
    }

    body.layout-app .request-modal--softcopy .softcopy-person__body {
        min-width: 0;
    }

    body.layout-app .request-modal--softcopy .softcopy-person__name {
        margin: 0;
        color: #1C2E21;
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.3;
    }

    body.layout-app .request-modal--softcopy .softcopy-person__meta {
        margin: .15rem 0 0;
        color: #8CA08D;
        font-size: .78rem;
        overflow-wrap: anywhere;
    }

    /* ---------- Pills ---------- */
    body.layout-app .request-modal--softcopy .softcopy-chip {
        display: inline-flex;
        align-items: center;
        padding: .28rem .68rem;
        border: 1px solid #DCE7D5;
        border-radius: 2rem;
        background: #F4F8EF;
        color: #3B6B4A;
        font-size: .72rem;
        font-weight: 700;
    }

    body.layout-app .request-modal--softcopy .softcopy-chip--yes {
        border-color: #CFE4CF;
        background: #EDF5EC;
        color: #2F6B45;
    }

    body.layout-app .request-modal--softcopy .softcopy-chip--no {
        border-color: #E3E9DB;
        background: #F6F5EF;
        color: #6B7F6E;
    }

    /* ---------- Status panel ---------- */
    body.layout-app .request-modal--softcopy .softcopy-status {
        display: flex;
        align-items: flex-start;
        gap: .75rem;
        padding: .85rem .9rem;
        border: 1px solid var(--tone-border, #E3E9DB);
        border-radius: .7rem;
        background: var(--tone-bg, #F6F5EF);
    }

    body.layout-app .request-modal--softcopy .softcopy-status--warning {
        --tone-bg: #FBF6E9;
        --tone-border: #EADFC2;
        --tone-ink: #8A6A1F;
    }

    body.layout-app .request-modal--softcopy .softcopy-status--success {
        --tone-bg: #EDF5EC;
        --tone-border: #CFE4CF;
        --tone-ink: #2F6B45;
    }

    body.layout-app .request-modal--softcopy .softcopy-status--danger {
        --tone-bg: #FBEFED;
        --tone-border: #E7C4BE;
        --tone-ink: #A8574A;
    }

    body.layout-app .request-modal--softcopy .softcopy-status--secondary {
        --tone-bg: #F3F4F2;
        --tone-border: #E0E3DD;
        --tone-ink: #5C6B5E;
    }

    body.layout-app .request-modal--softcopy .softcopy-status__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 2.1rem;
        height: 2.1rem;
        border-radius: .55rem;
        background: rgba(255, 255, 255, .72);
        color: var(--tone-ink, #5C6B5E);
    }

    body.layout-app .request-modal--softcopy .softcopy-status__icon .material-icons {
        font-size: 1.15rem;
    }

    body.layout-app .request-modal--softcopy .softcopy-status__label {
        display: block;
        color: var(--tone-ink, #5C6B5E);
        font-size: .76rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    body.layout-app .request-modal--softcopy .softcopy-status__hint {
        margin: .15rem 0 0;
        color: #5F6F61;
        font-size: .75rem;
        line-height: 1.45;
    }

    /* ---------- Fact rows ---------- */
    body.layout-app .request-modal--softcopy .softcopy-facts {
        margin: .85rem 0 0;
    }

    body.layout-app .request-modal--softcopy .softcopy-facts__row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 1rem;
        padding: .5rem 0;
        border-top: 1px solid #EDF1E8;
    }

    body.layout-app .request-modal--softcopy .softcopy-facts__row:first-child {
        padding-top: .85rem;
        border-top: 0;
    }

    body.layout-app .request-modal--softcopy .softcopy-facts dt {
        color: #8CA08D;
        font-size: .62rem;
        font-weight: 700;
        letter-spacing: .09em;
        text-transform: uppercase;
    }

    body.layout-app .request-modal--softcopy .softcopy-facts dd {
        margin: 0;
        color: #1C2E21;
        font-size: .8rem;
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    body.layout-app .request-modal--softcopy .softcopy-facts dd.softcopy-facts__value--mono {
        font-family: SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace;
        font-size: .74rem;
        letter-spacing: .04em;
    }

    /* ---------- Attachment preview ---------- */
    body.layout-app .request-modal--softcopy .softcopy-preview {
        position: relative;
        display: block;
        height: 230px;
        border: 1px solid #E0E7D8;
        border-radius: .75rem;
        background: repeating-linear-gradient(45deg, #F7F8F4 0 10px, #F2F4EE 10px 20px);
        overflow: hidden;
    }

    body.layout-app .request-modal--softcopy .softcopy-preview:focus-visible {
        outline: 2px solid #3B6B4A;
        outline-offset: 2px;
    }

    body.layout-app .request-modal--softcopy .softcopy-preview img {
        display: block;
        width: 100%;
        height: 100%;
        padding: .65rem;
        object-fit: contain;
    }

    body.layout-app .request-modal--softcopy .softcopy-preview__cta {
        position: absolute;
        left: .65rem;
        right: .65rem;
        bottom: .65rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        padding: .42rem .6rem;
        border-radius: .45rem;
        background: rgba(18, 36, 24, .88);
        color: #FFFDF8;
        font-size: .72rem;
        font-weight: 600;
        opacity: 0;
        transform: translateY(4px);
        transition: opacity .18s ease, transform .18s ease;
    }

    body.layout-app .request-modal--softcopy .softcopy-preview__cta .material-icons {
        font-size: .95rem;
    }

    body.layout-app .request-modal--softcopy .softcopy-preview:hover .softcopy-preview__cta,
    body.layout-app .request-modal--softcopy .softcopy-preview:focus-visible .softcopy-preview__cta {
        opacity: 1;
        transform: none;
    }

    body.layout-app .request-modal--softcopy .softcopy-file {
        display: flex;
        align-items: center;
        gap: .6rem;
        margin-top: .65rem;
        padding: .55rem .65rem;
        border: 1px solid #EDF1E8;
        border-radius: .55rem;
        background: #FAFBF8;
    }

    body.layout-app .request-modal--softcopy .softcopy-file__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 1.9rem;
        height: 1.9rem;
        border-radius: .45rem;
        background: #EDF3E7;
        color: #3B6B4A;
    }

    body.layout-app .request-modal--softcopy .softcopy-file__icon .material-icons {
        font-size: .95rem;
    }

    body.layout-app .request-modal--softcopy .softcopy-file__name {
        min-width: 0;
        flex: 1 1 auto;
        color: #1C2E21;
        font-size: .75rem;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    body.layout-app .request-modal--softcopy .softcopy-file__meta {
        display: block;
        margin-top: .1rem;
        color: #93A494;
        font-size: .68rem;
        font-weight: 400;
    }

    /* ---------- Footer ---------- */
    body.layout-app .request-modal--softcopy .softcopy-footer__note {
        display: flex;
        align-items: center;
        gap: .4rem;
        margin-right: auto;
        color: #8CA08D;
        font-size: .73rem;
        line-height: 1.4;
    }

    body.layout-app .request-modal--softcopy .softcopy-footer__note .material-icons {
        font-size: .95rem;
        color: #A9BCA3;
    }

    body.layout-app .request-modal--softcopy .softcopy-deny.btn {
        border: 1px solid #E7C4BE;
        background: #FFFFFF;
        color: #A8574A;
    }

    body.layout-app .request-modal--softcopy .softcopy-deny.btn:hover,
    body.layout-app .request-modal--softcopy .softcopy-deny.btn:focus {
        border-color: #D9A79F;
        background: #FBEFED;
        color: #8F4539;
    }

    @media (max-width: 899.98px) {
        body.layout-app .request-modal--softcopy .softcopy-layout {
            grid-template-columns: 1fr;
        }

        body.layout-app .request-modal--softcopy .softcopy-preview {
            height: 200px;
        }
    }

    @media (max-width: 575.98px) {
        body.layout-app .request-modal--softcopy .softcopy-footer__note {
            width: 100%;
            margin-bottom: .25rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        body.layout-app .request-modal--softcopy .softcopy-preview__cta {
            transition: none;
        }
    }
</style>
@endonce

@foreach ($softCopies as $soft)
    @php
        $statusValue = (int) ($soft->status ?? 0);
        [$statusLabel, $statusColor, $statusIcon, $statusHint] = $statusMap[$statusValue]
            ?? ['Unknown', 'secondary', 'help_outline', 'Status unavailable.'];

        $fullName = trim(collect([$soft->f_name, $soft->middle_name, $soft->l_name])->filter()->implode(' '));
        $initials = mb_strtoupper(mb_substr((string) $soft->f_name, 0, 1) . mb_substr((string) $soft->l_name, 0, 1)) ?: 'SC';

        $photoDate = null;
        if ($soft->date_photo) {
            try {
                $photoDate = \Carbon\Carbon::parse($soft->date_photo);
            } catch (\Throwable $e) {
                $photoDate = null;
            }
        }

        $submittedAt = $soft->created_at ? \Carbon\Carbon::parse($soft->created_at) : null;
        $schoolLevel = $soft->school_level
            ? ($schoolLevelMap[$soft->school_level] ?? \Illuminate\Support\Str::headline($soft->school_level))
            : null;

        $graduating = trim((string) $soft->is_graduating);
        $graduatingTone = strtolower($graduating) === 'yes' ? 'yes' : (strtolower($graduating) === 'no' ? 'no' : '');

        $attachmentUrl = $soft->id_attachment ? \App\Support\SecureFile::url($soft->id_attachment) : null;
        $attachmentName = $soft->id_attachment ? basename($soft->id_attachment) : null;
        $attachmentType = $soft->id_attachment ? strtoupper(pathinfo($soft->id_attachment, PATHINFO_EXTENSION)) : null;
    @endphp

    <div class="modal fade request-modal request-modal--softcopy" id="viewModal-{{ $soft->id }}" tabindex="-1" role="dialog"
        aria-labelledby="viewModalLabel-{{ $soft->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center request-modal__heading">
                        <span class="request-modal__glyph"><i class="material-icons">badge</i></span>
                        <div class="request-modal__heading">
                            <h5 class="modal-title" id="viewModalLabel-{{ $soft->id }}">Soft Copy Request</h5>
                            <div class="request-modal__meta">
                                <span class="request-modal__ref">{{ $soft->request_id }}</span>
                                <span>{{ $fullName ?: '—' }}</span>
                                @if ($submittedAt)
                                <span>{{ $submittedAt->format('M d, Y') }}</span>
                                @endif
                                <span class="badge badge-pill badge-{{ $statusColor }}">{{ $statusLabel }}</span>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body text-left">
                    <div class="softcopy-layout">
                        <div class="softcopy-column">
                            <section class="request-modal__section">
                                <h6 class="request-modal__section-title">
                                    <i class="material-icons">person_outline</i>Requester
                                </h6>

                                <div class="softcopy-person">
                                    <span class="softcopy-person__avatar" aria-hidden="true">{{ $initials }}</span>
                                    <div class="softcopy-person__body">
                                        <p class="softcopy-person__name">{{ $fullName ?: 'Unnamed requester' }}</p>
                                        <p class="softcopy-person__meta">{{ $soft->email ?: 'No email on record' }}</p>
                                    </div>
                                </div>

                                <dl class="request-modal__grid">
                                    <div class="request-modal__field">
                                        <dt class="request-modal__label">Contact Number</dt>
                                        <dd class="request-modal__value">{{ $soft->number ?: '—' }}</dd>
                                    </div>
                                    <div class="request-modal__field">
                                        <dt class="request-modal__label">ID Number</dt>
                                        <dd class="request-modal__value">{{ $soft->id_number ?: '—' }}</dd>
                                    </div>
                                    <div class="request-modal__field request-modal__field--full">
                                        <dt class="request-modal__label">Graduating This Term</dt>
                                        <dd class="request-modal__value">
                                            @if ($graduating)
                                            <span class="softcopy-chip softcopy-chip--{{ $graduatingTone }}">{{ $graduating }}</span>
                                            @else
                                            —
                                            @endif
                                        </dd>
                                    </div>
                                </dl>
                            </section>

                            <section class="request-modal__section">
                                <h6 class="request-modal__section-title">
                                    <i class="material-icons">school</i>Academic Details
                                </h6>
                                <dl class="request-modal__grid">
                                    <div class="request-modal__field">
                                        <dt class="request-modal__label">School Level</dt>
                                        <dd class="request-modal__value">{{ $schoolLevel ?: '—' }}</dd>
                                    </div>
                                    <div class="request-modal__field">
                                        <dt class="request-modal__label">Year Level</dt>
                                        <dd class="request-modal__value">{{ $soft->year_level ?: '—' }}</dd>
                                    </div>
                                    <div class="request-modal__field request-modal__field--full">
                                        <dt class="request-modal__label">Program / Course</dt>
                                        <dd class="request-modal__value">{{ $soft->program ?: '—' }}</dd>
                                    </div>
                                    <div class="request-modal__field">
                                        <dt class="request-modal__label">Year Graduated</dt>
                                        <dd class="request-modal__value">{{ $soft->grad ?: '—' }}</dd>
                                    </div>
                                    <div class="request-modal__field">
                                        <dt class="request-modal__label">Photo Date</dt>
                                        <dd class="request-modal__value">{{ $photoDate ? $photoDate->format('M d, Y') : '—' }}</dd>
                                    </div>
                                </dl>
                            </section>
                        </div>

                        <aside class="softcopy-column">
                            <section class="request-modal__section">
                                <h6 class="request-modal__section-title">
                                    <i class="material-icons">assignment</i>Request Summary
                                </h6>

                                <div class="softcopy-status softcopy-status--{{ $statusColor }}">
                                    <span class="softcopy-status__icon"><i class="material-icons">{{ $statusIcon }}</i></span>
                                    <div>
                                        <span class="softcopy-status__label">{{ $statusLabel }}</span>
                                        <p class="softcopy-status__hint">{{ $statusHint }}</p>
                                    </div>
                                </div>

                                <dl class="softcopy-facts">
                                    <div class="softcopy-facts__row">
                                        <dt>Reference</dt>
                                        <dd class="softcopy-facts__value--mono">{{ $soft->request_id ?: '—' }}</dd>
                                    </div>
                                    <div class="softcopy-facts__row">
                                        <dt>Request type</dt>
                                        <dd>Soft copy of photo</dd>
                                    </div>
                                    <div class="softcopy-facts__row">
                                        <dt>Submitted</dt>
                                        <dd>{{ $submittedAt ? $submittedAt->format('M d, Y · g:i A') : '—' }}</dd>
                                    </div>
                                </dl>
                            </section>

                            <section class="request-modal__section">
                                <h6 class="request-modal__section-title">
                                    <i class="material-icons">image</i>ID Attachment
                                </h6>

                                @if ($attachmentUrl)
                                <a class="softcopy-preview" href="{{ $attachmentUrl }}" target="_blank" rel="noopener"
                                    aria-label="Open the attached ID in a new tab">
                                    <img src="{{ $attachmentUrl }}" alt="ID attached to request {{ $soft->request_id }}" loading="lazy">
                                    <span class="softcopy-preview__cta"><i class="material-icons">open_in_full</i>Open full size</span>
                                </a>
                                <div class="softcopy-file">
                                    <span class="softcopy-file__icon"><i class="material-icons">image</i></span>
                                    <span class="softcopy-file__name">{{ $attachmentName }}
                                        <span class="softcopy-file__meta">{{ $attachmentType ? $attachmentType . ' image' : 'Image attachment' }} · opens in a new tab</span>
                                    </span>
                                </div>
                                @else
                                <div class="request-modal__empty">
                                    <i class="material-icons">hide_image</i>No ID was attached to this request.
                                </div>
                                @endif
                            </section>
                        </aside>
                    </div>

                    @include('admin.partials.request-history', ['requestId' => $soft->request_id])
                </div>

                <div class="modal-footer">
                    @if ($statusValue === 0)
                    <span class="softcopy-footer__note">
                        <i class="material-icons">info_outline</i>Denying this request emails the requester with your reason.
                    </span>
                    @endif

                    <div class="request-modal__actions">
                        @if ($statusValue === 0)
                        <button type="button" class="btn softcopy-deny" data-toggle="modal"
                            data-target="#denyModal-{{ $soft->id }}">
                            <i class="material-icons">block</i>Deny request
                        </button>
                        @endif
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
