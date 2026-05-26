<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f4f7fe; color: #2b3674; margin: 0; }
        .main-content { margin-left: 260px; padding: 30px; min-height: 100vh; }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            background: white;
        }

        .table { vertical-align: middle; }
        .table thead th {
            background-color: #f8fafc;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 700;
            color: #a3aed0;
            border-top: none;
            padding: 15px;
        }

        .table tbody td { padding: 15px; color: #1b2559; font-weight: 600; }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
        }

        .btn-add {
            background-color: #c51939;
            color: white;
            font-weight: 700;
            border-radius: 12px;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .btn-add:hover { 
            background-color: #4318ff; 
            color: white; 
            transform: translateY(-2px); }

        .badge-stock {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

    <?php echo $__env->make('admin.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-muted small m-0">Inventory / List</p>
                <h4 class="fw-bold m-0">Product Data Management</h4>
            </div>
            <a href="<?php echo e(route('products.create')); ?>" class="btn btn-add">
                <i class="bi bi-plus-lg me-2"></i>ADD NEW PRODUCT
            </a>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">Image</th>
                                <th>Title</th>
                                <th>Price</th>
                                <th class="text-center">Stock</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center">
                                    <img src="<?php echo e(asset('/storage/products/'.$product->image)); ?>" class="product-img" alt="Product">
                                </td>
                                <td><?php echo e($product->title); ?></td>
                                <td class="text-primary fw-bold">
                                    <?php echo e("Rp " . number_format($product->price, 0, ',', '.')); ?>

                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border badge-stock">
                                        <?php echo e($product->stock); ?> Pcs
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="<?php echo e(route('products.show', $product->id)); ?>" class="btn btn-sm btn-outline-secondary border-0">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
                                        <a href="<?php echo e(route('products.edit', $product->id)); ?>" class="btn btn-sm btn-outline-primary border-0">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form onsubmit="return confirm('Apakah Anda Yakin?');" action="<?php echo e(route('products.destroy', $product->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-box2-heart" style="font-size: 3rem;"></i>
                                        <p class="mt-2">Belum ada data produk tersedia.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            <?php echo e($products->links()); ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if(session('success')): ?>
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "<?php echo e(session('success')); ?>",
                showConfirmButton: false,
                timer: 2000,
                background: '#ffffff',
                customClass: { title: 'fw-bold text-dark' }
            });
        <?php elseif(session('error')): ?>
            Swal.fire({
                icon: "error",
                title: "GAGAL!",
                text: "<?php echo e(session('error')); ?>",
                showConfirmButton: false,
                timer: 2000
            });
        <?php endif; ?>
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/products/index.blade.php ENDPATH**/ ?>