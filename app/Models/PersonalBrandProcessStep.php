<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalBrandProcessStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'personal_brand_profile_id',
        'step_number',
        'title',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PersonalBrandProfile::class, 'personal_brand_profile_id');
    }
}
