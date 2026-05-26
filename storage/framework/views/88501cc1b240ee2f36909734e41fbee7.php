<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | Pop Mart</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{
            --pop-red: #de2339;
            --pop-black: #111827;
            --pop-gray: #f8fafc;
        }

        body{
            background: var(--pop-gray);
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
        }

        /* MAIN CONTENT */
        .main-content{
            margin-left: 260px;
            padding: 35px;
        }

        /* TOP BAR */
        .top-bar{
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 18px 24px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .user-info{
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-avatar{
            width: 45px;
            height: 45px;
            background: var(--pop-red);
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }

        .logout-btn{
            border: none;
            background: none;
            color: var(--pop-red);
            font-size: 0.85rem;
            font-weight: 700;
            padding: 0;
        }

        /* TABLE CARD */
        .orders-card{
            background: white;
            border-radius: 28px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .table{
            margin: 0;
        }

        .table thead th{
            background: #f9fafb;
            border: none;
            padding: 18px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9ca3af;
            font-weight: 800;
            white-space: nowrap;
        }

        .table tbody td{
            padding: 22px 18px;
            vertical-align: middle;
            border-bottom: 1px solid #f3f4f6;
            font-weight: 600;
            color: var(--pop-black);
            white-space: nowrap;
        }

        .order-id{
            font-weight: 700;
        }

        /* STATUS */
        .badge-status{
            padding: 8px 15px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .status-pending{
            background: #fff7e6;
            color: #ff9800;
        }

        .status-processing{
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-completed{
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-cancelled{
            background: #ffebee;
            color: #d32f2f;
        }

        /* BUTTON */
        .btn-detail{
            background: var(--pop-black);
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 700;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-detail:hover{
            background: var(--pop-red);
            color: white;
        }

        /* EMPTY STATE */
        .empty-state{
            background: white;
            border-radius: 28px;
            padding: 80px 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .empty-state i{
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 20px;
            display: block;
        }

        .shop-btn{
            background: var(--pop-red);
            color: white;
            border-radius: 14px;
            padding: 12px 22px;
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
            margin-top: 10px;
        }

        .shop-btn:hover{
            background: #c81e32;
            color: white;
        }
    </style>
</head>

<body>

    <?php echo $__env->make('customer.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">

        <!-- TOP BAR -->
        <div class="top-bar">

            <h3 class="fw-bold m-0">Order History</h3>

            <div class="user-info">

                <div class="text-end">
                    <strong class="d-block">
                        <?php echo e(Auth::user()->name); ?>

                    </strong>

                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <button type="submit" class="logout-btn">
                            Logout
                        </button>
                    </form>
                </div>

                <div class="user-avatar">
                    <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                </div>

            </div>

        </div>

        <?php if($orders->count() > 0): ?>

        <!-- ORDER TABLE -->
        <div class="orders-card">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <tr>

                            <td class="order-id">
                                #<?php echo e($order->order_number); ?>

                            </td>

                            <td>
                                <?php echo e($order->created_at->format('d M Y')); ?>

                            </td>

                            <td>
                                Rp<?php echo e(number_format($order->total_amount,0,',','.')); ?>

                            </td>

                            <td class="text-uppercase">
                                <?php echo e(str_replace('_',' ', $order->payment_method)); ?>

                            </td>

                            <td>

                                <span class="badge-status status-<?php echo e(strtolower($order->status)); ?>">
                                    <?php echo e(ucfirst($order->status)); ?>

                                </span>

                            </td>


                        </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-center mt-4">
                <?php echo e($orders->links()); ?>

            </div>

        </div>

        <?php else: ?>

        <!-- EMPTY STATE -->
        <div class="empty-state">

            <i class="bi bi-box-seam"></i>

            <h4 class="fw-bold">
                No Orders Yet
            </h4>

            <p class="text-muted">
                Looks like you haven't started your collection yet.
            </p>

            <a href="<?php echo e(route('customer.products')); ?>"
               class="shop-btn">

               Start Shopping

            </a>

        </div>

        <?php endif; ?>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/customer/orders.blade.php ENDPATH**/ ?>