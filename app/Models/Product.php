<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Divisa;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'currency_id',
        'tax_cost',
        'manufacturing_cost',
        'stock',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'tax_cost' => 'decimal:2',
        'manufacturing_cost' => 'decimal:2',
        'currency_id' => 'integer',
        'status' => 'boolean',
        'stock' => 'integer',
    ];

    /**
     * Porducto puede estar en muchas ordenes
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_product', 'product_id', 'order_id')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    /**
     * Producto puede tener muchas imagenes
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Relación con la divisa (nombre en español `divisa`)
     */
    public function divisa()
    {
        return $this->belongsTo(Divisa::class, 'currency_id');
    }

    /**
     * Precios alternativos por divisa
     */
    public function prices()
    {
        return $this->hasMany(ProductPrice::class);
    }
    
}
