<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Collection | PopMart Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        body {
            background-color: #F0F2F5;
            color: #1A1A1A;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .main-content { padding: 50px 0; }

        .card-pop {
            border: none;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            background: white;
            padding: 20px;
        }

        .header-section {
            margin-bottom: 30px;
            border-left: 8px solid #FFD54F;
            padding-left: 20px;
        }

        .header-section h4 { font-weight: 800; margin: 0; }

        /* Form Styling */
        label {
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            color: #64748b;
        }

        .form-control {
            border-radius: 15px;
            padding: 12px 20px;
            border: 2px solid #F1F5F9;
            background-color: #F8FAFC;
            font-weight: 600;
            transition: all 0.3s;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #FFD54F;
            box-shadow: 0 0 0 4px rgba(255, 213, 79, 0.2);
            color: #000;
        }

        /* Khusus Preview Gambar */
        .current-img-box {
            background: #FFD54F;
            border-radius: 20px;
            padding: 15px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .current-img-box img {
            width: 120px;
            border-radius: 12px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }

        /* Buttons */
        .btn-pop {
            padding: 12px 30px;
            border-radius: 15px;
            font-weight: 800;
            transition: all 0.3s;
            border: none;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-update {
            background-color: #c51939; /* Pink Popmart */
            color: white;
            box-shadow: 0 10px 20px rgba(255, 92, 141, 0.2);
        }

        .btn-update:hover {
            background-color: #e04a79;
            transform: translateY(-3px);
            color: white;
        }

        .btn-reset {
            background-color: #E2E8F0;
            color: #64748B;
        }

        .btn-reset:hover {
            background-color: #cbd5e1;
        }

        .invalid-feedback { font-weight: 600; margin-left: 5px; }
    </style>
</head>
<body>

    <div class="container main-content">
        <div class="row justify-content-center">
            <div class="col-md-10">

                <div class="header-section d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Editor Mode</p>
                        <h4>Update Product Info</h4>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold">
                        <i class="bi bi-x-lg me-1"></i> Cancel
                    </a>
                </div>

                <div class="card card-pop">
                    <div class="card-body">
                        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-4 text-center mb-4">
                                    <label>Current Figure</label>
                                    <div class="d-block">
                                        <div class="current-img-box">
                                            <img src="{{ asset('/storage/products/'.$product->image) }}" alt="Current Image">
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <input type="file" class="form-control @error('image') is-invalid @enderror" name="image">
                                        <small class="text-muted d-block mt-2">Leave empty to keep current figure</small>
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="mb-4">
                                        <label>Product Title</label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $product->title) }}" placeholder="e.g. Molly Space Adventure">
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label>Market Price (IDR)</label>
                                            <div class="input-group">
                                                <span class="input-group-text border-0" style="border-radius: 15px 0 0 15px; background: #FFD54F; font-weight: 800;">Rp</span>
                                                <input type="number" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $product->price) }}" style="border-radius: 0 15px 15px 0;">
                                            </div>
                                            @error('price')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label>Stock Available</label>
                                            <input type="number" class="form-control @error('stock') is-invalid @enderror" name="stock" value="{{ old('stock', $product->stock) }}">
                                            @error('stock')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label>Description</label>
                                        <textarea id="description" class="form-control @error('description') is-invalid @enderror" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-flex gap-2 justify-content-end mt-4">
                                        <button type="reset" class="btn btn-pop btn-reset">Reset Changes</button>
                                        <button type="submit" class="btn btn-pop btn-update">Update Collection</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>

</body>
</html>
