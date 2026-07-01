<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductType extends Model
{
    protected $table = 'tb_type';
    protected $primaryKey = 'id_type';
    public $timestamps = false;
}