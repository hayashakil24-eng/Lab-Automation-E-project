<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testing extends Model
{
    protected $table = 'testings';

    protected $primaryKey = 'testing_id';

    public $incrementing = false; // because testing_id is string
    protected $keyType = 'string';

    protected $fillable = [
        'testing_id',
        'product_id',
        'testing_code',
        'testing_type',
        'testing_date',
        'tested_by',
        'result',
        'status',
    ];

    // Relation with Product
    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'product_id', 'product_id');
    }
}
