<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('furniture_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        Schema::create('category_furniture_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('furniture_category_id')->constrained('furniture_categories')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['category_id', 'furniture_category_id'], 'category_furniture_category_unique');
        });

        $now = now();
        $defaultCategories = [
            'Furniture for Home',
            'Furniture for Kitchen',
            'Furniture for Bedroom',
            'Furniture for Living Room',
            'Furniture for Office',
        ];

        DB::table('furniture_categories')->insert(array_map(function ($name) use ($now) {
            return [
                'name' => $name,
                'slug' => Str::slug($name),
                'status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $defaultCategories));
    }

    public function down(): void
    {
        Schema::dropIfExists('category_furniture_category');
        Schema::dropIfExists('furniture_categories');
    }
};
