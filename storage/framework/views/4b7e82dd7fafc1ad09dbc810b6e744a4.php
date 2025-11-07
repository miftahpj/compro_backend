

<?php $__env->startSection('title', 'Modules'); ?>

<?php $__env->startSection('content'); ?>
    <h1 class="text-2xl font-semibold mb-4">Modules</h1>
    <ul class="list-disc ml-6">
        <?php $__currentLoopData = $modules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modul): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($modul->nama_modul); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL 5490\Documents\compro\resources\views/admin/modules.blade.php ENDPATH**/ ?>