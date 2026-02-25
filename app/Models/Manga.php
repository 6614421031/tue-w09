<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manga extends Model
{
    use HasFactory;

    protected $fillable = [
        'mng_name_th',
        'mng_volume',
        'mng_price',
        'mng_year',
        'mng_pbl_id',
    ];

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'mng_pbl_id');
    }
}
