

<?php $__env->startSection('title', 'Manajemen Menu'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Daftar Menu</h1>
    <p class="mb-4">Berikut adalah daftar semua menu yang tersedia di restoran. Anda dapat menambah, mengubah, atau menghapus menu dari daftar ini.</p>

    <a href="<?php echo e(route('admin.menu-items.create')); ?>" class="btn btn-primary btn-icon-split mb-4">
        <span class="icon text-white-50">
            <i class="fas fa-plus"></i>
        </span>
        <span class="text">Tambah Menu Baru</span>
    </a>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Menu</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Kategori</th> 
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $menuItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-center">
                                <?php if($item->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $item->image)); ?>" alt="<?php echo e($item->name); ?>" style="max-width: 80px; height: auto; border-radius: 5px;">
                                <?php else: ?>
                                    <small>Tanpa Gambar</small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($item->name); ?></td>
                            
                            <td><?php echo e($item->category ?? 'Lainnya'); ?></td>

                            <td>Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                            <td class="text-center">
                                <?php if($item->available): ?>
                                    <span class="badge badge-success">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Kosong</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?php echo e(route('admin.menu-items.edit', $item->id)); ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-pencil-alt"></i> Edit
                                </a>
                                <form action="<?php echo e(route('admin.menu-items.destroy', $item->id)); ?>" method="POST" style="display:inline-block; margin-left: 5px;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?');">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            
                            <td colspan="7" class="text-center">Belum ada menu yang ditambahkan.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aabid\Downloads\restaurant-app Kelompok 7\restaurant-app Kelompok 7\resources\views/admin/menu-items/index.blade.php ENDPATH**/ ?>