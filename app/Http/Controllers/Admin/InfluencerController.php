<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Influencer;
use App\Models\InfluencerComment;
use App\Models\InfluencerProduct;
use Illuminate\Support\Facades\DB;

class InfluencerController extends Controller
{
    // Display all influencers
    public function index()
    {
        $influencers = Influencer::with([
            'comments',
            'products'
        ])->latest()->get();

        return view('admin.influencers.index', compact('influencers'));
    }

    // Show the add influencer form
    public function create()
    {
        return view('admin.influencers.create');
    }

    // Save influencer information


    public function store(Request $request)
    {
        // 1. Validate influencer information, comments and products
        $validated = $request->validate([
            // Influencer information
            'category_name' => 'required|in:women,men,kids',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'name' => 'required|string|max:255',
            'instagram_name' => 'nullable|string|max:255',
            'instagram_url_link' => 'nullable|url',
            'video_url' => 'nullable|url',
            'date' => 'nullable|date',

            // Comments
            'comments' => 'nullable|array',
            'comments.*' => 'nullable|string|max:5000',

            // Products
            'product_images' => 'nullable|array',
            'product_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'product_names' => 'nullable|array',
            'product_names.*' => 'nullable|string|max:255',

            'product_urls' => 'nullable|array',
            'product_urls.*' => 'nullable|url|max:255',

            'product_skus' => 'nullable|array',
            'product_skus.*' => 'nullable|string|max:255',
        ]);

        // Check that each entered product has both name and URL
        $productNames = $request->input('product_names', []);
        $productUrls = $request->input('product_urls', []);
        $productSkus = $request->input('product_skus', []);
        $productImages = $request->file('product_images', []);

        foreach ($productNames as $index => $name) {
            $name = trim($name ?? '');
            $url = trim($productUrls[$index] ?? '');
            $sku = trim($productSkus[$index] ?? '');
            $hasImage = isset($productImages[$index]);

            if ($name === '' && $url === '' && $sku === '' && !$hasImage) {
                continue;
            }

            if ($name === '' || $url === '') {
                return back()
                    ->withErrors([
                        "product_names.$index" => 'Product name and URL are required.'
                    ])
                    ->withInput();
            }
        }

        // 2. Save everything together
        DB::transaction(function () use ($request, $validated) {

            // Create influencer image directory if it doesn't exist
            $imageDirectory = public_path('assets/images/influencers');

            if (!file_exists($imageDirectory)) {
                mkdir($imageDirectory, 0755, true);
            }

            // Upload influencer image
            $imagePath = null;

            if ($request->hasFile('image')) {
                $image = $request->file('image');

                $imageName = uniqid() . '.' . $image->getClientOriginalExtension();

                $image->move($imageDirectory, $imageName);

                $imagePath = 'assets/images/influencers/' . $imageName;
            }

            // Create influencer
            $influencer = Influencer::create([
                'category_name' => $validated['category_name'],
                'image' => $imagePath,
                'name' => $validated['name'],
                'instagram_name' => $validated['instagram_name'] ?? null,
                'instagram_url_link' => $validated['instagram_url_link'] ?? null,
                'video_url' => $validated['video_url'] ?? null,
                'date' => $validated['date'] ?? null,
            ]);

            // Save comments
            foreach ($validated['comments'] ?? [] as $comment) {

                if (trim($comment ?? '') === '') {
                    continue;
                }

                $influencer->comments()->create([
                    'comment' => trim($comment),
                ]);
            }

            // Create product image directory
            $productImageDirectory = public_path('assets/images/influencers/products');

            if (!file_exists($productImageDirectory)) {
                mkdir($productImageDirectory, 0755, true);
            }

            // Save products
            $productNames = $request->input('product_names', []);
            $productUrls = $request->input('product_urls', []);
            $productSkus = $request->input('product_skus', []);
            $productImages = $request->file('product_images', []);

            foreach ($productNames as $index => $productName) {

                $productName = trim($productName ?? '');
                $productUrl = trim($productUrls[$index] ?? '');
                $productSku = trim($productSkus[$index] ?? '');

                // Skip completely empty product rows
                if ($productName === '' && $productUrl === '' && $productSku === '' && !isset($productImages[$index])) {
                    continue;
                }

                $productImagePath = null;

                // Upload product image
                if (isset($productImages[$index])) {
                    $productImage = $productImages[$index];

                    $productImageName = uniqid() . '.' . $productImage->getClientOriginalExtension();

                    $productImage->move($productImageDirectory, $productImageName);

                    $productImagePath = 'assets/images/influencers/products/' . $productImageName;
                }

                $influencer->products()->create([
                    'product_image' => $productImagePath,
                    'product_name' => $productName,
                    'product_url' => $productUrl,
                    'sku' => $productSku ?: null,
                ]);
            }
        });

        // 3. Redirect after successful saving
        return redirect()
            ->route('admin.influencers.index')
            ->with('success', 'Influencer added successfully!');
    }



    // Display a single influencer
    public function show(string $id)
    {
        //
    }

    // Show the edit form
    public function edit(Influencer $influencer)
    {
        $influencer->load([
            'comments',
            'products'
        ]);

        return view('admin.influencers.edit', compact('influencer'));
    }

    // Update influencer information

    public function update(Request $request, Influencer $influencer)
    {
        // 1. Validate influencer information
        $validated = $request->validate([
            'category_name' => 'required|in:women,men,kids',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'name' => 'required|string|max:255',
            'instagram_name' => 'nullable|string|max:255',
            'instagram_url_link' => 'nullable|url',
            'video_url' => 'nullable|url',
            'date' => 'nullable|date',

            // Comments
            'comments' => 'nullable|array',
            'comments.*' => 'nullable|string|max:5000',
            'comment_ids' => 'nullable|array',
            'comment_ids.*' => 'nullable|integer',

            // Products
            'product_images' => 'nullable|array',
            'product_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'product_names' => 'nullable|array',
            'product_names.*' => 'nullable|string|max:255',

            'product_urls' => 'nullable|array',
            'product_urls.*' => 'nullable|url|max:255',

            'product_skus' => 'nullable|array',
            'product_skus.*' => 'nullable|string|max:255',

            'product_ids' => 'nullable|array',
            'product_ids.*' => 'nullable|integer',
        ]);

        // 2. Get submitted data
        $comments = $request->input('comments', []);
        $commentIds = $request->input('comment_ids', []);

        $productNames = $request->input('product_names', []);
        $productUrls = $request->input('product_urls', []);
        $productSkus = $request->input('product_skus', []);
        $productIds = $request->input('product_ids', []);
        $productImages = $request->file('product_images', []);

        // 3. Check product name and URL
        foreach ($productNames as $index => $name) {

            $name = trim($name ?? '');
            $url = trim($productUrls[$index] ?? '');
            $sku = trim($productSkus[$index] ?? '');
            $hasImage = isset($productImages[$index]);

            if ($name === '' && $url === '' && $sku === '' && !$hasImage) {
                continue;
            }

            if ($name === '' || $url === '') {
                return back()
                    ->withErrors([
                        "product_names.$index" => 'Product name and URL are required.'
                    ])
                    ->withInput();
            }
        }

        // 4. Update everything inside a database transaction
        DB::transaction(function () use (
            $request,
            $influencer,
            $validated,
            $comments,
            $commentIds,
            $productNames,
            $productUrls,
            $productSkus,
            $productIds,
            $productImages
        ) {

            // Upload new influencer image if provided
            if ($request->hasFile('image')) {

                $imageDirectory = public_path('assets/images/influencers');

                if (!file_exists($imageDirectory)) {
                    mkdir($imageDirectory, 0755, true);
                }

                $image = $request->file('image');

                $imageName = uniqid() . '.' . $image->getClientOriginalExtension();

                $image->move($imageDirectory, $imageName);

                $influencer->image = 'assets/images/influencers/' . $imageName;
            }

            // Update influencer information
            $influencer->update([
                'category_name' => $validated['category_name'],
                'name' => $validated['name'],
                'instagram_name' => $validated['instagram_name'] ?? null,
                'instagram_url_link' => $validated['instagram_url_link'] ?? null,
                'video_url' => $validated['video_url'] ?? null,
                'date' => $validated['date'] ?? null,
            ]);

            // Save the new image path if uploaded
            if ($request->hasFile('image')) {
                $influencer->save();
            }

            // 5. Update comments
            $existingCommentIds = $influencer->comments()
                ->pluck('id')
                ->toArray();

            $submittedCommentIds = [];

            foreach ($comments as $index => $comment) {

                $comment = trim($comment ?? '');

                if ($comment === '') {
                    continue;
                }

                $commentId = $commentIds[$index] ?? null;

                if ($commentId && in_array((int) $commentId, $existingCommentIds)) {

                    $influencer->comments()
                        ->where('id', $commentId)
                        ->update([
                            'comment' => $comment,
                        ]);

                    $submittedCommentIds[] = (int) $commentId;
                } else {

                    $newComment = $influencer->comments()->create([
                        'comment' => $comment,
                    ]);

                    $submittedCommentIds[] = $newComment->id;
                }
            }

            // Delete comments removed from the form
            if (!empty($submittedCommentIds)) {
                $influencer->comments()
                    ->whereNotIn('id', $submittedCommentIds)
                    ->delete();
            } else {
                $influencer->comments()->delete();
            }

            // 6. Update products
            $existingProductIds = $influencer->products()
                ->pluck('id')
                ->toArray();

            $submittedProductIds = [];

            $productImageDirectory = public_path('assets/images/influencers/products');

            if (!file_exists($productImageDirectory)) {
                mkdir($productImageDirectory, 0755, true);
            }

            foreach ($productNames as $index => $productName) {

                $productName = trim($productName ?? '');
                $productUrl = trim($productUrls[$index] ?? '');
                $productSku = trim($productSkus[$index] ?? '');

                // Skip completely empty rows
                if (
                    $productName === '' &&
                    $productUrl === '' &&
                    $productSku === '' &&
                    !isset($productImages[$index])
                ) {
                    continue;
                }

                $productId = $productIds[$index] ?? null;

                // Find existing product belonging to this influencer
                $product = null;

                if ($productId && in_array((int) $productId, $existingProductIds)) {
                    $product = $influencer->products()->find($productId);
                }

                // Upload new product image if provided
                $productImagePath = $product ? $product->product_image : null;

                if (isset($productImages[$index])) {

                    $productImage = $productImages[$index];

                    $productImageName = uniqid() . '.' . $productImage->getClientOriginalExtension();

                    $productImage->move($productImageDirectory, $productImageName);

                    $productImagePath = 'assets/images/influencers/products/' . $productImageName;
                }

                $productData = [
                    'product_image' => $productImagePath,
                    'product_name' => $productName,
                    'product_url' => $productUrl,
                    'sku' => $productSku ?: null,
                ];

                if ($product) {

                    $product->update($productData);

                    $submittedProductIds[] = $product->id;
                } else {

                    $newProduct = $influencer->products()->create($productData);

                    $submittedProductIds[] = $newProduct->id;
                }
            }

            // Delete products removed from the form
            if (!empty($submittedProductIds)) {
                $influencer->products()
                    ->whereNotIn('id', $submittedProductIds)
                    ->delete();
            } else {
                $influencer->products()->delete();
            }
        });

        // 7. Redirect after successful update
        return redirect()
            ->route('admin.influencers.index')
            ->with('success', 'Influencer updated successfully!');
    }


    // Delete an influencer
    public function destroy(Influencer $influencer)
    {
        // Delete influencer image
        if ($influencer->image) {

            $imagePath = public_path($influencer->image);

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete product images
        foreach ($influencer->products as $product) {

            if ($product->product_image) {

                $productImagePath = public_path($product->product_image);

                if (file_exists($productImagePath)) {
                    unlink($productImagePath);
                }
            }
        }

        // Delete influencer
        // Comments and products are deleted automatically
        // because of database cascade deletion.
        $influencer->delete();

        return redirect()
            ->route('admin.influencers.index')
            ->with('success', 'Influencer deleted successfully!');
    }
}
