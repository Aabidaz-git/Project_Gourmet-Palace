

<?php $__env->startSection('title', 'Detail Pesanan ' . $order->invoice_number); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .order-detail-container { padding-top: 120px; max-width: 900px; margin: auto; }
    .order-detail-card { background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 15px rgba(0,0,0,0.08); }
    .detail-header { border-bottom: 2px solid #f0f0f0; padding-bottom: 1rem; margin-bottom: 1.5rem; }
    .detail-header h1 { font-size: 2rem; font-weight: bold; }
    .item-table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
    .item-table th, .item-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
    .item-table th { background-color: #f9f9f9; font-weight: 600; }
    .item-table img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; margin-right: 1rem; }
    .order-summary-box { border-top: 2px solid #f0f0f0; padding-top: 1.5rem; margin-top: 1.5rem; text-align: right; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container order-detail-container">
    <div class="order-detail-card">
        <div class="detail-header">
            <h1>Detail Pesanan</h1>
            <p><strong>Invoice:</strong> <?php echo e($order->invoice_number); ?></p>
            <p><strong>Tanggal:</strong> <?php echo e($order->created_at->format('d F Y, H:i')); ?></p>
            <p><strong>Status:</strong> <span style="text-transform: capitalize; font-weight: bold;"><?php echo e($order->status); ?></span></p>
        </div>

        <h3>Item yang Dipesan</h3>
        <table class="item-table">
            <thead>
                <tr>
                    <th colspan="2">Menu</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="width: 80px;">
                        <img src="<?php echo e($item->menuItem->image ? asset('storage/' . $item->menuItem->image) : 'https://via.placeholder.com/100'); ?>" alt="<?php echo e($item->menuItem->name); ?>">
                    </td>
                    <td><?php echo e($item->menuItem->name); ?></td>
                    <td>Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                    <td><?php echo e($item->quantity); ?></td>
                    <td style="text-align: right;">Rp <?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

        <div class="order-summary-box">
            <p><strong>Subtotal:</strong> Rp <?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></p>
            <p><strong>Pajak (12%):</strong> Rp <?php echo e(number_format($order->tax_amount, 0, ',', '.')); ?></p>
            <h3 style="font-size: 1.5rem; font-weight: bold; margin-top: 0.5rem;">Grand Total: Rp <?php echo e(number_format($order->grand_total, 0, ',', '.')); ?></h3>
        </div>
        
        <div style="margin-top: 2rem; text-align: center;">
            <a href="<?php echo e(route('orders.index')); ?>" style="text-decoration: none; color: var(--primary); font-weight: 600;">&larr; Kembali ke Riwayat Pesanan</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SKUL\S4\APWEB\Tubes\restaurant-app\resources\views/user/orders/show.blade.php ENDPATH**/ ?>