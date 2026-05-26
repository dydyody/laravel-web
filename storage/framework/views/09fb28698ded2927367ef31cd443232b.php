<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pop Mart </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    <style>
        body { 
            background-color: #f8fafc; 
            font-family: 'Plus Jakarta Sans', sans-serif; }
        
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
            margin-bottom: 15px; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .user-info { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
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

        .logout-button {
            background: none; 
            border: none; 
            color: #de2339;
            font-size: 0.85rem; 
            font-weight: 600; 
            cursor: pointer;
            padding: 0;
        }

        .welcome-card {
            background: white; 
            padding: 20px 30px; 
            border-radius: 20px 20px 0 0; 
            border: 1px solid #eef2f6;
            border-bottom: none; 
            margin-top: 0;
        }

        .carousel-container {
            border-radius: 0 0 20px 20px; 
            overflow: hidden;
            border: 1px solid #eef2f6;
            border-top: none;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        <style>
        .carousel-item {
            display: none;
        }

        .carousel-item.active {
            display: block;
        }

        .carousel-item img {
            height: 350px;
            object-fit: cover;
        }
</style>
    </style>
</head>
<body>

    <?php echo $__env->make('customer.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">
        <div class="top-bar">
            <h3 class="m-0 fw-bold">DASHBOARD</h3>
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                </div>
                <div>
                    <strong class="d-block"><?php echo e(Auth::user()->name); ?></strong>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="logout-button">Logout</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="welcome-card shadow-sm">
            <h3 class="fw-bold m-0">Welcome, <?php echo e(Auth::user()->name); ?>! 👋</h3>
            <p class="text-muted m-0 small">Senang melihatmu kembali. Mau cari koleksi Pop Mart apa hari ini?</p>
        </div>

        <div class="carousel-container mb-4">
            <div id="carouselExampleRide" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="<?php echo e(asset('images/car-1.png')); ?>" class="w-100" alt="popmart app launch">
                    </div>
                    <div class="carousel-item">
                        <img src="<?php echo e(asset('images/car-2.png')); ?>" class="w-100" alt="skullpanda">
                    </div>
                    <div class="carousel-item">
                        <img src="<?php echo e(asset('images/car-3.png')); ?>" class="w-100" alt="twinkle twinkle">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/customer/dashboard.blade.php ENDPATH**/ ?>