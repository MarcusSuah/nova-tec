<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class AboutSection extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'features',
    ];

    protected $casts = [
        'features' => 'array',
    ];



    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? Storage::url($this->image) : null;
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($aboutSection) {
            if ($aboutSection->image) {
                Storage::disk('public')->delete($aboutSection->image);
            }
        });
    }
}