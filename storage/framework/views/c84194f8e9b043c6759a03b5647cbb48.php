

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <h2 class="mb-4 text-primary">Roles Management</h2>

    
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card bg-light shadow-sm">
                <div class="card-body text-primary">
                    <h5>Total Roles</h5>
                    <p class="fs-4"><?php echo e(count($roles)); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-light shadow-sm">
                <div class="card-body text-primary">
                    <h5>Total Modules</h5>
                    <p class="fs-4"><?php echo e(\App\Models\ComproModul::count()); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoleModal">Tambah Role</button>
    </div>

    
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
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($role->nama_role); ?></td>
                        <td>
                            <?php $__currentLoopData = $role->modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge bg-primary text-white"><?php echo e($module->nama_modul); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </td>
                        <td>
                            
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editRoleModal<?php echo e($role->id_role); ?>">Edit</button>

                            
                            <form action="<?php echo e(route('admin.roles.destroy', $role->id_role)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus role ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    
                    <div class="modal fade" id="editRoleModal<?php echo e($role->id_role); ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="<?php echo e(route('admin.roles.update', $role->id_role)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Edit Role</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Nama Role</label>
                                            <input type="text" name="nama_role" class="form-control" value="<?php echo e($role->nama_role); ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Modules</label>
                                            <div class="d-flex flex-wrap">
                                                <?php $__currentLoopData = \App\Models\ComproModul::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modul): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="form-check me-3 mb-2">
                                                    <input class="form-check-input" type="checkbox" name="modul_ids[]" value="<?php echo e($modul->id_modul); ?>"
                                                        <?php echo e($role->modules->pluck('id_modul')->contains($modul->id_modul) ? 'checked' : ''); ?>>
                                                    <label class="form-check-label"><?php echo e($modul->nama_modul); ?></label>
                                                </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="modal fade" id="addRoleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo e(route('admin.roles.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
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
                            <?php $__currentLoopData = \App\Models\ComproModul::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modul): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="form-check me-3 mb-2">
                                <input class="form-check-input" type="checkbox" name="modul_ids[]" value="<?php echo e($modul->id_modul); ?>">
                                <label class="form-check-label"><?php echo e($modul->nama_modul); ?></label>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL 5490\Documents\compro\resources\views/admin/roles/index.blade.php ENDPATH**/ ?>