<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineGeneric extends Model
{
    protected $table = 'medicine_generics';

    protected $fillable = [
        'name',
    ];

    public function medicines(): HasMany
    {
        return $this->hasMany(
            Medicine::class,
            'generic_id'
        );
    }
}
