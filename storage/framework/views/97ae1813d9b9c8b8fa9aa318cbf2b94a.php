<style>
    /* Import Jakarta Sans */
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

    :root {
        --sidebar-bg: #a9a9a9;
        --sidebar-hover: #969696;
        --primary-pop: #de2339;
        --text-dark: #333333;
    }

    .sidebar {
        width: 260px;
        height: 100vh;
        background-color: var(--sidebar-bg);
        color: var(--text-dark);
        position: fixed;
        left: 0;
        top: 0;
        padding: 20px 15px;
        z-index: 100;
        box-shadow: 4px 0 10px rgba(0,0,0,0.05);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .sidebar-header {
        padding: 10px 15px 25px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .sidebar-logo {
        width: 140px;
        filter: drop-shadow(0px 2px 2px rgba(0,0,0,0.1));
        margin-bottom: 10px;
    }

    .sidebar-header h4 {
        font-size: 1.1rem; 
        font-weight: 800; 
        color: #222; 
        margin: 0;
        letter-spacing: -0.5px;
    }

    .sidebar-header p {
        font-size: 0.75rem; color: #555; margin: 0; font-weight: 500;
    }

    .nav-menu { list-style: none; padding: 0; }
    .nav-item { margin-bottom: 8px; }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 18px;
        color: #444;
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        font-weight: 600;
    }

    .nav-link:hover {
        background: var(--sidebar-hover);
        color: #000;
        transform: translateX(5px);
    }

    .nav-link.active {
        background: var(--primary-pop);
        color: white !important;
        box-shadow: 0 8px 15px rgba(222, 35, 57, 0.25);
    }

    .nav-link i { font-size: 1.2rem; margin-right: 12px; }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="<?php echo e(asset('images/logotoko.png')); ?>" alt="logo popmart" class="sidebar-logo">
        <h4>Customer Portal</h4>
        <p>Shopping Dashboard</p>
    </div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="<?php echo e(route('customer.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('customer.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('customer.products')); ?>" class="nav-link <?php echo e(request()->routeIs('customer.products') ? 'active' : ''); ?>">
                <i class="bi bi-bag-heart"></i> Browse Products
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('customer.cart')); ?>" class="nav-link <?php echo e(request()->routeIs('customer.cart') ? 'active' : ''); ?>">
                <i class="bi bi-cart3"></i> My Cart
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('customer.orders')); ?>" class="nav-link <?php echo e(request()->routeIs('customer.orders') ? 'active' : ''); ?>">
                <i class="bi bi-receipt"></i> My Orders
            </a>
        </li>
    </ul>
</div><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/customer/sidebar.blade.php ENDPATH**/ ?>