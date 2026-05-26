<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Order Confirmation</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
       body{
            background-color: #f8fafc;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .confirmation-card{
            background: white;
            width: 380px;
            border-radius: 28px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .success-icon{
            width: 75px;
            height: 75px;
            background: #de2339;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            font-size: 2rem;
        }

        .success-title{
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .success-text{
            color: #6b7280;
            font-size: 0.95rem;
            margin-bottom: 22px;
        }

        .order-details{
            background: #f9fafb;
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .detail-row{
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
            font-size: 0.9rem;
        }

        .detail-row:last-child{
            border-bottom: none;
        }

        .detail-label{
            color: #6b7280;
        }

        .detail-value{
            font-weight: 700;
        }

        .btn-danger-custom{
            background: #de2339;
            border: none;
            border-radius: 14px;
            padding: 12px;
            font-weight: 600;
        }

        .btn-outline-custom{
            border: 2px solid #de2339;
            color: #de2339;
            border-radius: 14px;
            padding: 12px;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="confirmation-card">

        <!-- Icon -->
        <div class="success-icon">
            <i class="bi bi-check-lg"></i>
        </div>

        <!-- Title -->
        <div class="text-center">
            <h2 class="success-title">Payment Successful!</h2>

            <p class="success-text">
                Thank you for your purchase. Your order has been placed successfully.
            </p>
        </div>

        <!-- Order Details -->
        <div class="order-details mb-4">

            <div class="detail-row d-flex justify-content-between">
                <span class="detail-label">Order Number</span>
                <span class="detail-value"><?php echo e($order->order_number); ?></span>
            </div>

            <div class="detail-row d-flex justify-content-between">
                <span class="detail-label">Date</span>
                <span class="detail-value">
                    <?php echo e($order->created_at->format('d M Y, H:i')); ?>

                </span>
            </div>

            <div class="detail-row d-flex justify-content-between">
                <span class="detail-label">Payment Method</span>
                <span class="detail-value">
                    <?php echo e(strtoupper(str_replace('_',' ', $order->payment_method))); ?>

                </span>
            </div>

            <div class="detail-row d-flex justify-content-between">
                <span class="detail-label">Total Amount</span>
                <span class="detail-value">
                    Rp<?php echo e(number_format($order->total_amount,0,',','.')); ?>

                </span>
            </div>

        </div>

        <!-- Buttons -->
        <div class="d-grid gap-3">

            <a href="<?php echo e(route('customer.products')); ?>"
               class="btn btn-danger-custom btn-outline-custom text-white">

                <i class="bi bi-bag-fill me-2"></i>
                Continue Shopping
            </a>

            <a href="<?php echo e(route('customer.orders')); ?>"
               class="btn btn-outline-custom">

                <i class="bi bi-clock-history me-2"></i>
                View Order History
            </a>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/customer/order-confirmation.blade.php ENDPATH**/ ?>