<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Influencers | Enox</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-gray-100 p-4 sm:p-6 lg:p-8">

    <div class="mx-auto max-w-7xl">

        <!-- Header -->
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Manage Influencers
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Manage influencer information, comments and products.
                </p>
            </div>

            <a href="{{ route('admin.influencers.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-gray-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700">
                + Add Influencer
            </a>

        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Influencer Cards -->
        <div class="space-y-6">

            @forelse ($influencers as $influencer)

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                    <!-- Influencer Information -->
                    <div class="flex flex-col gap-5 p-5 sm:flex-row">

                        <!-- Image -->
                        <div class="shrink-0">
                            @if ($influencer->image)
                                <img src="{{ asset($influencer->image) }}" alt="{{ $influencer->name }}"
                                    class="h-28 w-28 rounded-xl object-cover">
                            @else
                                <div
                                    class="flex h-28 w-28 items-center justify-center rounded-xl bg-gray-100 text-sm text-gray-400">
                                    No Image
                                </div>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="min-w-0 flex-1">

                            <div class="mb-3 flex flex-wrap items-center gap-2">

                                <h2 class="text-xl font-bold text-gray-900">
                                    {{ $influencer->name }}
                                </h2>

                                <span
                                    class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold capitalize text-blue-700">
                                    {{ $influencer->category_name }}
                                </span>

                            </div>

                            <!-- Instagram -->
                            <div class="mb-2">
                                <span class="text-sm font-semibold text-gray-600">
                                    Instagram:
                                </span>

                                <span class="text-sm text-gray-800">
                                    {{ $influencer->instagram_name ?: 'Not provided' }}
                                </span>

                                @if ($influencer->instagram_url_link)
                                    <a href="{{ $influencer->instagram_url_link }}" target="_blank"
                                        rel="noopener noreferrer"
                                        class="ml-2 text-sm font-medium text-blue-600 hover:underline">
                                        Visit Profile
                                    </a>
                                @endif
                            </div>

                            <!-- Video URL -->
                            <div class="mb-3">
                                <p class="mb-1 text-sm font-semibold text-gray-600">
                                    Video URL
                                </p>

                                @if ($influencer->video_url)
                                    <a href="{{ $influencer->video_url }}" target="_blank" rel="noopener noreferrer"
                                        class="block max-w-2xl break-all text-sm text-blue-600 hover:underline">
                                        {{ $influencer->video_url }}
                                    </a>
                                @else
                                    <span class="text-sm text-gray-400">
                                        No video URL
                                    </span>
                                @endif
                            </div>

                            <!-- Date -->
                            <p class="text-sm text-gray-500">
                                Date:
                                {{ $influencer->date ? \Carbon\Carbon::parse($influencer->date)->format('d M Y') : 'Not provided' }}
                            </p>

                            <!-- Counts -->
                            <div class="mt-4 flex flex-wrap gap-3">

                                <span class="rounded-md bg-gray-100 px-3 py-2 text-xs font-medium text-gray-700">
                                    {{ $influencer->comments->count() }} Comments
                                </span>

                                <span class="rounded-md bg-gray-100 px-3 py-2 text-xs font-medium text-gray-700">
                                    {{ $influencer->products->count() }} Products
                                </span>

                            </div>

                        </div>

                        <!-- Actions -->
                        <div class="flex shrink-0 items-start gap-2">

                            <!-- Edit Button -->
                            <a href="{{ route('admin.influencers.edit', $influencer->id) }}"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                Edit
                            </a>

                            <!-- Delete Button -->
                            <form action="{{ route('admin.influencers.destroy', $influencer->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this influencer?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </div>

                    <!-- Comments Section -->
                    <div class="border-t border-gray-200 bg-gray-50 p-5">

                        <h3 class="mb-3 text-base font-bold text-gray-900">
                            Comments
                        </h3>

                        @forelse ($influencer->comments as $comment)
                            <div class="mb-2 rounded-lg border border-gray-200 bg-white p-3 last:mb-0">
                                <p class="text-sm leading-6 text-gray-700">
                                    {{ $comment->comment }}
                                </p>
                            </div>

                        @empty

                            <p class="text-sm text-gray-400">
                                No comments available.
                            </p>
                        @endforelse

                    </div>

                    <!-- Products Section -->
                    <div class="border-t border-gray-200 p-5">

                        <h3 class="mb-4 text-base font-bold text-gray-900">
                            Products
                        </h3>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                            @forelse ($influencer->products as $product)
                                <div class="flex gap-3 rounded-lg border border-gray-200 p-3">

                                    <!-- Product Image -->
                                    <div class="shrink-0">

                                        @if ($product->product_image)
                                            <img src="{{ asset($product->product_image) }}"
                                                alt="{{ $product->product_name }}"
                                                class="h-20 w-20 rounded-lg object-cover">
                                        @else
                                            <div
                                                class="flex h-20 w-20 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-400">
                                                No Image
                                            </div>
                                        @endif

                                    </div>

                                    <!-- Product Details -->
                                    <div class="min-w-0 flex-1">

                                        <h4 class="line-clamp-2 text-sm font-semibold text-gray-900">
                                            {{ $product->product_name }}
                                        </h4>

                                        <p class="mt-1 text-xs text-gray-500">
                                            SKU: {{ $product->sku ?: 'N/A' }}
                                        </p>

                                        <a href="{{ $product->product_url }}" target="_blank" rel="noopener noreferrer"
                                            class="mt-2 inline-block break-all text-xs font-medium text-blue-600 hover:underline">
                                            View Product
                                        </a>

                                    </div>

                                </div>

                            @empty

                                <p class="text-sm text-gray-400">
                                    No products available.
                                </p>
                            @endforelse

                        </div>

                    </div>

                </div>

            @empty

                <div class="rounded-xl border border-gray-200 bg-white p-12 text-center">
                    <h3 class="text-lg font-semibold text-gray-700">
                        No influencers found.
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Add your first influencer to get started.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

</body>

</html>
