<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;

trait HasBase64Image
{
    /**
     * Konversi file upload ke string base64 dengan data URI.
     * Contoh hasil: "data:image/jpeg;base64,/9j/4AAQ..."
     */
    public static function fileToBase64(UploadedFile $file): string
    {
        $mime    = $file->getMimeType();
        $binary  = file_get_contents($file->getRealPath());
        $base64  = base64_encode($binary);

        return "data:{$mime};base64,{$base64}";
    }

    /**
     * Accessor: kembalikan base64 string langsung sebagai image URL.
     * Kolom 'image' sudah berisi "data:image/...;base64,..." → bisa langsung di src.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ?: null;
    }
}
