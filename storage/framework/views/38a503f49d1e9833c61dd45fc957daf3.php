

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2 class="mb-4 fw-bold text-primary">🎛️ Manajemen Role & Modul</h2>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            <i class="bi bi-plus-circle"></i> Tambah Role Baru
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('admin.roles.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Role</label>
                    <input type="text" name="nama_role" class="form-control" placeholder="Contoh: Admin, Creator..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Modul</label>
                    <div class="d-flex flex-wrap gap-2">
                        <?php $__currentLoopData = $moduls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modul): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="form-check">
                                <input type="checkbox" name="modul_ids[]" value="<?php echo e($modul->id_modul); ?>" class="form-check-input" id="modul_<?php echo e($modul->id_modul); ?>">
                                <label for="modul_<?php echo e($modul->id_modul); ?>" class="form-check-label"><?php echo e($modul->nama_modul); ?></label>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </form>
        </div>
    </div>

    
    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white fw-bold">
            <i class="bi bi-people-fill"></i> Daftar Role
        </div>
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>No</th>
                        <th>Nama Role</th>
                        <th>Modul</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td class="fw-semibold"><?php echo e($role->nama_role); ?></td>
                            <td>
                                <?php if($role->permissions->isNotEmpty()): ?>
                                    <?php $__currentLoopData = $role->permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="badge bg-info text-dark mb-1"><?php echo e($perm->modul->nama_modul); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <em class="text-muted">Tidak ada modul</em>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?php echo e($role->id_role); ?>">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>

                                
                                <form action="<?php echo e(route('admin.roles.destroy', $role->id_role)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus role ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        
                        <div class="modal fade" id="editModal<?php echo e($role->id_role); ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo e($role->id_role); ?>" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <form action="<?php echo e(route('admin.roles.update', $role->id_role)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title fw-bold text-dark">
                                                <i class="bi bi-pencil"></i> Edit Role - <?php echo e($role->nama_role); ?>

                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nama Role</label>
                                                <input type="text" name="nama_role" class="form-control" value="<?php echo e($role->nama_role); ?>" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Pilih Modul</label>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <?php $__currentLoopData = $moduls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modul): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <div class="form-check">
                                                            <input type="checkbox" name="modul_ids[]" value="<?php echo e($modul->id_modul); ?>"
                                                                class="form-check-input"
                                                                id="edit_modul_<?php echo e($role->id_role); ?>_<?php echo e($modul->id_modul); ?>"
                                                                <?php if($role->permissions->contains('id_modul', $modul->id_modul)): ?> checked <?php endif; ?>>
                                                            <label for="edit_modul_<?php echo e($role->id_role); ?>_<?php echo e($modul->id_modul); ?>" class="form-check-label">
                                                                <?php echo e($modul->nama_modul); ?>

                                                            </label>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning text-dark">
                                                <i class="bi bi-save"></i> Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada role yang terdaftar</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL 5490\Documents\compro\resources\views/admin/roles.blade.php ENDPATH**/ ?>