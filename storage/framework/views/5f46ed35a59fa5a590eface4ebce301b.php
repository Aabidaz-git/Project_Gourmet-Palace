

<?php $__env->startSection('title', 'Kelola Pesanan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Daftar Pesanan</h1>

    <div class="mb-4">
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm <?php echo e(request('status') == '' ? 'btn-primary' : 'btn-secondary'); ?>">Semua</a>
        <a href="<?php echo e(route('admin.orders.index', ['status' => 'pending'])); ?>" class="btn btn-sm <?php echo e(request('status') == 'pending' ? 'btn-warning' : 'btn-secondary'); ?>">Pending</a>
        <a href="<?php echo e(route('admin.orders.index', ['status' => 'processing'])); ?>" class="btn btn-sm <?php echo e(request('status') == 'processing' ? 'btn-info' : 'btn-secondary'); ?>">Processing</a>
        <a href="<?php echo e(route('admin.orders.index', ['status' => 'completed'])); ?>" class="btn btn-sm <?php echo e(request('status') == 'completed' ? 'btn-success' : 'btn-secondary'); ?>">Completed</a>
        <a href="<?php echo e(route('admin.orders.index', ['status' => 'cancelled'])); ?>" class="btn btn-sm <?php echo e(request('status') == 'cancelled' ? 'btn-danger' : 'btn-secondary'); ?>">Cancelled</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Grand Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($order->invoice_number); ?></td>
                                <td><?php echo e($order->user->name); ?></td>
                                <td><?php echo e($order->created_at->format('d M Y, H:i')); ?></td>
                                <td>Rp <?php echo e(number_format($order->grand_total, 0, ',', '.')); ?></td>
                                <td>
                                    <span class="badge 
                                        <?php if($order->status == 'pending'): ?> badge-warning 
                                        <?php elseif($order->status == 'processing'): ?> badge-info
                                        <?php elseif($order->status == 'completed'): ?> badge-success 
                                        <?php else: ?> badge-danger 
                                        <?php endif; ?>">
                                        <?php echo e(ucfirst($order->status)); ?>

                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada pesanan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                <?php echo e($orders->appends(request()->query())->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aabid\Downloads\restaurant-app Kelompok 7\restaurant-app Kelompok 7\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>