<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Receipt extends Model
{
    use HasFactory;

    public $timestamps = false; // We use only created_at

    protected $fillable = [
        'receipt_number',
        'vendor',
        'receipt_date',
        'total_amount',
        'file_path',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'total_amount' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    /**
     * Expenses linked to this receipt
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
