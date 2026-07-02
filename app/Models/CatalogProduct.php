<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Number;

class CatalogProduct extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_SOLD_OUT = 'sold_out';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_INACTIVE,
        self::STATUS_DRAFT,
        self::STATUS_SOLD_OUT,
    ];

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category_id',
        'price',
        'show_price',
        'whatsapp_message',
        'badge',
        'status',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'show_price' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CatalogCategory::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(CatalogProductImage::class, 'product_id')->orderBy('sort_order');
    }

    public function mainImage(): HasOne
    {
        return $this->hasOne(CatalogProductImage::class, 'product_id')->where('is_main', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderBy('sort_order')->latest();
    }

    public function scopePublicCatalog(Builder $query): Builder
    {
        return $query
            ->active()
            ->whereHas('images')
            ->with(['category', 'mainImage', 'images'])
            ->ordered();
    }

    public function getDisplayTitleAttribute(): string
    {
        return $this->title ?: 'Modelo disponible';
    }

    public function getDisplayPriceAttribute(): string
    {
        if (! $this->show_price || $this->price === null) {
            return 'Consultar';
        }

        return Number::currency((float) $this->price, 'MXN', 'es_MX');
    }

    public function publicWhatsappMessage(): string
    {
        if ($this->whatsapp_message) {
            return $this->whatsapp_message;
        }

        $message = $this->title
            ? "Hola, me interesa el modelo: {$this->title}. ¿Está disponible?"
            : 'Hola, me interesa este modelo de lentes del catálogo. ¿Está disponible?';

        if ($this->show_price && $this->price !== null) {
            $message .= ' Vi que tiene precio de '.Number::currency((float) $this->price, 'MXN', 'es_MX').'.';
        }

        return $message;
    }
}
