<style>
    :root {
        --sidebar-bg: #1e1e2d;
        --sidebar-hover: #2b2b40;
        --primary-color: #c51939;
        --text-muted: #a2a3b7;
        --text-light: #ffffff;
    }

    .sidebar {
        width: 260px;
        height: 100vh;
        background-color: var(--sidebar-bg);
        color: var(--text-light);
        position: fixed;
        left: 0;
        top: 0;
        padding: 20px 15px;
        z-index: 100;
    }

    .sidebar-header {
        padding: 10px 15px 30px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 20px;
    }

    .sidebar-header h4 {
        font-size: 1.2rem; margin: 0; font-weight: 700; color: white;
    }
    .sidebar-header p {
        font-size: 0.8rem; color: var(--text-muted); margin: 0;
    }
    .sidebar-logo {
        width: 160px;
        height: auto;
        object-fit: contain;
        margin: 5px 10px;
        margin-left: 0px;
        display: block;
    }

    .nav-menu { list-style: none; padding: 0; }
    .nav-item { margin-bottom: 5px; }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        color: var(--text-muted);
        text-decoration: none;
        border-radius: 8px;
        transition: 0.3s;
        font-family: 'Plus Jakarta Sans', sans-serif; 
        font-size: 0.9rem;     
        white-space: nowrap;    
        font-weight: 600;       
    }

    .nav-link i { 
        font-size: 1.2rem; 
        margin-right: 12px;
        flex-shrink: 0;
    }

    .nav-link:hover {
        background: var(--sidebar-hover);
        color: white;
    }

    .nav-link.active {
        background: var(--primary-color);
        color: white;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="<?php echo e(asset('images/logotoko.png')); ?>" alt="logo popmart" class="sidebar-logo">
        <h4>Admin Panel</h4>
        <p>Management System</p>
    </div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('products.index')); ?>" class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>">
                <i class="bi bi-box-seam"></i> Product Management
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('admin.orders.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">
                <i class="bi bi-cart-check"></i> Manage Order
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('admin.sales')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.sales') ? 'active' : ''); ?>">
                <i class="bi bi-graph-up-arrow"></i> Sales Report
            </a>
        </li>
    </ul>
</div>
<?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/admin/sidebar.blade.php ENDPATH**/ ?>