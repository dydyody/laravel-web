<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    <title>{{ $product->title }} | PopMart Style</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        body {
            background-color: #F7F9FC;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1A1A1A;
        }

        .product-container {
            margin-top: 60px;
            margin-bottom: 60px;
        }

        /* Card Styling */
        .card-pop {
            border: none;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.04);
            background: #fff;
        }

        /* Image Section */
        .image-box {
            background-color: #FFD54F; /* Kuning khas Popmart */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            height: 100%;
            min-height: 400px;
            position: relative;
        }

        .image-box img {
            filter: drop-shadow(0 15px 30px rgba(0,0,0,0.15));
            transition: transform 0.3s ease;
        }

        .image-box:hover img {
            transform: scale(1.05) rotate(2deg);
        }

        /* Badge Stock */
        .badge-stock {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #fff;
            color: #000;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 0.75rem;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        /* Content Section */
        .product-info {
            padding: 50px;
        }

        .category-label {
            color: #FF5C8D;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            display: block;
        }

        .product-title {
            font-weight: 800;
            font-size: 2.5rem;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .product-price {
            font-size: 2rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 30px;
        }

        .description-box {
            background: #F9FAFB;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            color: #666;
            line-height: 1.6;
        }

        /* Buttons */
        .btn-pop {
            padding: 15px 35px;
            border-radius: 18px;
            font-weight: 700;
            transition: all 0.3s;
            border: none;
        }

        .btn-edit {
            background-color: #1A1A1A;
            color: #fff;
        }

        .btn-edit:hover {
            background-color: #333;
            transform: translateY(-3px);
            color: #fff;
        }

        .btn-back {
            background-color: #eee;
            color: #666;
        }

        .btn-back:hover {
            background-color: #e0e0e0;
        }
    </style>
</head>
<body>

    <div class="container product-container">
        <div class="card card-pop">
            <div class="row g-0">
                <div class="col-md-5">
                    <div class="image-box">
                        <span class="badge-stock">
                            <i class="bi bi-box2-heart-fill me-1"></i> Stock: {{ $product->stock }}
                        </span>

                        @if($product->image)
                            <img src="{{ asset('storage/products/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->title }}">
                        @else
                            <div class="text-center">
                                <i class="bi bi-emoji-expressionless" style="font-size: 4rem; color: rgba(0,0,0,0.1);"></i>
                                <p class="text-muted mt-2">No Image</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="product-info">
                        <span class="category-label">Limited Edition</span>
                        <h1 class="product-title">{{ $product->title }}</h1>

                        <div class="product-price">
                            {{ "Rp " . number_format($product->price, 0, ',', '.') }}
                        </div>

                        <h5 class="fw-bold mb-3">About this product</h5>
                        <div class="description-box">
                            {!! $product->description !!}
                        </div>

                        <div class="d-flex gap-3">
                            <a href="{{ route('products.index') }}" class="btn btn-pop btn-back">
                                <i class="bi bi-arrow-left me-2"></i>Back
                            </a>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-pop btn-edit grow text-center">
                                <i class="bi bi-pencil-square me-2"></i>Edit Product
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
