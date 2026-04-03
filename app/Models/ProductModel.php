<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    // Table name
    protected $table = 'products';
    
    // Primary key
    protected $primaryKey = 'product_id';

    // Primary key is NOT auto-incrementing
    public $incrementing = false;

    // Primary key type is string
    protected $keyType = 'string';

    // Mass-assignable fields
    protected $fillable = [
        'product_id',
        'product_code',
        'revise_no',
        'manufacturing_no',
        'product_name',
        'product_type',
        'manufacture_date',
    ];

    // Enable timestamps
    public $timestamps = true;

    // ✅ Relation with Testing model
    public function testings()
    {
        return $this->hasMany(Testing::class, 'product_id', 'product_id');
    }
}
