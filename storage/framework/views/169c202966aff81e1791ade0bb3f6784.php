<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Checkout | Pop Mart Collector</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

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
            padding-bottom: 50px;
        }

        .checkout-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back-link {
            text-decoration: none;
            color: #888;
            font-weight: 700;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            margin-bottom: 25px;
        }
        .back-link:hover { color: var(--pop-red); }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 40px;
        }

        /* --- Section Styling --- */
        .form-section {
            background: white;
            padding: 40px;
            border-radius: 30px;
            border: 1px solid #f0f0f0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            color: var(--pop-red);
            font-weight: 800;
            font-size: 1.25rem;
        }

        .form-group { margin-bottom: 20px; }
        .form-label { font-weight: 700; font-size: 0.9rem; margin-bottom: 8px; color: #555; }
        
        .form-control {
            border-radius: 15px;
            padding: 12px 20px;
            border: 2px solid #f0f0f0;
            transition: 0.3s;
            font-weight: 600;
        }
        .form-control:focus {
            border-color: var(--pop-red);
            box-shadow: none;
        }

        textarea.form-control { border-radius: 20px; }

        /* --- Payment Options --- */
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 15px;
        }

        .payment-option {
            cursor: pointer;
            text-align: center;
            padding: 20px 10px;
            border: 2px solid #f0f0f0;
            border-radius: 20px;
            transition: 0.3s;
            position: relative;
        }

        .payment-option input {
            position: absolute;
            opacity: 0;
        }

        .payment-option i { font-size: 1.5rem; margin-bottom: 8px; display: block; }
        .payment-option div { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }

        .payment-option.selected {
            border-color: var(--pop-red);
            background: #fff1f2;
            color: var(--pop-red);
        }

        /* --- Order Summary --- */
        .order-summary {
            background: var(--pop-black);
            color: white;
            padding: 40px;
            border-radius: 35px;
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .summary-title { font-weight: 800; font-size: 1.5rem; margin-bottom: 25px; }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.95rem;
            opacity: 0.8;
        }

        .total-row {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .total-price { font-size: 1.8rem; font-weight: 800; color: white; }

        .btn-confirm {
            width: 100%;
            background: var(--pop-red);
            color: white;
            border: none;
            padding: 20px;
            border-radius: 20px;
            font-weight: 800;
            text-transform: uppercase;
            margin-top: 30px;
            transition: 0.3s;
            letter-spacing: 1px;
        }
        .btn-confirm:hover {
            background: white;
            color: var(--pop-red);
            transform: translateY(-5px);
        }

        @media (max-width: 992px) {
            .checkout-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <a href="<?php echo e(route('customer.cart')); ?>" class="back-link">
        <i class="bi bi-arrow-left me-2"></i> BACK TO CART
    </a>

    <form action="<?php echo e(route('checkout.process')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="checkout-grid">
            <div class="form-section">
                <div class="section-header">
                    <i class="bi bi-truck"></i> SHIPPING INFORMATION
                </div>
                
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="shipping_name" class="form-control" required value="<?php echo e(Auth::user()->name); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="shipping_phone" class="form-control" required placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label class="form-label">Shipping Address</label>
                    <textarea name="shipping_address" class="form-control" rows="4" required placeholder="Street Name, Building Number, City, Zip Code"></textarea>
                </div>

                <div class="section-header" style="margin-top: 40px;">
                    <i class="bi bi-credit-card"></i> PAYMENT METHOD
                </div>

                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="bank_transfer" required>
                        <i class="bi bi-bank"></i>
                        <div>Bank Transfer</div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="COD" required>
                        <i class="bi bi-cash"></i>
                        <div>Cash On Delivery</div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="e_wallet" required>
                        <i class="bi bi-wallet2"></i>
                        <div>E-Wallet</div>
                    </label>
                </div>
            </div>

            <div class="order-summary">
                <div class="summary-title">Order Summary</div>
                
                <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="summary-item">
                        <span><?php echo e($item->product->title); ?> <small>x<?php echo e($item->quantity); ?></small></span>
                        <span class="fw-bold">Rp<?php echo e(number_format($item->product->price * $item->quantity, 0, ',', '.')); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <div class="total-row">
                    <span class="fw-bold opacity-75">TOTAL PAY</span>
                    <span class="total-price">Rp<?php echo e(number_format($total, 0, ',', '.')); ?></span>
                </div>

                <button type="submit" class="btn-confirm">
                    Place Order <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    const paymentOptions = document.querySelectorAll('.payment-option');
    
    paymentOptions.forEach(option => {
        option.addEventListener('click', () => {
            paymentOptions.forEach(opt => opt.classList.remove('selected'));
            option.classList.add('selected');
            option.querySelector('input').checked = true;
        });
    });
    const checkedInput = document.querySelector('input[name="payment_method"]:checked');
    if(checkedInput) {
        checkedInput.closest('.payment-option').classList.add('selected');
    }
</script>

</body>
</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/customer/checkout.blade.php ENDPATH**/ ?>