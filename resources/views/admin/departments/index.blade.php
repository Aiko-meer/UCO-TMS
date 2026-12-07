@include ('admin.assets.headers')

<body class="layout-app layout-sticky-subnav">

    @php($editingId = old('form_context') && str_starts_with(old('form_context'), 'edit-') ? (int) substr(old('form_context'), 5) : null)

    {{-- Add Department --}}
    <div class="modal fade" id="addDepartmentModal" tabindex="-1" role="dialog" aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-light px-4 py-3">
                    <h5 class="modal-title font-weight-bold" id="addDepartmentModalLabel">
                        <i class="material-icons text-primary mr-2" style="vertical-align: middle;">apartment</i> Add Department
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('departments.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="form_context" value="create">
                    <div class="modal-body px-4 py-4">
                        <div class="form-group mb-3">
                            <label for="department_code" class="form-label font-weight-bold text-dark">
                                Department Code <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                class="form-control text-uppercase"
                                id="department_code"
                                name="code"
                                maxlength="20"
                                placeholder="e.g. UCO"
                                value="{{ old('form_context') === 'create' ? old('code') : '' }}"
                                required>
                            <small class="form-text text-muted">Short code used in all request forms. Stored in uppercase.</small>
                        </div>
                        <div class="form-group mb-0">
                            <label for="department_name" class="form-label font-weight-bold text-dark">
                                Department Name <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                class="form-control"
                                id="department_name"
                                name="name"
                                maxlength="255"
                                placeholder="e.g. University Communication Office"
                                value="{{ old('form_context') === 'create' ? old('name') : '' }}"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer px-4 py-3">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-accent">
                            <i class="material-icons mr-1" style="font-size: 18px; vertical-align: middle;">save</i> Save Department
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit modals --}}
    @foreach ($departments as $department)
    <div class="modal fade" id="editDepartmentModal-{{ $department->id }}" tabindex="-1" role="dialog" aria-labelledby="editDepartmentModalLabel-{{ $department->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-light px-4 py-3">
                    <h5 class="modal-title font-weight-bold" id="editDepartmentModalLabel-{{ $department->id }}">
                        <i class="material-icons text-primary mr-2" style="vertical-align: middle;">edit</i> Edit Department
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('departments.update', $department) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="form_context" value="edit-{{ $department->id }}">
                    <div class="modal-body px-4 py-4">
                        <div class="form-group mb-3">
                            <label for="edit_department_code_{{ $department->id }}" class="form-label font-weight-bold text-dark">
                                Department Code <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                class="form-control text-uppercase"
                                id="edit_department_code_{{ $department->id }}"
                                name="code"
                                maxlength="20"
                                value="{{ $editingId === $department->id ? old('code') : $department->code }}"
                                required>
                            <small class="form-text text-muted">Changing the code also moves existing requests to the new code.</small>
                        </div>
                        <div class="form-group mb-0">
                            <label for="edit_department_name_{{ $department->id }}" class="form-label font-weight-bold text-dark">
                                Department Name <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                class="form-control"
                                id="edit_department_name_{{ $department->id }}"
                                name="name"
                                maxlength="255"
                                value="{{ $editingId === $department->id ? old('name') : $department->name }}"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer px-4 py-3">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-accent">
                            <i class="material-icons mr-1" style="font-size: 18px; vertical-align: middle;">save</i> Update Department
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    <div class="preloader">
        <div class="sk-chase">
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
        </div>
    </div>

    <div class="mdk-drawer-layout js-mdk-drawer-layout"
        data-push
        data-responsive-width="992px">
        <div class="mdk-drawer-layout__content page-content">

            <!-- Header -->
            @include ('admin.assets.headnavbar')
            <!-- // END Header -->

            <div class="border-bottom-2 py-32pt position-relative z-1">
                <div class="container-fluid page__container d-flex flex-column flex-md-row align-items-center text-center text-sm-left">
                    <div class="flex d-flex flex-column flex-sm-row align-items-center mb-24pt mb-md-0">
                        <div class="mb-24pt mb-sm-0 mr-sm-24pt">
                            <h2 class="mb-0">Department</h2>

                            <ol class="breadcrumb p-0 m-0">
                                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                                <li class="breadcrumb-item">Accounts</li>
                                <li class="breadcrumb-item active">Department</li>
                            </ol>
                        </div>
                    </div>

                    <div class="row" role="tablist">
                        <div class="col-auto border-left">
                            <button type="button" class="btn btn-accent" data-toggle="modal" data-target="#addDepartmentModal">
                                <i class="material-icons mr-1" style="font-size: 18px; vertical-align: middle;">add_business</i> Add Department
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid page__container">
                <div class="page-section">

                    <div class="page-separator">
                        <div class="page-separator__text">Department directory</div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <div class="search-form">
                                <input type="text"
                                    class="form-control"
                                    id="departmentSearch"
                                    placeholder="Search code or name ...">
                                <button class="btn" type="button" role="button">
                                    <i class="material-icons">search</i>
                                </button>
                            </div>
                            <div class="ml-auto text-muted small">
                                {{ $departments->count() }} department{{ $departments->count() === 1 ? '' : 's' }}
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table mb-0 thead-border-top-0 table-nowrap">
                                <thead>
                                    <tr>
                                        <th style="width: 140px;">Code</th>
                                        <th>Department Name</th>
                                        <th style="width: 150px;">Requests</th>
                                        <th style="width: 140px;" class="text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="departmentRows">
                                    @forelse ($departments as $department)
                                    <tr data-search="{{ strtolower($department->code . ' ' . $department->name) }}">
                                        <td>
                                            <span class="chip chip-outline-secondary text-uppercase">{{ $department->code }}</span>
                                        </td>
                                        <td>
                                            <p class="mb-0"><strong>{{ $department->name }}</strong></p>
                                        </td>
                                        <td>
                                            @if ($department->usage_count > 0)
                                            <span class="text-70">{{ $department->usage_count }} request{{ $department->usage_count === 1 ? '' : 's' }}</span>
                                            @else
                                            <span class="text-50">Not used yet</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-toggle="modal"
                                                data-target="#editDepartmentModal-{{ $department->id }}"
                                                title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <form action="{{ route('departments.destroy', $department) }}"
                                                method="POST"
                                                class="d-inline js-delete-department"
                                                data-code="{{ $department->code }}"
                                                data-usage="{{ $department->usage_count }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            No departments yet. Add the first one to make it available in every request form.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>
        <!-- // END drawer-layout__content -->

        <!-- drawer -->
        @include ('admin.assets.sidebar')
        <!-- // END drawer -->
    </div>
    <!-- // END drawer-layout -->

    <!-- App Settings FAB -->
    @include ('admin.assets.footer')

    <script>
        document.getElementById('departmentSearch').addEventListener('input', function () {
            const term = this.value.toLowerCase().trim();
            document.querySelectorAll('#departmentRows tr[data-search]').forEach(function (row) {
                row.style.display = row.dataset.search.includes(term) ? '' : 'none';
            });
        });

        document.querySelectorAll('.js-delete-department').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const code = form.dataset.code;
                const usage = parseInt(form.dataset.usage || '0', 10);

                if (usage > 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Department in use',
                        text: '"' + code + '" is used by ' + usage + ' request' + (usage === 1 ? '' : 's') + '. Rename it instead of deleting.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                Swal.fire({
                    icon: 'warning',
                    title: 'Delete "' + code + '"?',
                    text: 'This department will no longer appear in the request forms.',
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#d33'
                }).then(function (result) {
                    if (result.isConfirmed) form.submit();
                });
            });
        });

        @if (old('form_context') === 'create')
        $(function () {
            $('#addDepartmentModal').modal('show');
        });
        @elseif ($editingId)
        $(function () {
            $('#editDepartmentModal-{{ $editingId }}').modal('show');
        });
        @endif
    </script>

    @if(session('success') || session('error') || $errors->any())
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Good job!',
                text: @json(session('success')),
                confirmButtonText: 'OK'
            });
        @elseif(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Action Failed',
                text: @json(session('error')),
                confirmButtonText: 'OK'
            });
        @elseif($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                html: @json(implode('<br>', $errors->all())),
                confirmButtonText: 'OK'
            });
        @endif
    </script>
    @endif
</body>

</html>
