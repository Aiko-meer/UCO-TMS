{{-- Soft copy requests: request details modal --}}
@include('admin.assets.request-modal-styles')

@php
    $statusMap = [
        0 => ['Pending', 'warning'],
        1 => ['Approved / Sent', 'success'],
        2 => ['Rejected', 'danger'],
    ];
@endphp

@foreach ($softCopies as $soft)
    @php
        $statusValue = (int) ($soft->status ?? 0);
        [$statusLabel, $statusColor] = $statusMap[$statusValue] ?? ['Unknown', 'secondary'];
        $fullName = trim(collect([$soft->f_name, $soft->middle_name, $soft->l_name])->filter()->implode(' '));
        $photoDate = $soft->date_photo ? \Carbon\Carbon::parse($soft->date_photo) : null;
    @endphp

    <div class="modal fade request-modal" id="viewModal-{{ $soft->id }}" tabindex="-1" role="dialog"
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
                                @if ($soft->created_at)
                                <span>{{ $soft->created_at->format('M d, Y') }}</span>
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
                    <section class="request-modal__section">
                        <h6 class="request-modal__section-title">
                            <i class="material-icons">person_outline</i>Requester
                        </h6>
                        <dl class="request-modal__grid">
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Full Name</dt>
                                <dd class="request-modal__value">{{ $fullName ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Email Address</dt>
                                <dd class="request-modal__value">{{ $soft->email ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Contact Number</dt>
                                <dd class="request-modal__value">{{ $soft->number ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Graduating Status</dt>
                                <dd class="request-modal__value">{{ $soft->is_graduating ?: '—' }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="request-modal__section">
                        <h6 class="request-modal__section-title">
                            <i class="material-icons">school</i>Academic Details
                        </h6>
                        <dl class="request-modal__grid">
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Alumni</dt>
                                <dd class="request-modal__value">{{ $soft->grad ?: 'Undergrad' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">School Level</dt>
                                <dd class="request-modal__value">{{ $soft->school_level ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Program / Course</dt>
                                <dd class="request-modal__value">{{ $soft->program ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Year Level</dt>
                                <dd class="request-modal__value">{{ $soft->year_level ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Year Graduated</dt>
                                <dd class="request-modal__value">{{ $soft->grad ?: 'N/A' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Photo Date</dt>
                                <dd class="request-modal__value">{{ $photoDate ? $photoDate->format('M d, Y') : 'N/A' }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="request-modal__section">
                        <h6 class="request-modal__section-title">
                            <i class="material-icons">attachment</i>ID Attachment
                        </h6>
                        @if ($soft->id_attachment)
                        <a href="{{ \App\Support\SecureFile::url($soft->id_attachment) }}" target="_blank" rel="noopener"
                            class="d-inline-block" title="Click to view the full image">
                            <img src="{{ \App\Support\SecureFile::url($soft->id_attachment) }}" alt="Attached student ID"
                                class="img-fluid rounded" style="max-height: 260px; border: 1px solid #E0E7D8;">
                        </a>
                        <p class="request-modal__value request-modal__value--muted mt-2 mb-0">Click the image to open the full size.</p>
                        @else
                        <div class="request-modal__empty">
                            <i class="material-icons">hide_image</i>No ID was attached to this request.
                        </div>
                        @endif
                    </section>
                    @include('admin.partials.request-history', ['requestId' => $soft->request_id])
                </div>

                <div class="modal-footer">
                    @if ($statusValue === 0)
                    <button type="button" class="dropdown-item text-danger" data-toggle="modal"
                        data-target="#denyModal-{{ $soft->id }}">
                        <i class="material-icons">block</i>Deny Request
                    </button>
                    @endif
                    <div class="request-modal__actions">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
