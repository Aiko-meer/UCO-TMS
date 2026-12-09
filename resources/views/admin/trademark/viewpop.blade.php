{{-- Trademark requests: request details modal --}}
@include('admin.assets.request-modal-styles')

@php
    $statusMap = [
        0 => ['Pending Review', 'warning'],
        1 => ['Approved / Done', 'success'],
        2 => ['Denied / Rejected', 'danger'],
    ];
@endphp

@foreach ($softCopies as $trade)
    @php
        $statusValue = (int) ($trade->status ?? 0);
        [$statusLabel, $statusColor] = $statusMap[$statusValue] ?? ['Unknown', 'secondary'];
        $dateToUse = $trade->date_to_use ? \Carbon\Carbon::parse($trade->date_to_use) : null;
        $fullName = trim(collect([$trade->salutation, $trade->f_name, $trade->middle_name, $trade->l_name])->filter()->implode(' '));
    @endphp

    <div class="modal fade request-modal" id="viewModal-{{ $trade->id }}" tabindex="-1" role="dialog"
        aria-labelledby="viewModalLabel-{{ $trade->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center request-modal__heading">
                        <span class="request-modal__glyph"><i class="material-icons">verified</i></span>
                        <div class="request-modal__heading">
                            <h5 class="modal-title" id="viewModalLabel-{{ $trade->id }}">Trademark Request</h5>
                            <div class="request-modal__meta">
                                <span class="request-modal__ref">{{ $trade->request_id }}</span>
                                <span>{{ $fullName ?: '—' }}</span>
                                @if ($trade->created_at)
                                <span>{{ $trade->created_at->format('M d, Y') }}</span>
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
                                <dt class="request-modal__label">Category</dt>
                                <dd class="request-modal__value">{{ $trade->category_requestor ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Position / Designation</dt>
                                <dd class="request-modal__value">{{ $trade->position ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Department / Organization</dt>
                                <dd class="request-modal__value">{{ $trade->department_org ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Contact Number</dt>
                                <dd class="request-modal__value">{{ $trade->contact_number ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Email Address</dt>
                                <dd class="request-modal__value">{{ $trade->email ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field request-modal__field--full">
                                <dt class="request-modal__label">Office / Mailing Address</dt>
                                <dd class="request-modal__value">{{ $trade->office_address ?: '—' }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="request-modal__section">
                        <h6 class="request-modal__section-title">
                            <i class="material-icons">brand_awareness</i>Trademark Usage
                        </h6>
                        <dl class="request-modal__grid">
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Trademark to Use</dt>
                                <dd class="request-modal__value">{{ $trade->trademark_to_use ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Date to Use</dt>
                                <dd class="request-modal__value">{{ $dateToUse ? $dateToUse->format('M d, Y') : 'N/A' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Category for Use</dt>
                                <dd class="request-modal__value">{{ $trade->category_trademark_use ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Target Audience</dt>
                                <dd class="request-modal__value">{{ $trade->target_audience ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Materials / Media</dt>
                                <dd class="request-modal__value">{{ $trade->materials_media ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Location of Use</dt>
                                <dd class="request-modal__value">{{ $trade->location_use ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field request-modal__field--full">
                                <dt class="request-modal__label">Purpose of Use</dt>
                                <dd class="request-modal__value">{{ $trade->purpose_of_use ?: '—' }}</dd>
                            </div>
                            @if ($trade->note)
                            <div class="request-modal__field request-modal__field--full">
                                <dt class="request-modal__label">Additional Note / Remarks</dt>
                                <dd class="request-modal__value">{{ $trade->note }}</dd>
                            </div>
                            @endif
                        </dl>
                    </section>

                    <section class="request-modal__section">
                        <h6 class="request-modal__section-title">
                            <i class="material-icons">verified_user</i>Administrative Status
                        </h6>
                        <dl class="request-modal__grid">
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Current Status</dt>
                                <dd class="request-modal__value">{{ $statusLabel }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Approved By</dt>
                                <dd class="request-modal__value">{{ $trade->approved_by ?: '—' }}</dd>
                            </div>
                            <div class="request-modal__field">
                                <dt class="request-modal__label">Reviewed / Assigned To</dt>
                                <dd class="request-modal__value">{{ $trade->produce ?: 'Not yet assigned' }}</dd>
                            </div>
                        </dl>
                    </section>
                    @include('admin.partials.request-history', ['requestId' => $trade->request_id])
                </div>

                <div class="modal-footer">
                    @if ($statusValue === 0)
                    <button type="button" class="dropdown-item text-danger" data-toggle="modal"
                        data-target="#denyModal-{{ $trade->id }}">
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
