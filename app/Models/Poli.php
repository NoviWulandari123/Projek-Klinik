<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class Poli extends Model
{
    use HasFactory;

    protected $table = 'polis';
    protected $fillable = ['nama', 'biaya', 'keterangan'];

    public function poli(): HasMany
    {
        return $this->hasMany(Poli::class);
    }

}
