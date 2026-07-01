<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'tb_order';
    protected $primaryKey = 'id_order';
    public $timestamps = false;

    protected $fillable = [
        'name_order',
        'email_order',
        'tel_order',
        'address_order',
        'total_order',
        'date_order',
    ];
}