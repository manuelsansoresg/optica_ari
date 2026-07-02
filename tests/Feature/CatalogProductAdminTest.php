<?php

use App\Models\CatalogCategory;
use App\Models\CatalogProduct;
use App\Models\CatalogProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    File::deleteDirectory(public_path('catalog/testing-products'));
});

afterEach(function (): void {
    File::deleteDirectory(public_path('catalog/testing-products'));
});

it('can create a catalog product with only an image', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('admin.catalog.products.store'), [
        'images' => [UploadedFile::fake()->image('lentes.jpg')],
        'status' => CatalogProduct::STATUS_ACTIVE,
    ])->assertRedirect(route('admin.catalog.products.index'));

    $product = CatalogProduct::with('images')->first();

    expect($product)->not->toBeNull()
        ->and($product->title)->toBeNull()
        ->and($product->images)->toHaveCount(1)
        ->and($product->images->first()->is_main)->toBeTrue();

    expect(File::exists(public_path($product->images->first()->image_path)))->toBeTrue();
});

it('cannot create a catalog product without an image', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('admin.catalog.products.store'), [
        'status' => CatalogProduct::STATUS_ACTIVE,
    ])->assertSessionHasErrors('images');
});

it('can create a catalog product with optional data', function () {
    $this->actingAs(User::factory()->create());
    $category = CatalogCategory::create([
        'name' => 'Graduados',
        'slug' => 'graduados',
    ]);

    $this->post(route('admin.catalog.products.store'), [
        'images' => [UploadedFile::fake()->image('modelo.png')],
        'title' => 'Ari Pink',
        'description' => 'Armazón elegante',
        'category_id' => $category->id,
        'price' => 1200,
        'show_price' => '1',
        'badge' => 'Nuevo',
        'status' => CatalogProduct::STATUS_ACTIVE,
        'is_featured' => '1',
    ])->assertRedirect(route('admin.catalog.products.index'));

    $this->assertDatabaseHas('catalog_products', [
        'title' => 'Ari Pink',
        'category_id' => $category->id,
        'show_price' => true,
        'is_featured' => true,
    ]);
});

it('can edit a catalog product without changing image', function () {
    $this->actingAs(User::factory()->create());
    $product = CatalogProduct::create(['status' => CatalogProduct::STATUS_ACTIVE]);
    File::ensureDirectoryExists(public_path('catalog/testing-products'));
    File::put(public_path('catalog/testing-products/old.jpg'), 'fake image');

    $product->images()->create([
        'image_path' => 'catalog/testing-products/old.jpg',
        'is_main' => true,
    ]);

    $this->put(route('admin.catalog.products.update', $product), [
        'title' => 'Actualizado',
        'status' => CatalogProduct::STATUS_ACTIVE,
    ])->assertRedirect(route('admin.catalog.products.edit', $product));

    expect($product->refresh()->title)->toBe('Actualizado')
        ->and($product->images()->count())->toBe(1);
});

it('cannot delete the last image of a product from the direct image action', function () {
    $this->actingAs(User::factory()->create());
    $product = CatalogProduct::create(['status' => CatalogProduct::STATUS_ACTIVE]);
    File::ensureDirectoryExists(public_path('catalog/testing-products'));
    File::put(public_path('catalog/testing-products/old.jpg'), 'fake image');

    $image = $product->images()->create([
        'image_path' => 'catalog/testing-products/old.jpg',
        'is_main' => true,
    ]);

    $this->delete(route('admin.catalog.products.images.destroy', [$product, $image]))
        ->assertSessionHasErrors('images');

    expect($product->images()->count())->toBe(1);
});

it('can delete an image from the direct image action', function () {
    $this->actingAs(User::factory()->create());
    $product = CatalogProduct::create(['status' => CatalogProduct::STATUS_ACTIVE]);
    File::ensureDirectoryExists(public_path('catalog/testing-products'));
    File::put(public_path('catalog/testing-products/old.jpg'), 'fake image');
    File::put(public_path('catalog/testing-products/new.jpg'), 'fake image');

    $image = $product->images()->create([
        'image_path' => 'catalog/testing-products/old.jpg',
        'is_main' => true,
    ]);

    $product->images()->create([
        'image_path' => 'catalog/testing-products/new.jpg',
        'is_main' => false,
    ]);

    $this->delete(route('admin.catalog.products.images.destroy', [$product, $image]))
        ->assertRedirect(route('admin.catalog.products.edit', $product));

    expect($product->images()->whereKey($image)->exists())->toBeFalse()
        ->and(File::exists(public_path('catalog/testing-products/old.jpg')))->toBeFalse();
});

it('can delete a product and its image files', function () {
    $this->actingAs(User::factory()->create());
    $product = CatalogProduct::create(['status' => CatalogProduct::STATUS_ACTIVE]);
    File::ensureDirectoryExists(public_path('catalog/testing-products'));
    File::put(public_path('catalog/testing-products/old.jpg'), 'fake image');
    $path = 'catalog/testing-products/old.jpg';

    $product->images()->create([
        'image_path' => $path,
        'is_main' => true,
    ]);

    $this->delete(route('admin.catalog.products.destroy', $product))
        ->assertRedirect(route('admin.catalog.products.index'));

    $this->assertDatabaseMissing('catalog_products', ['id' => $product->id]);
    expect(File::exists(public_path($path)))->toBeFalse();
});

it('only active products with images appear in the public catalog query', function () {
    $active = CatalogProduct::create(['status' => CatalogProduct::STATUS_ACTIVE]);
    $active->images()->create([
        'image_path' => 'catalog/products/active.jpg',
        'is_main' => true,
    ]);

    CatalogProduct::create(['status' => CatalogProduct::STATUS_DRAFT]);
    CatalogProduct::create(['status' => CatalogProduct::STATUS_ACTIVE]);

    expect(CatalogProduct::publicCatalog()->pluck('id')->all())->toBe([$active->id]);
});
