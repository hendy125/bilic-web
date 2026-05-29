<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasBase64Image;

class Program extends Model
{
    use HasFactory, HasBase64Image;

    protected $fillable = [
        'slug', 'icon', 'color', 'image', 'title', 'tagline',
        'description', 'benefits', 'order', 'is_active',
    ];

    protected $casts = [
        'benefits'  => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    public function getBenefitsListAttribute(): array
    {
        return $this->benefits ?? [];
    }
}
