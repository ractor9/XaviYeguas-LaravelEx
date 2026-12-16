<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Model;

class Producte extends Model
{
    use HasFactory;
    protected $table = 'productes';
    protected $fillable =
        ['sku', 'nom', 'plataforma', 'preu_venda', 'categoria_id'];
    protected function casts(): array
    {
        return ['plataforma' =>
            Plataforma::class];
    }
    public function categoria(): BelongsTo
    { return $this->belongsTo(Categoria::class); }
}
