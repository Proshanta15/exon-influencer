<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Influencer | Enox</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-gray-100 p-4 sm:p-6 lg:p-8">

    <div class="mx-auto max-w-4xl">

        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Influencer</h1>
                <p class="mt-1 text-sm text-gray-500">Update influencer information.</p>
            </div>

            <a href="{{ route('admin.influencers.index') }}"
                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back
            </a>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.influencers.update', $influencer->id) }}" method="POST"
            enctype="multipart/form-data"
            class="space-y-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">

            @csrf
            @method('PUT')

            <!-- Influencer Information -->
            <div>
                <h2 class="mb-5 border-b border-gray-200 pb-3 text-lg font-bold text-gray-900">
                    Influencer Information
                </h2>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <!-- Category -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Category
                        </label>

                        <select name="category_name"
                            class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm outline-none focus:border-blue-500">
                            <option value="women"
                                {{ old('category_name', $influencer->category_name) == 'women' ? 'selected' : '' }}>
                                Women</option>
                            <option value="men"
                                {{ old('category_name', $influencer->category_name) == 'men' ? 'selected' : '' }}>Men
                            </option>
                            <option value="kids"
                                {{ old('category_name', $influencer->category_name) == 'kids' ? 'selected' : '' }}>Kids
                            </option>
                        </select>
                    </div>

                    <!-- Name -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Influencer Name
                        </label>

                        <input type="text" name="name" value="{{ old('name', $influencer->name) }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm outline-none focus:border-blue-500">
                    </div>

                    <!-- Instagram Name -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Instagram Name
                        </label>

                        <input type="text" name="instagram_name"
                            value="{{ old('instagram_name', $influencer->instagram_name) }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm outline-none focus:border-blue-500">
                    </div>

                    <!-- Instagram URL -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Instagram URL
                        </label>

                        <input type="url" name="instagram_url_link"
                            value="{{ old('instagram_url_link', $influencer->instagram_url_link) }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm outline-none focus:border-blue-500">
                    </div>

                    <!-- Video URL -->
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Video URL
                        </label>

                        <textarea name="video_url" rows="3"
                            class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm outline-none focus:border-blue-500">{{ old('video_url', $influencer->video_url) }}</textarea>
                    </div>

                    <!-- Date -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Date
                        </label>

                        <input type="date" name="date" value="{{ old('date', $influencer->date) }}"
                            class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm outline-none focus:border-blue-500">
                    </div>

                    <!-- Image -->
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Influencer Image
                        </label>

                        @if ($influencer->image)
                            <img src="{{ asset($influencer->image) }}" alt="{{ $influencer->name }}"
                                class="mb-3 h-20 w-20 rounded-lg object-cover">
                        @endif

                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-600">
                        <p class="mt-1 text-xs text-gray-400">
                            Leave empty to keep the current image.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Comments -->
            <div>
                <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-3">
                    <h2 class="text-lg font-bold text-gray-900">Comments</h2>

                    <button type="button" onclick="addComment()"
                        class="rounded-lg bg-gray-900 px-3 py-2 text-xs font-semibold text-white hover:bg-gray-700">
                        + Add Comment
                    </button>
                </div>

                <div id="comments-wrapper" class="space-y-3">

                    @forelse ($influencer->comments as $comment)
                        <div class="comment-item rounded-lg border border-gray-200 p-4">

                            <textarea name="comments[]" rows="3"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:border-blue-500">{{ $comment->comment }}</textarea>

                            <input type="hidden" name="comment_ids[]" value="{{ $comment->id }}">

                            <button type="button" onclick="removeItem(this)"
                                class="mt-2 text-xs font-semibold text-red-600 hover:text-red-800">
                                Remove
                            </button>

                        </div>
                    @empty
                        <div class="comment-item rounded-lg border border-gray-200 p-4">
                            <textarea name="comments[]" rows="3" placeholder="Enter comment"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:border-blue-500"></textarea>

                            <input type="hidden" name="comment_ids[]" value="">

                            <button type="button" onclick="removeItem(this)"
                                class="mt-2 text-xs font-semibold text-red-600 hover:text-red-800">
                                Remove
                            </button>
                        </div>
                    @endforelse

                </div>
            </div>

            <!-- Products -->
            <div>
                <div class="mb-4 flex items-center justify-between border-b border-gray-200 pb-3">
                    <h2 class="text-lg font-bold text-gray-900">Products</h2>

                    <button type="button" onclick="addProduct()"
                        class="rounded-lg bg-gray-900 px-3 py-2 text-xs font-semibold text-white hover:bg-gray-700">
                        + Add Product
                    </button>
                </div>

                <div id="products-wrapper" class="space-y-4">

                    @forelse ($influencer->products as $product)
                        <div class="product-item rounded-lg border border-gray-200 p-4">

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product Image
                                    </label>

                                    @if ($product->product_image)
                                        <img src="{{ asset($product->product_image) }}"
                                            alt="{{ $product->product_name }}"
                                            class="mb-2 h-20 w-20 rounded-lg object-cover">
                                    @endif

                                    <input type="file" name="product_images[]" accept="image/*"
                                        class="w-full text-sm text-gray-600">
                                    <p class="mt-1 text-xs text-gray-400">
                                        Leave empty to keep current image.
                                    </p>
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product Name
                                    </label>

                                    <input type="text" name="product_names[]"
                                        value="{{ $product->product_name }}"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm">
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product URL
                                    </label>

                                    <input type="url" name="product_urls[]" value="{{ $product->product_url }}"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm">
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        SKU
                                    </label>

                                    <input type="text" name="product_skus[]" value="{{ $product->sku }}"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm">
                                </div>

                            </div>

                            <input type="hidden" name="product_ids[]" value="{{ $product->id }}">

                            <button type="button" onclick="removeItem(this)"
                                class="mt-3 text-xs font-semibold text-red-600 hover:text-red-800">
                                Remove
                            </button>

                        </div>
                    @empty
                        <div class="product-item rounded-lg border border-gray-200 p-4">

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product Image
                                    </label>

                                    <input type="file" name="product_images[]" accept="image/*"
                                        class="w-full text-sm text-gray-600">
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product Name
                                    </label>

                                    <input type="text" name="product_names[]" placeholder="Product name"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm">
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product URL
                                    </label>

                                    <input type="url" name="product_urls[]" placeholder="Product URL"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm">
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        SKU
                                    </label>

                                    <input type="text" name="product_skus[]" placeholder="SKU"
                                        class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm">
                                </div>

                            </div>

                            <input type="hidden" name="product_ids[]" value="">

                            <button type="button" onclick="removeItem(this)"
                                class="mt-3 text-xs font-semibold text-red-600 hover:text-red-800">
                                Remove
                            </button>

                        </div>
                    @endforelse

                </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end border-t border-gray-200 pt-5">
                <button type="submit"
                    class="rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                    Update Influencer
                </button>
            </div>

        </form>

    </div>

    <!-- Dynamic Fields -->
    <script>
        function addComment() {
            const wrapper = document.getElementById('comments-wrapper');

            const html = `
                <div class="comment-item rounded-lg border border-gray-200 p-4">
                    <textarea name="comments[]" rows="3" placeholder="Enter comment"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"></textarea>

                    <input type="hidden" name="comment_ids[]" value="">

                    <button type="button" onclick="removeItem(this)"
                        class="mt-2 text-xs font-semibold text-red-600">
                        Remove
                    </button>
                </div>
            `;

            wrapper.insertAdjacentHTML('beforeend', html);
        }

        function addProduct() {
            const wrapper = document.getElementById('products-wrapper');

            const html = `
                <div class="product-item rounded-lg border border-gray-200 p-4">

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">Product Image</label>
                            <input type="file" name="product_images[]" accept="image/*"
                                class="w-full text-sm text-gray-600">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">Product Name</label>
                            <input type="text" name="product_names[]" placeholder="Product name"
                                class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">Product URL</label>
                            <input type="url" name="product_urls[]" placeholder="Product URL"
                                class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">SKU</label>
                            <input type="text" name="product_skus[]" placeholder="SKU"
                                class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm">
                        </div>

                    </div>

                    <input type="hidden" name="product_ids[]" value="">

                    <button type="button" onclick="removeItem(this)"
                        class="mt-3 text-xs font-semibold text-red-600">
                        Remove
                    </button>

                </div>
            `;

            wrapper.insertAdjacentHTML('beforeend', html);
        }

        function removeItem(button) {
            const item = button.closest('.comment-item, .product-item');

            if (item) {
                item.remove();
            }
        }
    </script>

</body>

</html>
