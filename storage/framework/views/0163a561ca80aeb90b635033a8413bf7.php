

<?php $__env->startSection('title', 'Edit Menu: ' . $menuItem->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Menu: <?php echo e($menuItem->name); ?></h1>

    <div class="card shadow mb-4">
        <form action="<?php echo e(route('admin.menu-items.update', $menuItem->id)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo method_field('PUT'); ?>
            <?php echo $__env->make('admin.menu-items.form', ['menuItem' => $menuItem], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aabid\Downloads\restaurant-app Kelompok 7\restaurant-app Kelompok 7\resources\views/admin/menu-items/edit.blade.php ENDPATH**/ ?>