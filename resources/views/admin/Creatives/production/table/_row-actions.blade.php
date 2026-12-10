{{-- Production request row actions. Shared by the active/month/list/archive tables.
     Actions are gated so a request only offers what the current user can actually do:
       Send Approval  -> supervisor or assigned member, only while "in progress" (2)
       Mark as Done   -> supervisor or assigned member, only while "for approval" (4)
       Deny Request   -> supervisors only, never on an already denied request --}}
@php
    $child        = $req->publishing;
    $me           = auth()->user();
    $isSupervisor = $me && in_array($me->user_type, ['admin', 'superadmin', 'creative_admin', 'content_admin'], true);
    $isAssignee   = $me && filled($child?->produce) && (string) $child->produce === (string) $me->employee_id;
    $status       = is_null($child?->status) ? -1 : (int) $child->status;
@endphp

<button type="button" class="dropdown-item" onclick="$('#viewModal-{{ $req->request_id }}').modal('show');">
    <i class="material-icons font-size-16pt text-accent mr-2">visibility</i> View Details
</button>

@if ($status === 2 && filled($child?->produce) && ($isAssignee || $isSupervisor))
<button type="button" class="dropdown-item" data-toggle="modal" data-target="#sendModal-{{ $req->request_id }}">
    <i class="material-icons text-muted mr-2" style="font-size: 16px;">send</i> Send Approval
</button>
@endif

@if ($status === 4 && ($isAssignee || $isSupervisor))
<form action="{{ route('production.done', $req->request_id) }}" method="POST" class="m-0">
    @csrf
    @method('PUT')
    <button type="submit" class="dropdown-item">
        <i class="material-icons text-muted mr-2" style="font-size: 16px;">check</i> Mark as Done
    </button>
</form>
@endif

@if ($isSupervisor && $status !== 3)
<button type="button" class="dropdown-item text-danger" data-toggle="modal" data-target="#denyModal-{{ $req->request_id }}">
    <i class="material-icons text-danger mr-2" style="font-size: 16px;">cancel</i> Deny Request
</button>
@endif

<form action="{{ route('production.destroy', $req->request_id) }}" method="POST" class="m-0 delete-form">
    @csrf
    @method('DELETE')
    <button type="button" class="dropdown-item text-danger" onclick="openDeleteModal('{{ route('production.destroy', $req->request_id) }}')">
        <i class="material-icons text-danger mr-2" style="font-size: 16px;">delete</i> Delete
    </button>
</form>
