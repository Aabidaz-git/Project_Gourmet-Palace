

<?php $__env->startSection('title', 'Detail Pesanan ' . $order->invoice_number); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Detail Pesanan: <?php echo e($order->invoice_number); ?></h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Item yang Dipesan</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th class="text-right">Harga</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($item->menuItem->name); ?></td>
                                    <td class="text-right">Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                                    <td class="text-center"><?php echo e($item->quantity); ?></td>
                                    <td class="text-right">Rp <?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-right">Subtotal:</th>
                                    <th class="text-right">Rp <?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></th>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-right">Pajak (12%):</th>
                                    <th class="text-right">Rp <?php echo e(number_format($order->tax_amount, 0, ',', '.')); ?></th>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-right font-weight-bold h5">Grand Total:</th>
                                    <th class="text-right font-weight-bold h5">Rp <?php echo e(number_format($order->grand_total, 0, ',', '.')); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Info & Aksi</h6>
                </div>
                <div class="card-body">
                    <h5>Informasi Pelanggan</h5>
                    <p><strong>Nama:</strong> <?php echo e($order->user->name); ?></p>
                    <p><strong>Email:</strong> <?php echo e($order->user->email); ?></p>
                    <p><strong>Tanggal Pesan:</strong> <?php echo e($order->created_at->format('d F Y, H:i')); ?></p>
                    <hr>
                    <h5>Update Status Pesanan</h5>
                    <form action="<?php echo e(route('admin.orders.update', $order)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <div class="form-group">
                            <label for="status">Status Saat Ini: 
                                <span class="badge badge-lg 
                                    <?php if($order->status == 'pending'): ?> badge-warning 
                                    <?php elseif($order->status == 'processing'): ?> badge-info
                                    <?php elseif($order->status == 'completed'): ?> badge-success 
                                    <?php else: ?> badge-danger 
                                    <?php endif; ?>">
                                    <?php echo e(ucfirst($order->status)); ?>

                                </span>
                            </label>
                            <select name="status" id="status" class="form-control">
                                <option value="pending" <?php echo e($order->status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                                <option value="processing" <?php echo e($order->status == 'processing' ? 'selected' : ''); ?>>Processing</option>
                                <option value="completed" <?php echo e($order->status == 'completed' ? 'selected' : ''); ?>>Completed</option>
                                <option value="cancelled" <?php echo e($order->status == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aabid\Downloads\restaurant-app Kelompok 7\restaurant-app Kelompok 7\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>