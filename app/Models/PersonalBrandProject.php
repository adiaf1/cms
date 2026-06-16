<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PersonalBrandProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'personal_brand_profile_id',
        'title',
        'description',
        'result_label',
        'tags',
        'image_path',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PersonalBrandProfile::class, 'personal_brand_profile_id');
    }
}
