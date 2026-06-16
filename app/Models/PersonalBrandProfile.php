<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonalBrandProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_name',
        'initials',
        'page_title',
        'meta_description',
        'eyebrow',
        'headline',
        'subheadline',
        'hero_image_path',
        'hero_illustration_path',
        'hero_note',
        'primary_cta_label',
        'primary_cta_url',
        'secondary_cta_label',
        'secondary_cta_url',
        'contact_eyebrow',
        'contact_headline',
        'contact_description',
        'contact_email',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function stats(): HasMany
    {
        return $this->hasMany(PersonalBrandStat::class)->orderBy('sort_order');
    }

    public function services(): HasMany
    {
        return $this->hasMany(PersonalBrandService::class)->orderBy('sort_order');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(PersonalBrandProject::class)->orderBy('sort_order');
    }

    public function processSteps(): HasMany
    {
        return $this->hasMany(PersonalBrandProcessStep::class)->orderBy('sort_order');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(PersonalBrandTestimonial::class)->orderBy('sort_order');
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(PersonalBrandSocialLink::class)->orderBy('sort_order');
    }
}
