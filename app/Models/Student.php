<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_number',
        'name',
        'gender',
        'class',
        'parent_phone',
        'parent_email',
        'address',
        'dob',
        'photo',
        'status',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    protected $appends = [
        'total_paid',
        'total_fees',
        'balance',
        'payment_percentage',
        'payment_status',
        'status_color',
        'payment_status_badge',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function scholarships()
    {
        return $this->hasMany(Scholarship::class);
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('amount_paid');
    }

    public function getTotalFeesAttribute()
    {
        return Fee::where('class', $this->class)
            ->where('is_active', true)
            ->sum('amount');
    }

    public function getBalanceAttribute()
    {
        return max(0, $this->total_fees - $this->total_paid);
    }

    public function getPaymentPercentageAttribute()
    {
        if ($this->total_fees == 0) return 0;
        return min(100, round(($this->total_paid / $this->total_fees) * 100, 2));
    }

    public function getPaymentStatusAttribute()
    {
        $pct = $this->payment_percentage;
        if ($pct >= 100) return 'fully_paid';
        if ($pct > 0) return 'partial';
        return 'unpaid';
    }

    public function getStatusColorAttribute()
    {
        return match($this->payment_status) {
            'fully_paid' => 'green',
            'partial' => 'yellow',
            'unpaid' => 'red',
            default => 'gray',
        };
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return match($this->payment_status) {
            'fully_paid' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">Fully Paid</span>',
            'partial' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400">Partial</span>',
            'unpaid' => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Unpaid</span>',
            default => '<span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-700 dark:bg-gray-900/30 dark:text-gray-400">Unknown</span>',
        };
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByClass($query, $class)
    {
        // Support partial class matching (e.g. 'S1' matches 'S1A', 'S1B')
        if (strlen($class) <= 2) {
            return $query->where('class', 'like', $class . '%');
        }
        return $query->where('class', $class);
    }
}
