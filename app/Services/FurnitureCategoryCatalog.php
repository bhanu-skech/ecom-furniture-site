<?php

namespace App\Services;

use App\Models\Category;

class FurnitureCategoryCatalog
{
    /**
     * Showcase categories for the categories landing page.
     *
     * @return array<int, array{name: string, subtitle: string, image: string, slug: string, shop_slugs: list<string>, search: string}>
     */
    public static function all(): array
    {
        return [
            [
                'name' => 'Home Furniture',
                'subtitle' => 'Sofas, Tables, Storage',
                'image' => 'assets/images/categories/living.jpg',
                'slug' => 'home-furniture',
                'shop_slugs' => ['sofas', 'dining', 'study'],
                'search' => 'sofa',
            ],
            [
                'name' => 'Office Furniture',
                'subtitle' => 'Desks, Chairs, Cabinets',
                'image' => 'assets/images/categories/office.jpg',
                'slug' => 'office-furniture',
                'shop_slugs' => ['study', 'chairs'],
                'search' => 'chair',
            ],
            [
                'name' => 'Kitchen Furniture',
                'subtitle' => 'Dining Sets, Chairs, Storage',
                'image' => 'assets/images/categories/dining.jpg',
                'slug' => 'kitchen-furniture',
                'shop_slugs' => ['dining'],
                'search' => 'dining',
            ],
            [
                'name' => 'Outdoor Furniture',
                'subtitle' => 'Patio, Garden, Balcony',
                'image' => 'assets/images/products/product8.jpg',
                'slug' => 'outdoor-furniture',
                'shop_slugs' => ['chairs'],
                'search' => 'chair',
            ],
            [
                'name' => 'Bedroom Furniture',
                'subtitle' => 'Beds, Wardrobes, Dressers',
                'image' => 'assets/images/categories/bedroom.jpg',
                'slug' => 'bedroom-furniture',
                'shop_slugs' => ['beds', 'mattress'],
                'search' => 'bed',
            ],
            [
                'name' => 'Living Room Furniture',
                'subtitle' => 'Sofas, TV Units, Coffee Tables',
                'image' => 'assets/images/slider/slide1-living.jpg',
                'slug' => 'living-room-furniture',
                'shop_slugs' => ['sofas', 'curtains'],
                'search' => 'sofa',
            ],
        ];
    }

    public static function shopUrlFor(array $item): string
    {
        $slugs = $item['shop_slugs'] ?? [];

        if (!empty($slugs)) {
            foreach ($slugs as $slug) {
                $category = Category::query()
                    ->where('status', 1)
                    ->where('slug', $slug)
                    ->first();

                if ($category) {
                    return route('shop', ['category' => $category->slug]);
                }
            }
        }

        return route('search', ['q' => $item['search']]);
    }
}
