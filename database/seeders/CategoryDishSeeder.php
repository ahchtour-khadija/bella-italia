<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryDishSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pasta',
                'description' => 'Traditional Italian pasta dishes.',
            ],
            [
                'name' => 'Pizza',
                'description' => 'Wood-fired Italian pizzas.',
            ],
            [
                'name' => 'Starters',
                'description' => 'Delicious appetizers to begin your meal.',
            ],
            [
                'name' => 'Desserts',
                'description' => 'Sweet Italian classics.',
            ],
            [
                'name' => 'Drinks',
                'description' => 'Refreshing beverages and wines.',
            ],
        ];

        $createdCategories = [];

        foreach ($categories as $categoryData) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($categoryData['name'])],
                [
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'],
                    'is_active' => true,
                ]
            );

            $createdCategories[$category->name] = $category;
        }

        $dishes = [
            [
                'category' => 'Pasta',
                'name' => 'Spaghetti Carbonara',
                'description' => 'Creamy pasta with pancetta, parmesan, and black pepper.',
                'price' => 12.90,
                'image' => 'sample-dishes/carbonara.jfif',
                'is_featured' => true,
            ],
            [
                'category' => 'Pasta',
                'name' => 'Penne Arrabbiata',
                'description' => 'Spicy tomato sauce with garlic and chili.',
                'price' => 10.50,
                'image' => 'sample-dishes/arrabbiata.jfif',
                'is_featured' => true,
            ],
            [
                'category' => 'Pizza',
                'name' => 'Margherita Pizza',
                'description' => 'Classic pizza with tomato, mozzarella, and basil.',
                'price' => 11.00,
                'image' => 'sample-dishes/margherita.jfif',
                'is_featured' => true,
            ],
            [
                'category' => 'Pizza',
                'name' => 'Pepperoni Pizza',
                'description' => 'Cheesy pizza topped with spicy pepperoni.',
                'price' => 13.50,
                'image' => 'sample-dishes/pepperoni.jfif',
                'is_featured' => false,
            ],
            [
                'category' => 'Starters',
                'name' => 'Bruschetta',
                'description' => 'Toasted bread with tomatoes, garlic, and olive oil.',
                'price' => 7.50,
                'image' => 'sample-dishes/bruschetta.jfif',
                'is_featured' => false,
            ],
            [
                'category' => 'Desserts',
                'name' => 'Tiramisu',
                'description' => 'Layers of coffee-soaked ladyfingers and mascarpone cream.',
                'price' => 6.90,
                'image' => 'sample-dishes/tiramisu.jfif',
                'is_featured' => true,
            ],
            [
                'category' => 'Desserts',
                'name' => 'Panna Cotta',
                'description' => 'Silky vanilla cream dessert with berry sauce.',
                'price' => 6.50,
                'image' => 'sample-dishes/pannacotta.jfif',
                'is_featured' => false,
            ],
            [
                'category' => 'Drinks',
                'name' => 'Italian Lemonade',
                'description' => 'Fresh and citrusy homemade lemonade.',
                'price' => 4.00,
                'image' => 'sample-dishes/lemonade.jfif',
                'is_featured' => false,
            ],
        ];

        foreach ($dishes as $dishData) {
            Dish::updateOrCreate(
                ['slug' => Str::slug($dishData['name'])],
                [
                    'category_id' => $createdCategories[$dishData['category']]->id,
                    'name' => $dishData['name'],
                    'description' => $dishData['description'],
                    'price' => $dishData['price'],
                    'image' => $dishData['image'],
                    'is_featured' => $dishData['is_featured'],
                    'is_available' => true,
                ]
            );
        }
    }
}
