<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class WeddingPackage extends Model
{
    use HasFactory, SoftDeletes;

    //mass assigment
    protected $fillable = [
        'name', //Honeymoon bali trip nusa
        'slug', // honeymoon-bali-trip-nusa -> seo google friendly
        'thumbnail',
        'about',
        'price',
        'is_popular',
        'city_id',
        'wedding_organizer_id',
    ];

    //laravel acessor
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function weddingOrganizer(): BelongsTo
    {
        return $this->belongsTo(WeddingOrganizer::class, 'wedding_organizer_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(WeddingPhoto::class);
    }

    public function weddingBonusPackages(): HasMany
    {
        return $this->hasMany(WeddingBonusPackage::class);
    }

    public function WeddingTestimonials(): HasMany
    {
        return $this->hasMany(WeddingTestimonial::class);
    }
    
}
