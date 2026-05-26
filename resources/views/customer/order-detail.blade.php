<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order Details | Pop Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
            margin: 0;
        }

        .sidebar {
            width: 260px; 
            height: 100vh; 
            background: white;
            position: fixed; 
            border-right: 1px solid #eee; 
            padding: 30px 20px;
        }
        .main-content { 
            margin-left: 260px; 
            padding: 40px; 
        }

        .nav_link {
            display: flex; 
            align-items: center; 
            padding: 12px 15px;
            color: #666; 
            text-decoration: none; 
            border-radius: 12px;
            font-weight: 600; 
            margin-bottom: 8px; 
            transition: 0.3s;
        }
        .nav_link:hover, .nav_link.active { 
            background: var(--pop-red); 
            color: white; 
        }
        .nav_link i { 
            margin-right: 12px; 
            font-size: 1.2rem; 
        }
        .top-bar {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            margin-bottom: 30px;
        }
        .user-avatar {
            width: 40px; 
            height: 40px; 
            background: var(--pop-red);
            color: white; 
            border-radius: 50%; 
            display: flex;
            align-items: center; 
            justify-content: center; 
            font-weight: bold;
        }
        .content-card {
            background: white; 
            border-radius: 20px; 
            padding: 25px;
            border: 1px solid #f0f0f0; 
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .section-header {
            font-weight: 800; 
            font-size: 1.1rem; 
            margin-bottom: 20px;
            color: var(--pop-black); 
            text-transform: uppercase; 
            letter-spacing: 1px;
        }

        .info-grid {
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;
        }
        .info-label { 
            font-size: 0.75rem; 
            color: #888; 
            font-weight: 700; 
            text-transform: uppercase; 
        }
        .info-value { 
            font-weight: 700; 
            color: var(--pop-black); 
            margin-top: 5px; 
        }

        .badge-status {
            padding: 6px 16px; 
            border-radius: 10px; 
            font-size: 0.8rem; 
            font-weight: 800;
        }
        .status-pending { 
            background: #fff8e1; 
            color: #ffa000; 
        }
        .status-processing { 
            background: #e3f2fd; 
            color: #1976d2; 
        }
        .status-completed { 
            background: #e8f5e9; 
            color: #2e7d32; 
        }
        .order-item-table {
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 0 10px;
        }
        .order-item-table th { 
            padding: 15px; 
            color: #888; 
            font-size: 0.8rem; 
            text-transform: uppercase; 
        }
        .order-item-table td { 
            background: white; 
            padding: 15px; 
            border-top: 1px solid #f0f0f0; 
            border-bottom: 1px solid #f0f0f0; 
        }
        .order-item-table td:first-child { 
            border-left: 1px solid #f0f0f0; 
            border-radius: 15px 0 0 15px; }
        .order-item-table td:last-child { border-right: 1px solid #f0f0f0; border-radius: 0 15px 15px 0; }

        .item-image { width: 60px; height: 60px; border-radius: 12px; object-fit: cover; margin-right: 15px; background: #f9f9f9; }
        
        .back-btn {
            text-decoration: none; color: #888; font-weight: 700;
            display: inline-flex; align-items: center; margin-bottom: 20px; transition: 0.3s;
        }
        .back-btn:hover { color: var(--pop-red); }

        .total-section {
            background: var(--pop-black) !important; color: white;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4 class="fw-bold mb-0">POP MART</h4>
        <p class="small text-muted mb-4">Collector Portal</p>

        <nav class="nav_menu">
            <a href="{{ route('customer.dashboard') }}" class="nav_link">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('customer.products') }}" class="nav_link">
                <i class="bi bi-bag-heart"></i> Browse Products
            </a>
            <a href="{{ route('customer.cart') }}" class="nav_link">
                <i class="bi bi-cart3"></i> My Cart
            </a>
            <a href="{{ route('customer.orders') }}" class="nav_link active">
                <i class="bi bi-receipt"></i> My Orders
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h3 class="fw-800 m-0">Order Details</h3>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <strong class="d-block">{{ Auth::user()->name }}</strong>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 text-danger fw-bold text-decoration-none small">Logout</button>
                    </form>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <a href="{{ route('customer.orders') }}" class="back-btn">
            <i class="bi bi-arrow-left me-2"></i> BACK TO ORDERS
        </a>

        <div class="content-card">
            <div class="section-header">Order Information</div>
            <div class="info-grid">
                <div>
                    <div class="info-label">Order Number</div>
                    <div class="info-value">#{{ $order->order_number }}</div>
                </div>
                <div>
                    <div class="info-label">Date Placed</div>
                    <div class="info-value">{{ $order->created_at->format('d M Y, H:i') }}</div>
                </div>
                <div>
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="badge-status status-{{ strtolower($order->status) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                <div>
                    <div class="info-label">Payment Method</div>
                    <div class="info-value text-uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="section-header">Shipping Details</div>
            <div class="info-grid">
                <div>
                    <div class="info-label">Recipient Name</div>
                    <div class="info-value">{{ $order->shipping_name }}</div>
                </div>
                <div>
                    <div class="info-label">Phone Number</div>
                    <div class="info-value">{{ $order->shipping_phone }}</div>
                </div>
                <div style="grid-column: span 2;">
                    <div class="info-label">Shipping Address</div>
                    <div class="info-value">{{ $order->shipping_address }}</div>
                </div>
            </div>
        </div>

        <table class="order-item-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->orderItems as $item)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('storage/product/' . $item->product->image) }}" class="item-image">
                            <span class="fw-bold">{{ $item->product->title }}</span>
                        </div>
                    </td>
                    <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="text-end fw-bold">Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="total-section text-white fw-800" style="border-radius: 15px 0 0 15px;">GRAND TOTAL</td>
                    <td class="total-section text-end text-white fw-800" style="border-radius: 0 15px 15px 0; font-size: 1.2rem;">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</body>
</html>