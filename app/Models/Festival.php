<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Festival extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'year',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

    /**
     * Events under this festival
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}
