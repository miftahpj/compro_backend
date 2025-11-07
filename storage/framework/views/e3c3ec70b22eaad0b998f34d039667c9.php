

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row">
        <!-- KIRI: Informasi User -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <?php if(isset($user)): ?>
                        <div class="bg-blue-500 text-white rounded-full mx-auto mb-3 flex items-center justify-center" style="width:80px; height:80px; font-size:28px;">
                            <?php echo e(strtoupper(substr($user->nama_user, 0, 1))); ?>

                        </div>
                        <h5 class="font-bold"><?php echo e($user->nama_user); ?></h5>
                        <hr>
                        <p><strong>User ID:</strong> #<?php echo e($user->id_user); ?></p>
                        <p><strong>Current Roles:</strong> <?php echo e(count($user->permissions)); ?></p>

                        <ul class="list-group mb-3">
                            <?php $__currentLoopData = $user->permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?php echo e($perm->role->nama_role); ?>

                                    <span class="badge bg-success">Active</span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php else: ?>
                        <h5 class="text-center text-muted mt-3">Pilih user untuk mengatur permission</h5>
                        <ul class="list-group mt-4">
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('admin.user_permissions.edit', $userItem->id_user)); ?>" class="list-group-item list-group-item-action">
                                    <?php echo e($userItem->nama_user); ?>

                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- KANAN: Role & Modules -->
        <?php if(isset($user)): ?>
        <div class="col-md-8">
            <form action="<?php echo e(route('admin.user_permissions.update', $user->id_user)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-primary text-white flex justify-between items-center p-3">
                        <h5 class="mb-0">Available Roles</h5>
                        <div>
                            <button type="button" class="btn btn-sm btn-light" onclick="checkAll(true)">Select All</button>
                            <button type="button" class="btn btn-sm btn-light" onclick="checkAll(false)">Deselect All</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border rounded p-3 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="<?php echo e($role->id_role); ?>"
                                           <?php echo e(in_array($role->id_role, $userRoles) ? 'checked' : ''); ?>>
                                    <label class="form-check-label fw-bold"><?php echo e($role->nama_role); ?></label>
                                </div>
                                <div class="ms-4 mt-2">
                                    <small class="text-muted">Modules:</small>
                                    <div>
                                        <?php $__currentLoopData = $role->modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge bg-secondary me-1"><?php echo e($module->nama_modul); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="<?php echo e(route('admin.user_permissions.index')); ?>" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function checkAll(state) {
    document.querySelectorAll('input[name="roles[]"]').forEach(el => el.checked = state);
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL 5490\Documents\compro\resources\views/admin/permission.blade.php ENDPATH**/ ?>