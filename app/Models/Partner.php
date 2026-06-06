<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'website_url',
        'logo',
        'description',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    /**
     * Convert uploaded file to base64 string.
     */
    public static function fileToBase64(\Illuminate\Http\UploadedFile $file): string
    {
        $mime   = $file->getMimeType();
        $binary = file_get_contents($file->getRealPath());
        return "data:{$mime};base64," . base64_encode($binary);
    }
}
