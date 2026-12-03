<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Influencer | Enox</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-gray-50 text-gray-800">

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mb-2 text-sm font-medium text-indigo-600">Influencer Management</p>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">
                    Add Influencer
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Add influencer information, comments and products.
                </p>
            </div>

            <a href="{{ route('admin.influencers.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-100">
                ← Back to Influencers
            </a>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                <h3 class="mb-2 font-semibold text-red-700">
                    Please fix the following errors:
                </h3>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.influencers.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">

            @csrf

            {{-- Influencer Information --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-5 py-5 sm:px-7">
                    <h2 class="text-lg font-bold text-gray-900">Influencer Information</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Basic details about the influencer.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 p-5 sm:grid-cols-2 sm:p-7">

                    {{-- Category --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Category <span class="text-red-500">*</span>
                        </label>

                        <select name="category_name"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <option value="">Select Category</option>
                            <option value="women" {{ old('category_name') == 'women' ? 'selected' : '' }}>Women
                            </option>
                            <option value="men" {{ old('category_name') == 'men' ? 'selected' : '' }}>Men</option>
                            <option value="kids" {{ old('category_name') == 'kids' ? 'selected' : '' }}>Kids</option>
                        </select>

                        @error('category_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Name --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Influencer Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Enter influencer name"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Instagram Name --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Instagram Username
                        </label>

                        <input type="text" name="instagram_name" value="{{ old('instagram_name') }}"
                            placeholder="@username"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('instagram_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Instagram URL --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Instagram URL
                        </label>

                        <input type="url" name="instagram_url_link" value="{{ old('instagram_url_link') }}"
                            placeholder="https://www.instagram.com/..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('instagram_url_link')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Video URL --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Video URL
                        </label>

                        <textarea name="video_url" rows="3" placeholder="Paste video URL"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('video_url') }}</textarea>

                        @error('video_url')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Date --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Date
                        </label>

                        <input type="date" name="date" value="{{ old('date') }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Influencer Image --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-gray-700">
                            Influencer Image
                        </label>

                        <input type="file" name="image" accept="image/*"
                            class="block w-full cursor-pointer rounded-lg border border-gray-300 text-sm file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-200">

                        <p class="mt-2 text-xs text-gray-500">
                            Supported formats: JPG, JPEG, PNG, WEBP.
                        </p>

                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- Comments --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div
                    class="flex flex-col gap-3 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Influencer Comments</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Add one or multiple comments.
                        </p>
                    </div>

                    <button type="button" onclick="addComment()"
                        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        + Add Comment
                    </button>
                </div>

                <div id="commentsContainer" class="space-y-3 p-5 sm:p-7">

                    @foreach (old('comments', ['']) as $comment)
                        <div class="comment-item flex items-start gap-3">

                            <textarea name="comments[]" rows="2" placeholder="Write a comment..."
                                class="min-w-0 flex-1 rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ $comment }}</textarea>

                            <button type="button" onclick="removeItem(this)"
                                class="rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                                Remove
                            </button>

                        </div>
                    @endforeach

                </div>
            </section>

            {{-- Products --}}
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div
                    class="flex flex-col gap-3 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Influencer Products</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Add products associated with this influencer.
                        </p>
                    </div>

                    <button type="button" onclick="addProduct()"
                        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        + Add Product
                    </button>
                </div>

                <div id="productsContainer" class="space-y-5 p-5 sm:p-7">

                    @php
                        $oldProductNames = old('product_names', ['']);
                        $oldProductUrls = old('product_urls', []);
                        $oldProductSkus = old('product_skus', []);
                    @endphp

                    @foreach ($oldProductNames as $index => $productName)
                        <div class="product-item rounded-xl border border-gray-200 bg-gray-50 p-4 sm:p-5">

                            <div class="mb-4 flex items-center justify-between">
                                <h3 class="product-number font-semibold text-gray-800">
                                    Product {{ $index + 1 }}
                                </h3>

                                <button type="button" onclick="removeItem(this); updateProductNumbers();"
                                    class="text-sm font-semibold text-red-600 hover:text-red-700">
                                    Remove
                                </button>
                            </div>

                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                {{-- Product Image --}}
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product Image
                                    </label>

                                    <input type="file" name="product_images[]" accept="image/*"
                                        class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2.5 file:text-sm file:font-semibold file:text-gray-700">

                                    @error("product_images.$index")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Product Name --}}
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product Name
                                    </label>

                                    <input type="text" name="product_names[]" value="{{ $productName }}"
                                        placeholder="Enter product name"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                                    @error("product_names.$index")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Product URL --}}
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product URL
                                    </label>

                                    <input type="url" name="product_urls[]"
                                        value="{{ $oldProductUrls[$index] ?? '' }}"
                                        placeholder="https://example.com/product"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                                    @error("product_urls.$index")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- SKU --}}
                                <div>
                                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                                        Product SKU
                                    </label>

                                    <input type="text" name="product_skus[]"
                                        value="{{ $oldProductSkus[$index] ?? '' }}" placeholder="Enter product SKU"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                                    @error("product_skus.$index")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>
            </section>

            {{-- Form Actions --}}
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.influencers.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                    Cancel
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    Save Influencer
                </button>

            </div>

        </form>
    </div>

    <script>
        // Add Comment
        function addComment() {
            const container = document.getElementById('commentsContainer');

            const html = `
                <div class="comment-item flex items-start gap-3">
                    <textarea name="comments[]"
                        rows="2"
                        placeholder="Write a comment..."
                        class="min-w-0 flex-1 rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"></textarea>

                    <button type="button"
                        onclick="removeItem(this)"
                        class="rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                        Remove
                    </button>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
        }

        // Add Product
        function addProduct() {
            const container = document.getElementById('productsContainer');

            const html = `
                <div class="product-item rounded-xl border border-gray-200 bg-gray-50 p-4 sm:p-5">

                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="product-number font-semibold text-gray-800"></h3>

                        <button type="button"
                            onclick="removeItem(this); updateProductNumbers();"
                            class="text-sm font-semibold text-red-600 hover:text-red-700">
                            Remove
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">Product Image</label>
                            <input type="file"
                                name="product_images[]"
                                accept="image/*"
                                class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm file:mr-3 file:border-0 file:bg-gray-100 file:px-3 file:py-2.5 file:font-semibold">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">Product Name</label>
                            <input type="text"
                                name="product_names[]"
                                placeholder="Enter product name"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">Product URL</label>
                            <input type="url"
                                name="product_urls[]"
                                placeholder="https://example.com/product"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">Product SKU</label>
                            <input type="text"
                                name="product_skus[]"
                                placeholder="Enter product SKU"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
            updateProductNumbers();
        }

        // Remove Comment or Product
        function removeItem(button) {
            button.closest('.comment-item, .product-item').remove();
        }

        // Update Product Numbers
        function updateProductNumbers() {
            document.querySelectorAll('.product-item').forEach((item, index) => {
                item.querySelector('.product-number').textContent = `Product ${index + 1}`;
            });
        }

        updateProductNumbers();
    </script>

</body>

</html>
