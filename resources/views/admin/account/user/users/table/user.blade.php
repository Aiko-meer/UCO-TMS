@once
<style>
    /* Presence dot next to the name. Green = active in the last 5 minutes. */
    .user-presence {
        display: inline-block;
        width: 8px;
        height: 8px;
        margin-right: 6px;
        border-radius: 50%;
        vertical-align: middle;
    }

    .user-presence--online {
        background: #2F9E5B;
        box-shadow: 0 0 0 3px rgba(47, 158, 91, .16);
    }

    .user-presence--offline {
        background: #B6C2B6;
    }
</style>
@endonce

<div class="card dashboard-area-tabs p-relative o-hidden mb-lg-32pt">
                        <div class="table-responsive"
                                         data-toggle="lists"
                                         data-lists-sort-by="js-lists-values-employee-name"
                                         data-lists-values='["js-lists-values-employee-name", "js-lists-values-employer-name", "js-lists-values-projects", "js-lists-values-activity", "js-lists-values-earnings"]'>

                                        <div class="card-header">
                                            <div class="search-form">
                                                <input type="text"
                                                       class="form-control search"
                                                       placeholder="Search ...">
                                                <button class="btn"
                                                        type="button"
                                                        role="button"><i class="material-icons">search</i></button>
                                            </div>
                                        </div>

                                        <table class="table mb-0 thead-border-top-0 table-nowrap">
                                            <thead>
                                                <tr>

                                                    <th>
                                                        <a href="javascript:void(0)"
                                                           class="sort"
                                                           data-sort="js-lists-values-employee-name">Employee</a>
                                                    </th>
                                                    <th>Id</th>
                                                    <th style="width: 37px;">User Type</th>
                                                    <th style="width: 90px;">Status</th>
                                                    
                                                    
                                                    <th style="width: 160px;"
                                                        class="pl-0">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="list"
                                                   id="search">
                                            @foreach ($user as $user)
                                                @php
                                                    $lastSeen = $user->last_seen_at;
                                                    $isOnline = $lastSeen && $lastSeen->gt(now()->subMinutes(5));
                                                    $presenceTitle = $isOnline
                                                        ? 'Online now'
                                                        : ($lastSeen ? 'Last seen '.$lastSeen->diffForHumans() : 'Never signed in');
                                                @endphp
                                                <tr>

                                                    <td>

                                                        <div class="d-flex flex-column">
                                                            <p class="mb-0">
                                                                <span class="user-presence {{ $isOnline ? 'user-presence--online' : 'user-presence--offline' }}"
                                                                      title="{{ $presenceTitle }}" aria-label="{{ $presenceTitle }}"></span>
                                                                <strong class="js-lists-values-employee-name">{{$user->fullname}}</strong>
                                                            </p>
                                                            <small class="js-lists-values-employee-email text-50">{{$user->email}}</small>
                                                        </div>

                                                    </td>

                                                    <td>
                                                         <p class="mb-0"><strong class="js-lists-values-employee-name">{{$user->employee_id}}</strong></p>
                                                    </td>

                                                    <td>

                                                        <p 
                                                           class="chip chip-outline-secondary">{{$user->user_type}}</p>

                                                    </td>

                                                    <td>
                                                        @if ($user->isActive())
                                                            <span class="badge badge-success">Active</span>
                                                        @else
                                                            <span class="badge badge-warning">Pending</span>
                                                        @endif
                                                    </td>

                                                     <td class="text-right">
                                                        @if (! $user->isActive())
                                                            <form action="{{ route('user.activate', $user->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('PUT')
                                                                <button type="submit" class="btn btn-sm btn-success" title="Activate account">
                                                                    <i class="fas fa-user-check mr-1"></i> Activate
                                                                </button>
                                                            </form>
                                                        @endif
                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="$('#viewModal-{{ $user->id }}').modal('show');">
                                                            <i class="fas fa-eye mr-1"></i>
                                                        </button>
                                                        <!-- Action Button for Password Change -->
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="$('#changePasswordModal-{{ $user->id }}').modal('show');">
                                                            <i class="fas fa-key mr-1"></i> 
                                                        </button>
                                                        <!-- Delete Trigger Button -->
                                                        <button type="button" class="btn btn-sm btn-outline-danger  " data-toggle="modal" onclick="openDeleteModal('{{ $user->id }}')">
                                                            <i class="fas fa-trash-alt mr-1"></i> 
                                                        </button>
                                                       
                                                    </td>
                                                </tr>
                                               
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                       
                        

                    </div>
                       <script>
function openPasswordModal() {
    // 1. Hide the User Details modal first
    $('#userDetailsModal').modal('hide'); // Replace #userDetailsModal with your actual User Details modal ID

    // 2. Open the Change Password modal smoothly after a brief delay
    setTimeout(function() {
        $('#changePasswordModal').modal('show');
    }, 300); // 300ms delay lets the first modal close cleanly
}
</script>