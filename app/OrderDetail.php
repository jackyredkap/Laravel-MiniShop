<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'tb_order_detail';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'ref_id_order',
        'ref_id_prd',
        'number',
        'price',
    ];
}