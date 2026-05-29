<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Generate slug untuk semua kegiatan yang belum punya slug
        $activities = DB::table('activities')->whereNull('slug')->orWhere('slug', '')->get();

        foreach ($activities as $activity) {
            $base = Str::slug($activity->title);
            $slug = $base;
            $i    = 1;
            while (DB::table('activities')->where('slug', $slug)->where('id', '!=', $activity->id)->exists()) {
                $slug = $base . '-' . $i++;
            }
            DB::table('activities')->where('id', $activity->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void {}
};
