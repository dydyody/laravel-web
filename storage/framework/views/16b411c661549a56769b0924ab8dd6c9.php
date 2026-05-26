<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PopMart | Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { 
            background-color: #f8fafc; 
            color: #334155; 
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Ruang utama untuk konten agar tidak tertutup sidebar */
        .main-content { 
            margin-left: 260px; 
            padding: 40px; 
            min-height: 100vh;
        }

        .header-accent {
            width: 45px; height: 8px;
            background-color: #c51939;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        /* Stat Card Styling */
        .stat-card {
            background: white; 
            padding: 25px; 
            border-radius: 20px;
            display: flex; 
            align-items: center; 
            gap: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: none;
            height: 100%;
        }

        .stat-icon {
            width: 54px; height: 54px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }

        .bg-pop-red { background: #fef2f2; color: #c51939; }

        /* Filter Box */
        .filter-section {
            background: #1e1e2d;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 35px;
            color: white;
        }

        .form-pop {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white !important;
            border-radius: 12px;
        }

        .form-pop:focus {
            background: rgba(255,255,255,0.15);
            border-color: #c51939;
            box-shadow: none;
        }

        /* Table Styling */
        .table-pop-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .table-pop thead {
            background: #f8fafc;
        }

        .table-pop thead th {
            padding: 20px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            border: none;
        }

        .table-pop tbody td {
            padding: 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .btn-print {
            background: #1e1e2d;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-print:hover {
            background: #c51939;
            color: white;
        }

        /* Sembunyikan sidebar & filter saat diprint */
        @media print {
            .sidebar, .filter-section, .btn-print { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; }
        }
    </style>
</head>
<body>

    <?php echo $__env->make('admin.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="header-accent"></div>
                <h2 class="fw-bold m-0"><?php echo e($title); ?></h2>
                <p class="text-muted m-0">Tracking your store's commercial performance.</p>
            </div>
            <button onclick="window.print()" class="btn-print">
                <i class="bi bi-printer me-2"></i> Print Report
            </button>
        </div>

        <div class="filter-section shadow-lg">
            <form action="<?php echo e(route('admin.sales')); ?>" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold opacity-75">Report Period</label>
                    <select name="period" class="form-select form-pop">
                        <option value="all" <?php echo e($period == 'all' ? 'selected' : ''); ?>>All Time</option>
                        <option value="daily" <?php echo e($period == 'daily' ? 'selected' : ''); ?>>Daily Report</option>
                        <option value="weekly" <?php echo e($period == 'weekly' ? 'selected' : ''); ?>>Weekly Report</option>
                        <option value="monthly" <?php echo e($period == 'monthly' ? 'selected' : ''); ?>>Monthly Report</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold opacity-75">Select Reference Date</label>
                    <input type="date" name="date" class="form-control form-pop" value="<?php echo e($date); ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-danger w-100 fw-bold rounded-3 py-2" style="background-color: #c51939; border: none;">
                        <i class="bi bi-filter-right me-2"></i> Apply Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-pop-red"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <p class="text-muted small m-0 fw-bold">TOTAL REVENUE</p>
                        <h3 class="fw-bold m-0">Rp<?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-pop-red" style="background: #eff6ff; color: #2563eb;"><i class="bi bi-bag-check"></i></div>
                    <div>
                        <p class="text-muted small m-0 fw-bold">TOTAL ORDERS</p>
                        <h3 class="fw-bold m-0"><?php echo e($totalOrders); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-pop-red" style="background: #f0fdf4; color: #16a34a;"><i class="bi bi-check-all"></i></div>
                    <div>
                        <p class="text-muted small m-0 fw-bold">SUCCESSFUL</p>
                        <h3 class="fw-bold m-0"><?php echo e($successfulOrder); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-pop-container">
            <div class="p-4 border-bottom">
                <h5 class="fw-bold m-0">Order Records</h5>
            </div>
            <table class="table table-pop m-0">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold text-muted">#<?php echo e($order->order_number); ?></td>
                        <td><?php echo e($order->created_at->format('d M Y, H:i')); ?></td>
                        <td class="fw-bold"><?php echo e($order->user->name); ?></td>
                        <td class="fw-bold text-danger">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></td>
                        <td>
                            <?php
                                $badgeColor = $order->status == 'complete' ? 'bg-success' : ($order->status == 'cancelled' ? 'bg-danger' : 'bg-warning text-dark');
                            ?>
                            <span class="badge <?php echo e($badgeColor); ?> rounded-pill px-3"><?php echo e(strtoupper($order->status)); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center p-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                            No orders found for this selection.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/admin/sales/index.blade.php ENDPATH**/ ?>