<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Str;

class CustomProduct
{
    public static function findOrCreate(string $name): Product
    {
        $name = trim($name);
        $existing = Product::withTrashed()->where('name', $name)->first();
        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }

            return $existing;
        }

        $baseSlug = Str::slug($name) ?: 'custom-product';
        $slug = $baseSlug;
        $suffix = 2;
        while (Product::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        return Product::create([
            'type' => 'custom',
            'name' => $name,
            'slug' => $slug,
            'category' => 'Custom',
            'short_description' => Str::limit('Custom product: '.$name, 255, ''),
            'status' => 'active',
        ]);
    }
}
