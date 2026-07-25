<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $mainCategories = DB::table('furniture_categories')->pluck('id', 'slug');
        $categories = DB::table('categories')->select('id', 'name', 'slug')->get();
        $now = now();
        $rows = [];

        foreach ($categories as $category) {
            $name = Str::lower($category->name . ' ' . $category->slug);
            $slugs = ['furniture-for-home'];

            if (Str::contains($name, ['bed', 'wardrobe', 'mattress'])) {
                $slugs[] = 'furniture-for-bedroom';
            }

            if (Str::contains($name, ['sofa', 'living', 'curtain', 'chair'])) {
                $slugs[] = 'furniture-for-living-room';
            }

            if (Str::contains($name, ['dining', 'kitchen'])) {
                $slugs[] = 'furniture-for-kitchen';
            }

            if (Str::contains($name, ['office', 'study'])) {
                $slugs[] = 'furniture-for-office';
            }

            foreach (array_unique($slugs) as $slug) {
                if (! isset($mainCategories[$slug])) {
                    continue;
                }

                $rows[] = [
                    'category_id' => $category->id,
                    'furniture_category_id' => $mainCategories[$slug],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if ($rows) {
            DB::table('category_furniture_category')->insertOrIgnore($rows);
        }
    }

    public function down(): void
    {
        DB::table('category_furniture_category')->truncate();
    }
};
