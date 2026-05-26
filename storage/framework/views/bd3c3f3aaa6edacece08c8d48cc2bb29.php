<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pop Mart - Product List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    
    <style>
        body { 
            background-color: #f8fafc; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        .main-content { 
            margin-left: 260px; 
            padding: 30px; 
        }
        

        .top-bar {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            background: white; 
            padding: 15px 25px; 
            border-radius: 16px;
            margin-bottom: 30px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .product-card {
            border: none; 
            border-radius: 20px; 
            transition: transform 0.3s ease;
            overflow: hidden; 
            background: white; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .product-card:hover { 
            transform: translateY(-8px); 
        }
        .img-container { 
            height: 220px; 
            overflow: hidden; 
            background: #f1f1f1; 
        }
        .product-image { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }
        
        .user-avatar {
            width: 40px; 
            height: 40px; 
            background: #de2339; 
            color: white;
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <?php echo $__env->make('customer.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">
        <div class="top-bar">
            <h3 class="fw-bold m-0">Browse Products</h3>
            <div class="user-info d-flex align-items-center gap-3">
                <div class="user-avatar"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?></div>
                <div>
                    <strong class="d-block"><?php echo e(Auth::user()->name); ?></strong>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn p-0 text-danger fw-bold" style="font-size: 0.8rem;">Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="row">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card product-card h-100">
            <div class="img-container">
                <img src="<?php echo e(asset('storage/products/' . $product->image)); ?>" 
                    class="product-image" 
                    alt="<?php echo e($product->title); ?>"
                    onerror="this.src='https://via.placeholder.com/300?text=Image+Not+Found'">
            </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold text-dark mb-1"><?php echo e($product->title); ?></h6>
                        <p class="text-danger fw-bold mb-2">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
                        <span class="badge bg-light text-muted border mb-3">
                            <i class="bi bi-box-seam me-1"></i> stock: <?php echo e($product->stock); ?>

                        </span>
                    </div>
                    <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-danger w-100 fw-bold mt-2">
                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                        </button>
                    </form>
                    
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/customer/product.blade.php ENDPATH**/ ?>