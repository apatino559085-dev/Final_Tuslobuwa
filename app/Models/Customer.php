<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'user_id',
        'customer_code',
        'customer_name',
        'contact_number',
        'email',
        'points',
        'visit_count',
        'last_visit',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($customer) {
            // Check if customer_code column exists before attempting to set it
            try {
                if (\Illuminate\Support\Facades\Schema::hasColumn('customers', 'customer_code')) {
                    if (!$customer->customer_code) {
                        $latest = static::latest('id')->first();
                        $nextId = $latest ? $latest->id + 1 : 1;
                        $customer->customer_code = 'TB-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
                    }
                }
            } catch (\Exception $e) {
                // Ignore if schema check fails
            }
        });
    }

    public function getCustomerCodeAttribute($value)
    {
        // If the column exists and has a value, use it
        if ($value) return $value;
        
        // Otherwise, generate it on the fly based on the ID
        return 'TB-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function orders() {
        return $this->hasMany(Order::class);
    }

    public function recordVisit() {
        try {
            if (\Illuminate\Support\Facades\Schema::hasColumn('customers', 'visit_count')) {
                $this->increment('visit_count');
                $this->last_visit = now();
                $this->save();
            }
        } catch (\Exception $e) {
            // Ignore if columns missing
        }
    }

    public function isEligibleForReward() {
        return $this->visit_count > 0 && $this->visit_count % 5 === 0;
    }
}
