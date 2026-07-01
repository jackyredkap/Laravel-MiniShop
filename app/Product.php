<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'tb_product';
    protected $primaryKey = 'id_prd';
    public $timestamps = false;

    public function type()
    {
        return $this->belongsTo(ProductType::class, 'ref_id_type', 'id_type');
    }
}