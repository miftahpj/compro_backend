@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <h2 class="mb-4 text-primary">Roles Management</h2>

    {{-- Info total roles & modul --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card bg-light shadow-sm">
                <div class="card-body text-primary">
                    <h5>Total Roles</h5>
                    <p class="fs-4">{{ count($roles) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-light shadow-sm">
                <div class="card-body text-primary">
                    <h5>Total Modules</h5>
                    <p class="fs-4">{{ \App\Models\ComproModul::count() }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol tambah role --}}
    <div class="mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoleModal">Tambah Role</button>
    </div>

    {{-- Tabel roles --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>Role</th>
                        <th>Modules</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td>{{ $role->nama_role }}</td>
                        <td>
                            @foreach($role->modules as $module)
                            <span class="badge bg-primary text-white">{{ $module->nama_modul }}</span>
                            @endforeach
                        </td>
                        <td>
                            {{-- Tombol edit --}}
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editRoleModal{{ $role->id_role }}">Edit</button>

                            {{-- Tombol hapus --}}
                            <form action="{{ route('admin.roles.destroy', $role->id_role) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus role ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    {{-- Modal Edit Role --}}
                    <div class="modal fade" id="editRoleModal{{ $role->id_role }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('admin.roles.update', $role->id_role) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Edit Role</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Nama Role</label>
                                            <input type="text" name="nama_role" class="form-control" value="{{ $role->nama_role }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Modules</label>
                                            <div class="d-flex flex-wrap">
                                                @foreach(\App\Models\ComproModul::all() as $modul)
                                                <div class="form-check me-3 mb-2">
                                                    <input class="form-check-input" type="checkbox" name="modul_ids[]" value="{{ $modul->id_modul }}"
                                                        {{ $role->modules->pluck('id_modul')->contains($modul->id_modul) ? 'checked' : '' }}>
                                                    <label class="form-check-label">{{ $modul->nama_modul }}</label>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Role --}}
<div class="modal fade" id="addRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.roles.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Role</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Role</label>
                        <input type="text" name="nama_role" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Modules</label>
                        <div class="d-flex flex-wrap">
                            @foreach(\App\Models\ComproModul::all() as $modul)
                            <div class="form-check me-3 mb-2">
                                <input class="form-check-input" type="checkbox" name="modul_ids[]" value="{{ $modul->id_modul }}">
                                <label class="form-check-label">{{ $modul->nama_modul }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection