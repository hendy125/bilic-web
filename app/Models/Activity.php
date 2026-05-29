<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Traits\HasBase64Image;

class Activity extends Model
{
    use HasBase64Image;

    protected $fillable = [
        'title', 'slug', 'year', 'location',
        'description', 'content', 'tags',
        'image', 'is_active', 'order',
    ];

    protected $casts = ['is_active' => 'boolean'];

    // Auto-generate slug saat disimpan
    public static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            if (empty($model->slug) && $model->title) {
                $base = Str::slug($model->title);
                $slug = $base;
                $i    = 1;
                while (static::where('slug', $slug)->where('id', '!=', $model->id ?? 0)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $model->slug = $slug;
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('year', 'desc')->orderBy('order');
    }

    public function getTagsArrayAttribute(): array
    {
        return $this->tags
            ? array_filter(array_map('trim', explode(',', $this->tags)))
            : [];
    }

    // TIDAK ada getRouteKeyName() — admin routes tetap pakai id
    // Public route /kegiatan/{slug} ditangani manual di PageController
}
