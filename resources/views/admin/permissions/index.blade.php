@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <!-- KIRI: Informasi User -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    @if(isset($user))
                    <div class="bg-blue-500 text-white rounded-full mx-auto mb-3 flex items-center justify-center" style="width:80px; height:80px; font-size:28px;">
                        {{ strtoupper(substr($user->nama_user, 0, 1)) }}
                    </div>
                    <h5 class="font-bold">{{ $user->nama_user }}</h5>
                    <hr>
                    <p><strong>User ID:</strong> #{{ $user->id_user }}</p>
                    <p><strong>Current Roles:</strong> {{ count($user->permissions) }}</p>

                    <ul class="list-group mb-3">
                        @foreach($user->permissions as $perm)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $perm->role->nama_role }}
                            <span class="badge bg-success">Active</span>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <h5 class="text-center text-muted mt-3">Pilih user untuk mengatur permission</h5>
                    <ul class="list-group mt-4">
                        @foreach($users as $userItem)
                        <a href="{{ route('admin.permissions.edit', $userItem->id_user) }}" class="list-group-item list-group-item-action">
                            {{ $userItem->nama_user }}
                        </a>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>
        </div>

        <!-- KANAN: Role & Modules -->
        @if(isset($user))
        <div class="col-md-8">
            <form action="{{ route('admin.permissions.update', $user->id_user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-primary text-white flex justify-between items-center p-3">
                        <h5 class="mb-0">Available Roles</h5>
                        <div>
                            <button type="button" class="btn btn-sm btn-light" onclick="checkAll(true)">Select All</button>
                            <button type="button" class="btn btn-sm btn-light" onclick="checkAll(false)">Deselect All</button>
                        </div>
                    </div>
                    <div class="card-body">
                        @foreach($roles as $role)
                        <div class="border rounded p-3 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->id_role }}"
                                    {{ in_array($role->id_role, $userRoles) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold">{{ $role->nama_role }}</label>
                            </div>
                            <div class="ms-4 mt-2">
                                <small class="text-muted">Modules:</small>
                                <div>
                                    @foreach($role->modules as $module)
                                    <span class="badge bg-secondary me-1">{{ $module->nama_modul }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.permissions') }}" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>

<script>
    function checkAll(state) {
        document.querySelectorAll('input[name="roles[]"]').forEach(el => el.checked = state);
    }
</script>
@endsection