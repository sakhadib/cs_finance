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

    /**
     * Generate the next receipt number for the current year
     * Format: RCP-YYYY-NNNN (e.g., RCP-2025-0001)
     */
    public static function generateReceiptNumber(): string
    {
        $year = date('Y');
        $prefix = "RCP-{$year}-";
        
        // Get the last receipt number for this year
        $lastReceipt = self::where('receipt_number', 'LIKE', $prefix . '%')
                          ->orderBy('receipt_number', 'desc')
                          ->first();
        
        if ($lastReceipt) {
            // Extract the number part and increment
            $lastNumber = (int) substr($lastReceipt->receipt_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            // First receipt of the year
            $newNumber = 1;
        }
        
        // Format with leading zeros (4 digits)
        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
