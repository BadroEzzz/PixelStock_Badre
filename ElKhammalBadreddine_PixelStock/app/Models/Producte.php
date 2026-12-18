<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $sku
 * @property string $nom
 * @property string $plataforma
 * @property string $preu_venda
 */

class Producte extends Model
{
    protected $fillable = [
        'sku',
        'nom',
        'plataforma',
        'preu_venda',
    ];
}
