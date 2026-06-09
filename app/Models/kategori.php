<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategori extends Model
{
    protected $fillable = ['nama'];
    protected $table = 'kategori';
    protected $guarded = ['id','created_at','upadated_at'];
}