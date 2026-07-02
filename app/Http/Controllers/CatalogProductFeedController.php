<?php

namespace App\Http\Controllers;

use App\Models\CatalogCategory;
use App\Models\CatalogProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogProductFeedController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $perPage = min($request->integer('per_page', 8), 12);

        $products = CatalogProduct::publicCatalog()
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->whereHas('category', fn ($query) => $query->where('slug', $request->string('category')->toString()));
            })
            ->when($request->string('search')->isNotEmpty(), function ($query) use ($request): void {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'data' => $products->getCollection()
                ->map(fn (CatalogProduct $product): array => $this->productPayload($product))
                ->values(),
            'categories' => CatalogCategory::active()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['name', 'slug'])
                ->map(fn (CatalogCategory $category): array => [
                    'name' => $category->name,
                    'slug' => $category->slug,
                ])
                ->values(),
            'links' => [
                'next' => $products->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function productPayload(CatalogProduct $product): array
    {
        $mainImage = $product->mainImage ?? $product->images->first();

        return [
            'id' => $product->id,
            'title' => $product->display_title,
            'description' => $product->description,
            'category' => $product->category?->name,
            'price' => $product->show_price && $product->price !== null ? $product->display_price : null,
            'badge' => $product->badge,
            'main_image' => $mainImage?->url,
            'main_image_alt' => $mainImage?->alt_text ?: $product->display_title,
            'images' => $product->images->map(fn ($image): array => [
                'url' => $image->url,
                'alt' => $image->alt_text ?: $product->display_title,
            ])->values(),
            'whatsapp_message' => $product->publicWhatsappMessage(),
            'whatsapp_url' => 'https://wa.me/529999022780?text='.rawurlencode($product->publicWhatsappMessage()),
        ];
    }
}
