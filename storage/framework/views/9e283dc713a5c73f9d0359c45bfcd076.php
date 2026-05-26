<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PopMart | Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{
            --pop-red: #de2339;
            --pop-black: #111827;
            --pop-bg: #f8fafc;
        }

        body{
            background: var(--pop-bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
        }

        /* MAIN CONTENT */
        .main-content{
            margin-left: 260px;
            padding: 40px;
            min-height: 100vh;
        }

        /* HEADER */
        .header-accent{
            width: 55px;
            height: 8px;
            background: var(--pop-red);
            border-radius: 20px;
            margin-bottom: 14px;
        }

        /* CARD */
        .orders-card{
            background: white;
            border-radius: 30px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }

        /* TABLE */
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
            color: #94a3b8;
            font-weight: 800;
            white-space: nowrap;
        }

        .table tbody td{
            padding: 22px 18px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-weight: 600;
            white-space: nowrap;
        }

        .table tbody tr:hover{
            background: #fcfcfc;
        }
        .badge-status{
            padding: 8px 15px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-pending{
            background: #fff7e6;
            color: #d97706;
        }

        .status-processing{
            background: #eff6ff;
            color: #2563eb;
        }

        .status-complete{
            background: #ecfdf5;
            color: #059669;
        }

        .status-cancelled{
            background: #fef2f2;
            color: #dc2626;
        }

        .status-paid{
            background: #ecfdf5;
            color: #059669;
        }

        .status-unpaid{
            background: #fef2f2;
            color: #dc2626;
        }

        /* BUTTONS */
        .btn-detail{
            background: var(--pop-black);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 9px 16px;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-detail:hover{
            background: var(--pop-red);
            color: white;
        }

        .btn-confirm{
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 9px 16px;
            font-size: 0.8rem;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-confirm:hover{
            background: #15803d;
            color: white;
        }

        /* PAGINATION */
        .pagination .page-link{
            border: none;
            margin: 0 3px;
            border-radius: 10px;
            color: var(--pop-red);
            font-weight: 700;
        }

        .pagination .page-item.active .page-link{
            background: var(--pop-red);
            color: white;
        }
    </style>
</head>

<body>

    <?php echo $__env->make('admin.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">

        <!-- HEADER -->
        <div class="mb-5">

            <div class="header-accent"></div>

            <p class="text-muted small m-0">
                Sales / Logistics
            </p>

            <h2 class="fw-bold m-0">
                Manage Orders
            </h2>

        </div>

        <!-- SUCCESS ALERT -->
        <?php if(session('success')): ?>

        <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">

            <i class="bi bi-check-circle-fill me-2"></i>

            <?php echo e(session('success')); ?>


        </div>

        <?php endif; ?>

        <!-- TABLE CARD -->
        <div class="orders-card">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Payment Status</th>
                            <th class="text-center">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <tr>

                            <!-- ORDER NUMBER -->
                            <td class="fw-bold text-dark">
                                #<?php echo e($order->order_number); ?>

                            </td>

                            <!-- DATE -->
                            <td>
                                <?php echo e($order->created_at->format('d M Y')); ?>

                            </td>

                            <!-- CUSTOMER -->
                            <td>
                                <?php echo e($order->user->name); ?>

                            </td>

                            <!-- TOTAL -->
                            <td class="fw-bold text-danger">
                                Rp<?php echo e(number_format($order->total_amount,0,',','.')); ?>

                            </td>

                            <!-- PAYMENT -->
                            <td class="text-uppercase">
                                <?php echo e(str_replace('_',' ', $order->payment_method)); ?>

                            </td>

                            <!-- ORDER STATUS -->
                            <td>

                                <span class="badge-status status-<?php echo e(strtolower($order->status)); ?>">

                                    <?php echo e(ucfirst($order->status)); ?>


                                </span>

                            </td>

                            <!-- PAYMENT STATUS -->
                            <td>

                                <span class="badge-status status-<?php echo e(strtolower($order->payment_status)); ?>">

                                    <?php echo e(ucfirst($order->payment_status)); ?>


                                </span>

                            </td>

                            <!-- ACTION -->
                            <td>

                                <div class="d-flex justify-content-center gap-2">

                                    <!-- DETAILS -->
                                    <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>"
                                       class="btn-detail">

                                        <i class="bi bi-eye-fill me-1"></i>
                                        Details

                                    </a>

                                    <!-- CONFIRM BUTTON -->
                                    <?php if($order->status == 'pending'): ?>

                                    <form action="<?php echo e(route('admin.orders.update', $order->id)); ?>"
                                        method="POST">

                                        <?php echo csrf_field(); ?>
                                     
                                        <input type="hidden" name="status" value="complete">
                                        <input type="hidden" name="payment_status" value="paid">

                                        <button type="submit" class="btn btn-confirm">

                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Confirm

                                        </button>

                                    </form>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-between align-items-center mt-4">

                <p class="text-muted small mb-0">

                    Showing
                    <?php echo e($orders->firstItem()); ?>

                    to
                    <?php echo e($orders->lastItem()); ?>

                    of
                    <?php echo e($orders->total()); ?>

                    orders

                </p>

                <div>
                    <?php echo e($orders->links()); ?>

                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>