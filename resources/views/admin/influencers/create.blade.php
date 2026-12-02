<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Influencer | Enox</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            padding: 30px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .back-btn {
            color: #333;
            text-decoration: none;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .form-section {
            margin-top: 30px;
            padding: 24px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
        }

        .form-section h3 {
            margin: 0 0 20px;
            font-size: 20px;
            font-weight: 600;
            color: #222;
        }

        .comment-item,
        .product-item {
            position: relative;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #f9fafb;
        }

        .form-section label {
            display: block;
            margin: 12px 0 6px;
            font-weight: 500;
            color: #374151;
        }

        .form-section input,
        .form-section textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .form-section textarea {
            min-height: 80px;
            resize: vertical;
        }

        .add-item-btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            cursor: pointer;
            font-weight: 500;
        }

        .remove-item-btn {
            margin-top: 12px;
            padding: 8px 13px;
            border: none;
            border-radius: 5px;
            background: #fee2e2;
            color: #b91c1c;
            cursor: pointer;
        }

        .add-item-btn:hover {
            background: #1d4ed8;
        }

        .remove-item-btn:hover {
            background: #fecaca;
        }


        .submit-btn {
            background: #111;
            color: #fff;
            border: none;
            padding: 13px 25px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Add Influencer</h2>

            <a href="{{ route('admin.influencers.index') }}" class="back-btn">
                ← Back to List
            </a>
        </div>
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <h3 class="mb-2 font-semibold">Please fix the following errors:</h3>

                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.influencers.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Category</label>
                <select name="category_name" required>
                    <option value="">Select Category</option>
                    <option value="women" {{ old('category_name') == 'women' ? 'selected' : '' }}>Women</option>
                    <option value="men" {{ old('category_name') == 'men' ? 'selected' : '' }}>Men</option>
                    <option value="kids" {{ old('category_name') == 'kids' ? 'selected' : '' }}>Kids</option>
                </select>
            </div>

            <div class="form-group">
                <label>Influencer Image</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="form-group">
                <label>Influencer Name</label>
                <input type="text" value="{{ old('name') }}" name="name" required>
            </div>

            <div class="form-group">
                <label>Instagram Username</label>
                <input type="text" value="{{ old('instagram_name') }}" name="instagram_name" required>
            </div>

            <div class="form-group">
                <label>Instagram URL</label>
                <input type="url" value="{{ old('instagram_url_link') }}" name="instagram_url_link" required>
            </div>

            <div class="form-group">
                <label>Video URL</label>
                <input type="url" value="{{ old('video_url') }}" name="video_url">
            </div>

            <div class="form-group">
                <label>Date</label>
                <input type="date" value="{{ old('date') }}" name="date" required>
            </div>
            <!-- Comments Section -->
            <div class="form-section">
                <h3>Influencer Comments</h3>

                <div id="comments-wrapper">
                    <div class="comment-item">
                        <label>Comment</label>
                        <textarea name="comments[]" placeholder="Enter comment"></textarea>

                        <button type="button" class="remove-item-btn" onclick="removeItem(this)">
                            Remove
                        </button>
                    </div>
                </div>

                <button type="button" class="add-item-btn" onclick="addComment()">
                    + Add More Comment
                </button>
            </div>
            <!-- Products Section -->
            <div class="form-section">
                <h3>Influencer Products</h3>

                <div id="products-wrapper">
                    <div class="product-item">
                        <h4>Product 1</h4>

                        <label>Product Image</label>
                        <input type="file" name="product_images[]">

                        <label>Product Name</label>
                        <input type="text" name="product_names[]" placeholder="Enter product name">

                        <label>Product URL</label>
                        <input type="url" name="product_urls[]" placeholder="Enter product URL">

                        <label>SKU</label>
                        <input type="text" name="product_skus[]" placeholder="Enter SKU">

                        <button type="button" class="remove-item-btn" onclick="removeItem(this)">
                            Remove
                        </button>
                    </div>
                </div>

                <button type="button" class="add-item-btn" onclick="addProduct()">
                    + Add More Product
                </button>
            </div>

            <button type="submit" class="submit-btn">
                Save Influencer
            </button>

        </form>

    </div>
    <script>
        // Add More Comment
        function addComment() {
            const wrapper = document.getElementById('comments-wrapper');

            const commentHTML = `
        <div class="comment-item">
            <label>Comment</label>
            <textarea name="comments[]" placeholder="Enter comment"></textarea>

            <button type="button"
                class="remove-item-btn"
                onclick="removeItem(this)">
                Remove
            </button>
        </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', commentHTML);
        }

        // Add More Product
        function addProduct() {
            const wrapper = document.getElementById('products-wrapper');

            const productCount = wrapper.querySelectorAll('.product-item').length + 1;

            const productHTML = `
        <div class="product-item">
            <h4>Product ${productCount}</h4>

            <label>Product Image</label>
            <input type="file" name="product_images[]" accept="image/*">

            <label>Product Name</label>
            <input type="text" name="product_names[]" placeholder="Enter product name">

            <label>Product URL</label>
            <input type="url" name="product_urls[]" placeholder="Enter product URL">

            <label>SKU</label>
            <input type="text" name="product_skus[]" placeholder="Enter SKU">

            <button type="button"
                class="remove-item-btn"
                onclick="removeItem(this)">
                Remove
            </button>
        </div>
    `;

            wrapper.insertAdjacentHTML('beforeend', productHTML);
        }

        // Remove Comment or Product
        function removeItem(button) {
            const item = button.closest('.comment-item, .product-item');

            if (item) {
                item.remove();
            }
        }
    </script>
</body>

</html>
