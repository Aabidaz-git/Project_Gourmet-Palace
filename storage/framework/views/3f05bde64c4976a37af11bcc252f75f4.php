

<?php $__env->startSection('title', 'Riwayat Pesanan Saya'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .orders-container {
        padding-top: 120px;
        max-width: 1000px;
        margin: auto;
    }
    .order-card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 1.5rem;
        padding: 1.5rem;
        border: 1px solid #eee;
        transition: box-shadow 0.3s ease;
    }
    .order-card:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #eee;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .order-header h2 {
        font-size: 1.2rem;
        font-weight: 600;
        margin: 0;
    }
    .order-status {
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: capitalize;
        color: #fff;
    }
    .order-status.pending { background-color: #ffc107; color: #333; }
    .order-status.processing { background-color: #17a2b8; }
    .order-status.completed { background-color: #28a745; }
    .order-status.cancelled { background-color: #dc3545; }
    .order-details-link {
        display: inline-block;
        margin-top: 1rem;
        text-decoration: none;
        color: var(--primary);
        font-weight: 600;
    }
    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 2rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container orders-container">
    <h1 style="font-size: 2.5rem; font-weight: bold; text-align: center; margin-bottom: 2.5rem;">Riwayat Pesanan Anda</h1>

    <?php if($orders->isEmpty()): ?>
        <div style="text-align: center; padding: 3rem; background: #fff; border-radius: 8px;">
            <p style="font-size: 1.2rem; margin-bottom: 1.5rem;">Anda belum memiliki riwayat pesanan.</p>
            <a href="<?php echo e(route('menu.index')); ?>" class="checkout-btn" style="background: var(--primary); display: inline-block; width: auto; color: white; text-decoration: none;">Mulai Memesan</a>
        </div>
    <?php else: ?>
        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="order-card">
                <div class="order-header">
                    <h2>Invoice: <?php echo e($order->invoice_number); ?></h2>
                    <span class="order-status <?php echo e($order->status); ?>"><?php echo e($order->status); ?></span>
                </div>
                <div class="order-body">
                    <p><strong>Tanggal Pesan:</strong> <?php echo e($order->created_at->format('d F Y, H:i')); ?></p>
                    <p><strong>Total Pesanan:</strong> Rp <?php echo e(number_format($order->grand_total, 0, ',', '.')); ?></p>
                    <p><strong>Jumlah Item:</strong> <?php echo e($order->items->sum('quantity')); ?></p>
                    <a href="<?php echo e(route('orders.show', $order)); ?>" class="order-details-link">Lihat Detail Pesanan &rarr;</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        <div class="pagination">
            <?php echo e($orders->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aabid\Downloads\restaurant-app Kelompok 7\restaurant-app Kelompok 7\resources\views/user/orders/index.blade.php ENDPATH**/ ?>