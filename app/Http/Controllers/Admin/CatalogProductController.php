<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCatalogProductRequest;
use App\Http\Requests\UpdateCatalogProductRequest;
use App\Models\CatalogCategory;
use App\Models\CatalogProduct;
use App\Models\CatalogProductImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = CatalogProduct::query()
            ->with(['category', 'mainImage'])
            ->when($request->string('search')->isNotEmpty(), function ($query) use ($request): void {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('featured'), fn ($query) => $query->where('is_featured', $request->boolean('featured')))
            ->when(
                $request->input('sort') === 'oldest',
                fn ($query) => $query->oldest(),
                fn ($query) => $query->when(
                    $request->input('sort') === 'custom',
                    fn ($query) => $query->orderBy('sort_order')->latest(),
                    fn ($query) => $query->when(
                        $request->input('sort') === 'featured',
                        fn ($query) => $query->orderByDesc('is_featured')->orderBy('sort_order')->latest(),
                        fn ($query) => $query->latest(),
                    ),
                ),
            )
            ->paginate($request->integer('per_page', 10))
            ->withQueryString();

        return view('admin.catalog.products.index', [
            'products' => $products,
            'categories' => CatalogCategory::orderBy('sort_order')->get(),
            'statuses' => CatalogProduct::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('admin.catalog.products.create', [
            'product' => new CatalogProduct(['status' => CatalogProduct::STATUS_ACTIVE]),
            'categories' => $this->activeCategories(),
            'statuses' => CatalogProduct::STATUSES,
            'recentProducts' => CatalogProduct::with(['category', 'mainImage'])->latest()->take(6)->get(),
        ]);
    }

    public function store(StoreCatalogProductRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $product = CatalogProduct::create($this->productData($request->validated()));

            $this->storeUploadedImages($product, $request->file('images', []));
        });

        return redirect()
            ->route('admin.catalog.products.index')
            ->with('status', 'Producto agregado al catálogo correctamente.');
    }

    public function edit(CatalogProduct $product): View
    {
        $product->load(['images', 'category']);

        return view('admin.catalog.products.edit', [
            'product' => $product,
            'categories' => $this->activeCategories(),
            'statuses' => CatalogProduct::STATUSES,
        ]);
    }

    public function update(UpdateCatalogProductRequest $request, CatalogProduct $product): RedirectResponse
    {
        $validated = $request->validated();

        $newImagesCount = count($request->file('images', []));

        if ($product->images()->count() + $newImagesCount < 1) {
            return back()
                ->withErrors(['images' => 'No puedes dejar el producto sin imágenes.'])
                ->withInput();
        }

        DB::transaction(function () use ($product, $request, $validated): void {
            $product->update($this->productData($validated));

            $this->storeUploadedImages($product, $request->file('images', []));
            $this->setMainImage($product, $validated['main_image_id'] ?? null);
        });

        return redirect()
            ->route('admin.catalog.products.edit', $product)
            ->with('status', 'Producto actualizado correctamente.');
    }

    public function destroyImage(CatalogProduct $product, CatalogProductImage $image): RedirectResponse
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        if ($product->images()->count() <= 1) {
            return back()->withErrors(['images' => 'No puedes dejar el producto sin imágenes.']);
        }

        DB::transaction(function () use ($product, $image): void {
            $this->deleteImageFile($image);
            $image->delete();
            $this->ensureMainImage($product);
        });

        return redirect()
            ->route('admin.catalog.products.edit', $product)
            ->with('status', 'Imagen eliminada correctamente.');
    }

    public function destroy(CatalogProduct $product): RedirectResponse
    {
        try {
            DB::transaction(function () use ($product): void {
                $product->images->each(fn (CatalogProductImage $image) => $this->deleteImageFile($image));
                $product->delete();
            });
        } catch (\Throwable) {
            return back()->withErrors(['product' => 'No se pudo eliminar el producto. Inténtalo nuevamente.']);
        }

        return redirect()
            ->route('admin.catalog.products.index')
            ->with('status', 'Producto eliminado correctamente.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function productData(array $validated): array
    {
        $title = blank($validated['title'] ?? null) ? null : $validated['title'];

        return [
            'title' => $title,
            'slug' => $title ? Str::slug($title).'-'.Str::lower(Str::random(6)) : null,
            'description' => $validated['description'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'price' => $validated['price'] ?? null,
            'show_price' => (bool) ($validated['show_price'] ?? false),
            'whatsapp_message' => $validated['whatsapp_message'] ?? null,
            'badge' => $validated['badge'] ?? null,
            'status' => $validated['status'] ?? CatalogProduct::STATUS_ACTIVE,
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>  $images
     */
    private function storeUploadedImages(CatalogProduct $product, array $images): void
    {
        foreach ($images as $index => $image) {
            $directory = public_path($this->productImagesPath());
            File::ensureDirectoryExists($directory);

            $extension = $image->extension() ?: $image->getClientOriginalExtension() ?: 'jpg';
            $filename = Str::uuid().'.'.$extension;
            $image->move($directory, $filename);
            $path = $this->productImagesPath().'/'.$filename;

            $product->images()->create([
                'image_path' => $path,
                'alt_text' => $product->display_title,
                'is_main' => $product->images()->count() === 0 && $index === 0,
                'sort_order' => $product->images()->count() + 1,
            ]);
        }

        $this->ensureMainImage($product);
    }

    private function deleteImageFile(CatalogProductImage $image): void
    {
        $publicPath = public_path($image->image_path);

        if (File::exists($publicPath)) {
            File::delete($publicPath);

            return;
        }

        Storage::disk('public')->delete($image->image_path);
    }

    private function setMainImage(CatalogProduct $product, int|string|null $imageId): void
    {
        if ($imageId && $product->images()->whereKey($imageId)->exists()) {
            $product->images()->update(['is_main' => false]);
            $product->images()->whereKey($imageId)->update(['is_main' => true]);
        }

        $this->ensureMainImage($product);
    }

    private function ensureMainImage(CatalogProduct $product): void
    {
        if ($product->images()->where('is_main', true)->exists()) {
            return;
        }

        $product->images()->orderBy('sort_order')->first()?->update(['is_main' => true]);
    }

    private function activeCategories()
    {
        return CatalogCategory::where('is_active', true)->orderBy('sort_order')->get();
    }

    private function productImagesPath(): string
    {
        return app()->environment('testing') ? 'catalog/testing-products' : 'catalog/products';
    }
}
