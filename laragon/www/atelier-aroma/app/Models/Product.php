<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $guarded = [];

    /**
     * Otomatis tentukan Primary Key jika database menggunakan nama selain 'id'
     */
    public function getKeyName()
    {
        if (property_exists($this, 'primaryKey') && $this->primaryKey !== 'id') {
            return $this->primaryKey;
        }

        // Cek kolom yang tersedia di model
        $attributes = array_keys($this->attributes);
        if (in_array('id_product', $attributes)) return 'id_product';
        if (in_array('product_id', $attributes)) return 'product_id';
        if (in_array('id_produk', $attributes)) return 'id_produk';

        return 'id';
    }
}