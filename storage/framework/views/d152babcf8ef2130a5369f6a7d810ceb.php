<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">



    <style>

        body { background-color: #f8fafc; color: #334155; }



        /* Memberi ruang agar tidak tertutup sidebar */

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

            border-radius: 12px;

            margin-bottom: 30px;

            box-shadow: 0 2px 4px rgba(0,0,0,0.02);

        }



        .user-info { display: flex; align-items: center; gap: 15px; }

        .user-avatar {

            width: 45px;

            height: 45px;

            background: #de2339;

            color: white;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: bold;

            font-size: 1.2rem;

        }



        .logout-btn {

            background: none;

            border: none;

            color: #ef4444;

            font-weight: 600;

            font-size: 0.8rem;

            cursor: pointer;

        }



        /* Stats Card Styling */

        .stats-grid {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));

            gap: 20px;

            margin-bottom: 30px;

        }



        .stat-card {

            background: white;

            padding: 25px;

            border-radius: 16px;

            display: flex;

            align-items: center;

            gap: 20px;

            box-shadow: 0 4px 6px rgba(0,0,0,0.04);

        }



        .stat-icon {

            width: 50px;

            height: 50px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 1.5rem;

        }



        .purple {

            background: #f5f3ff;

            color: #7c3aed;

        }

        .blue {

            background: #eff6ff;

            color: #2563eb;

        }

        .green {

            background: #f0fdf4;

            color: #16a34a; }



        .stat-info h3 {

            margin: 0;

            font-size: 1.5rem;

            font-weight: 700;

        }

        .stat-info p {

             margin: 0;

             color: #64748b;

             font-size: 0.9rem;

        }



        .quick-actions {

            background: white;

            padding: 25px;

            border-radius: 16px;

        }

        .action-btn {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            padding: 10px 20px;

            border-radius: 8px;

            background: #f1f5f9;

            color: #334155;

            text-decoration: none;
            margin-right: 10px;
            transition: 0.2s;
        }

        .action-btn:hover {
            background: #de2339;
            color: white;
        }

    </style>

</head>

<body>



    <?php echo $__env->make('admin.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>



    <div class="main-content">

        <div class="top-bar">

            <h2 class="h4 m-0 fw-bold">Dashboard</h2>

            <div class="user-info">

                <div class="user-avatar">

                    <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>


                </div>

                <div>

                    <strong class="d-block text-capitalize"><?php echo e(Auth::user()->name); ?></strong>

                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">

                        <?php echo csrf_field(); ?>

                        <button type="submit" class="logout-btn p-0">Logout</button>

                    </form>

                </div>

            </div>

        </div>



        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon purple"><i class="bi bi-box-seam"></i></div>

                <div class="stat-info">

                    <h3><?php echo e($productCount ?? '-'); ?></h3>

                    <p>Total Products</p>

                </div>      

            </div>

            <div class="stat-card">

                <div class="stat-icon blue"><i class="bi bi-cart-check"></i></div>

                <div class="stat-info">

                    <h3><?php echo e($orderCount ?? '-'); ?></h3>

                    <p>Total Orders</p>

                </div>

            </div>

            <div class="stat-card">

                <div class="stat-icon green"><i class="bi bi-currency-dollar"></i></div>

                <div class="stat-info">

                    <h3><?php echo e($revenue ?? '-'); ?></h3>

                    <p>Total Revenue</p>

                </div>

            </div>

        </div>



        <div class="quick-actions">

            <h5 class="fw-bold mb-3">Quick Actions</h5>

            <div class="d-flex">

                <a href="<?php echo e(route('products.index')); ?>" class="action-btn">

                    <i class="bi bi-box-seam"></i> Manage Products

                </a>

                <a href="<?php echo e(route('products.create')); ?>" class="action-btn">

                    <i class="bi bi-plus-circle"></i> Add New Product

                </a>

            </div>

        </div>

    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/admin/index.blade.php ENDPATH**/ ?>