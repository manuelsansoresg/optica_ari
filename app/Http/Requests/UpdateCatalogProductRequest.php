<?php

namespace App\Http\Requests;

use App\Models\CatalogProduct;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCatalogProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'main_image_id' => ['nullable', 'integer', 'exists:catalog_product_images,id'],
            'title' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:catalog_categories,id'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'show_price' => ['boolean'],
            'whatsapp_message' => ['nullable', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(CatalogProduct::STATUSES)],
            'is_featured' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'show_price' => $this->boolean('show_price'),
            'is_featured' => $this->boolean('is_featured'),
            'status' => $this->input('save_as_draft') ? CatalogProduct::STATUS_DRAFT : $this->input('status', CatalogProduct::STATUS_ACTIVE),
        ]);
    }
}
