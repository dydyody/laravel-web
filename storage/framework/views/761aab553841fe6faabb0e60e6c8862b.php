<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Cart | Pop Mart Collector</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --pop-red: #c51939;
            --pop-black: #1a1a1a;
            --pop-gray: #f8f9fa;
        }

        body {
            background-color: #fcfcfc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--pop-black);
            margin: 0;
            overflow-x: hidden;
        }

        /* --- Sidebar Style --- */
        .sidebar {
            width: 280px;
            height: 100vh;
            background: #ffffff;
            position: fixed;
            left: 0;
            top: 0;
            padding: 40px 24px;
            border-right: 1.5px solid #f0f0f0;
            z-index: 1000;
        }

        .nav_menu { 
            list-style: none; 
            padding: 0; 
            margin-top: 40px; 
        }
        .nav_item { 
            margin-bottom: 10px; 
        }
        .nav_link {
            display: flex; 
            align-items: center; 
            padding: 16px 20px;
            color: #888; 
            text-decoration: none;
            border-radius: 20px;
            font-weight: 700; 
            transition: 0.3s;
        }
        .nav_link.active {
            background: var(--pop-red); 
            color: white;
            box-shadow: 0 12px 24px rgba(197, 25, 57, 0.2);
        }
        .main-content {
            margin-left: 280px;
            padding: 30px 60px; 
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .fw-black { font-weight: 800; letter-spacing: -1.5px; }

        .header-wrapper {
            margin-bottom: 20px;
        }
        .empty-state {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-top: -40px; 
        }

        .empty-icon {
            font-size: 6rem;
            color: var(--pop-red);
            opacity: 0.15;
            margin-bottom: 10px;
        }
        .cart-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
            align-items: start;
        }

        .cart-card {
            background: white;
            border-radius: 25px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
            border: 1px solid #f0f0f0;
            transition: 0.3s;
        }
        .cart-card:hover { 
            transform: translateX(10px); 
            border-color: var(--pop-red); 
        }

        .cart-img-wrapper {
            width: 110px; 
            height: 110px; 
            background: var(--pop-gray);
            border-radius: 18px; 
            overflow: hidden;
        }
        .cart-img { 
            width: 100%; 
            height: 100%; 
            object-fit: contain; 
        }

        .summary-card {
            background: var(--pop-red);
            color: white;
            border-radius: 35px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(197, 25, 57, 0.15);
        }

        .btn-pop-checkout {
            display: block; 
            width: 100%; 
            background: var(--pop-black);
            color: white; 
            text-align: center; 
            padding: 20px;
            border-radius: 20px; 
            text-decoration: none !important;
            font-weight: 800; 
            text-transform: uppercase; 
            margin-top: 25px;
            transition: 0.3s;
        }
        .btn-pop-checkout:hover { 
            background: white; 
            color: var(--pop-red); 
            transform: translateY(-5px); 
        }

        .btn-remove {
            background: #fff1f2; 
            color: #e11d48; 
            border: none;
            width: 40px; 
            height: 40px; 
            border-radius: 12px;
        }
    </style>
</head>
<body>

    <?php echo $__env->make('customer.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">
        <div class="header-wrapper d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fw-black m-0" style="font-size: 3rem; color: var(--pop-red);">MY CART</h1>
                <p class="text-muted fw-bold m-0" style="font-size: 0.95rem;">Ready to unbox your next collection?</p>
            </div>
            
            <div class="collector-badge d-none d-lg-block">
                <div class="d-flex align-items-center bg-white p-2 px-3 rounded-4 border shadow-sm">
                    <div class="bg-danger text-white rounded-3 px-2 py-1 fw-bold me-2">C</div>
                    <div class="text-start">
                        <small class="text-muted d-block fw-bold" style="font-size: 0.6rem;">COLLECTOR</small>
                        <span class="fw-bold" style="font-size: 0.9rem;"><?php echo e(Auth::user()->name); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <?php if($cartItems->count() > 0): ?>
            <div class="cart-grid mt-4">
                <div class="cart-list">
                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="cart-card">
                            <div class="cart-img-wrapper">
                                <img src="<?php echo e(asset('storage/products/'.$item->product->image)); ?>" class="cart-img">
                            </div>
                            <div class="cart-details grow">
                                <span class="small text-muted fw-bold text-uppercase">Exclusive Figure</span>
                                <h4 class="fw-bold m-0" style="font-size: 1.2rem;"><?php echo e($item->product->title); ?></h4>
                                <p class="fw-bold m-0" style="color: var(--pop-red);">Rp <?php echo e(number_format($item->product->price, 0, ',', '.')); ?></p>
                            </div>
                            <div class="cart-actions text-end">
                                <form action="<?php echo e(route('cart.remove', $item->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn-remove"><i class="bi bi-trash3-fill"></i></button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="summary-card">
                    <h3 class="fw-bold mb-4">Summary</h3>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="opacity-75">Subtotal</span>
                        <span class="fw-bold">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="opacity-75">Shipping</span>
                        <span class="fw-bold">FREE</span>
                    </div>
                    <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="fw-black m-0">Total</h4>
                        <h2 class="fw-black m-0">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></h2>
                    </div>
                    <a href="<?php echo e(route('customer.checkout')); ?>" class="btn-pop-checkout">Checkout Now</a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div>
                    <i class="bi bi-bag-heart empty-icon d-block"></i>
                    <h2 class="fw-black" style="font-size: 2.2rem; color: var(--pop-black);">Your Cart is empty</h2>
                    <p class="text-muted mb-4">Discover our latest arrivals and start your collection today.</p>
                    <a href="<?php echo e(route('customer.products')); ?>" class="btn btn-lg rounded-pill px-5 py-2 fw-bold" style="background: var(--pop-red); color: white; font-size: 1rem;">Explore Products</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

</body>
</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/customer/cart.blade.php ENDPATH**/ ?>