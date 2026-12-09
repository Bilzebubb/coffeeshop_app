<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menuItems = [

            // Kopi
            [
                'name' => 'Artisan Cold Brew',
                'description' => 'Kopi seduh dingin yang lembut, dengan rasa cokelat dan karamel',
                'price' => 55000,
                'member_price' => 50000,
                'category' => 'coffee',
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735',
                'is_featured' => true,
                'is_popular' => true,
                'is_new' => false,
                'rating' => 4.8,
                'review_count' => 125,
                'calories' => 15,
                'preparation_time' => 5,
                'ingredients' => ['Kopi arabika', 'Air saring', 'Es batu'],
                'customizations' => [],
            ],
            [
                'name' => 'Americano',
                'description' => 'Kopi hitam klasik dengan rasa tegas dan penuh',
                'price' => 30000,
                'member_price' => 27000,
                'category' => 'coffee',
                'image' => 'https://images.unsplash.com/photo-1587985782608-20062892559d?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8YW1lcmljYW5vfGVufDB8fDB8fHww',
                'is_featured' => false,
                'is_popular' => true,
                'is_new' => false,
                'rating' => 4.5,
                'review_count' => 98,
                'calories' => 5,
                'preparation_time' => 4,
                'ingredients' => ['Espresso', 'Air panas'],
                'customizations' => [],
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Espresso dengan susu panas dan busa tebal',
                'price' => 35000,
                'category' => 'coffee',
                'image' => 'https://images.unsplash.com/photo-1710173472469-9d28e977914c?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTI1fHxjYXB1Y2lub3xlbnwwfHwwfHx8MA%3D%3D',
                'is_featured' => false,
                'is_popular' => true,
                'is_new' => false,
                'rating' => 4.7,
                'review_count' => 110,
                'calories' => 120,
                'preparation_time' => 6,
                'ingredients' => ['Espresso', 'Susu', 'Busa susu'],
                'customizations' => [],
            ],
            [
                'name' => 'Caramel Latte',
                'description' => 'Latte lembut dengan manis karamel',
                'price' => 38000,
                'category' => 'coffee',
                'image' => 'https://plus.unsplash.com/premium_photo-1677607237294-b041e4b57391?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fGNhcmFtZWwlMjBsYXR0ZXxlbnwwfHwwfHx8MA%3D%3D',
                'is_featured' => true,
                'is_popular' => true,
                'is_new' => true,
                'rating' => 4.9,
                'review_count' => 150,
                'calories' => 180,
                'preparation_time' => 6,
                'ingredients' => ['Espresso', 'Susu', 'Sirup karamel'],
                'customizations' => [],
            ],

            // Teh
            [
                'name' => 'Earl Grey Tea',
                'description' => 'Teh hitam dengan aroma bergamot',
                'price' => 25000,
                'category' => 'tea',
                'image' => 'https://images.unsplash.com/photo-1498604636225-6b87a314baa0?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8ZWFybCUyMGdyYXklMjB0ZWF8ZW58MHx8MHx8fDA%3D',
                'is_featured' => false,
                'is_popular' => true,
                'is_new' => false,
                'rating' => 4.4,
                'review_count' => 70,
                'calories' => 0,
                'preparation_time' => 4,
                'ingredients' => ['Teh hitam', 'Bergamot'],
                'customizations' => [],
            ],
            [
                'name' => 'Chamomile Tea',
                'description' => 'Teh herbal yang menenangkan',
                'price' => 28000,
                'category' => 'tea',
                'image' => 'https://images.unsplash.com/photo-1654713803623-3d2b9d39f6b3?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8Y2hhbW9taWxlJTIwdGVhfGVufDB8fDB8fHww',
                'is_featured' => false,
                'is_popular' => false,
                'is_new' => true,
                'rating' => 4.6,
                'review_count' => 55,
                'calories' => 0,
                'preparation_time' => 5,
                'ingredients' => ['Bunga chamomile'],
                'customizations' => [],
            ],
        ];

        foreach ($menuItems as $item) {
            Menu::create($item);
        }
    }
}
