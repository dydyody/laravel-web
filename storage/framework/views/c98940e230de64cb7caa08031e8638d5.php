<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PopMart | Add New Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        body {
            background-color: #F0F2F5;
            color: #1A1A1A;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            overflow: hidden; /* Mencegah scroll pada body */
        }

        .main-content { margin-left: 260px; padding: 25px 40px; height: 100vh; }

        /* Card Dibuat Horizontal & Compact */
        .card-pop {
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            background: white;
            padding: 5px; 
        }

        label.font-weight-bold {
            font-weight: 800;
            color: #1A1A1A;
            margin-bottom: 5px;
            text-transform: uppercase;
            font-size: 0.65rem;
            letter-spacing: 1px;
        }

        .form-control {
            border-radius: 12px;
            padding: 10px 15px;
            border: 2px solid #F1F5F9;
            background-color: #F8FAFC;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Input Group lebih slim */
        .input-group-text {
            border-radius: 12px 0 0 12px;
            background-color: #c51939;
            border: 2px solid #c51939;
            color: #ffff;
            padding: 0 15px;
            font-size: 0.9rem;
        }

        .price-input { border-radius: 0 12px 12px 0 !important; }

        /* Button Style */
        .btn-pop-save {
            background-color: #c51939;
            padding: 10px 30px;
            border-radius: 15px;
            font-weight: 800;
            color: white;
            font-size: 0.85rem;
            border: none;
        }

        .btn-cancel {
            background-color: #E2E8F0;
            color: #64748B;
            padding: 10px 25px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 0.85rem;
            text-decoration: none;
        }

        .header-accent {
            width: 35px;
            height: 5px;
            background-color: #c51939;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        /* Upload Zone dibuat samping-sampingan */
        .upload-zone {
            border: 2px dashed #E2E8F0;
            background: #F8FAFC;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

    <?php echo $__env->make('admin.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-11"> 
                    
                    <div class="mb-3">
                        <div class="header-accent"></div>
                        <p class="text-muted small m-0">Inventory / Studio</p>
                        <h2 class="fw-bold m-0" style="letter-spacing: -1px; font-size: 1.75rem;">Register New Product</h2>
                    </div>

                    <div class="card card-pop">
                        <div class="card-body p-4">
                            <form action="<?php echo e(route('products.store')); ?>" method="POST" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>

                                <div class="row g-4">
                                    <div class="col-md-5">
                                        <div class="mb-3">
                                            <label class="font-weight-bold">Figure Photo</label>
                                            <div class="upload-zone">
                                                <i class="bi bi-cloud-arrow-up-fill text-muted" style="font-size: 2rem;"></i>
                                                <input type="file" class="form-control form-control-sm mt-2 <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="image">
                                                <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label class="font-weight-bold">Description</label>
                                            <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="description" rows="3" style="resize: none;" placeholder="Share the magic..."><?php echo e(old('description')); ?></textarea>
                                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>
                                    </div>

                                    <div class="col-md-7">
                                        <div class="mb-3">
                                            <label class="font-weight-bold">Product Name</label>
                                            <input type="text" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="title" value="<?php echo e(old('title')); ?>" placeholder="e.g. Skullpanda">
                                            <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-7 mb-3">
                                                <label class="font-weight-bold">Price</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" class="form-control price-input <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="price" value="<?php echo e(old('price')); ?>" placeholder="0">
                                                </div>
                                                <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger mt-1 d-block"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>

                                            <div class="col-md-5 mb-3">
                                                <label class="font-weight-bold">Stock</label>
                                                <input type="number" class="form-control <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="stock" value="<?php echo e(old('stock')); ?>" placeholder="0">
                                                <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end align-items-center gap-2 mt-4">
                                            <a href="<?php echo e(route('products.index')); ?>" class="btn-cancel">Discard</a>
                                            <button type="submit" class="btn btn-pop-save">
                                                <i class="bi bi-plus-lg me-1"></i> Register Product
                                            </button>
                                        </div>
                                    </div>
                                </div> </form>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\laragon\www\projeklaravel1melody\resources\views/products/create.blade.php ENDPATH**/ ?>