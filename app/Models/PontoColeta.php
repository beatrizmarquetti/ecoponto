<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PontoColeta extends Model
{
    protected $fillable = ['nome', 'bairro', 'tipo_residuo', 'ativo'];

    public function descartes(): HasMany
    {
        return $this->hasMany(Descarte::class);
    }
}