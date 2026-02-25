<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publisher extends Model
{
    use HasFactory;

    protected $fillable = ['pbl_name'];

    public function mangas()
    {
        return $this->hasMany(Manga::class, 'mng_pbl_id');
    }
}
