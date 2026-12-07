<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'title' => 'Pokémon Booster Pack Premium',
                'description' => 'Paket kartu Pokémon pilihan untuk menambah koleksi dan mendapatkan kartu dengan karakter menarik.',
                'image' => 'project1.jpg',
                'price' => 35000,
                'stock' => 12,
            ],
            [
                'title' => 'Pokémon Trading Card Collection',
                'description' => 'Koleksi kartu Pokémon dengan desain ilustrasi khas yang cocok untuk penggemar dan kolektor.',
                'image' => 'project2.jpg',
                'price' => 45000,
                'stock' => 8,
            ],
            [
                'title' => 'Pokémon Special Card Pack',
                'description' => 'Pilihan kartu spesial Pokémon untuk melengkapi koleksi kartu dan menambah variasi koleksi pribadi.',
                'image' => 'project3.jpg',
                'price' => 55000,
                'stock' => 15,
            ],
            [
                'title' => 'Pokémon Collector Edition',
                'description' => 'Produk kartu koleksi dengan tampilan menarik yang cocok dijadikan koleksi maupun hadiah.',
                'image' => 'project4.jpg',
                'price' => 65000,
                'stock' => 6,
            ],
            [
                'title' => 'Pokémon Rare Card Collection',
                'description' => 'Koleksi kartu Pokémon pilihan bagi penggemar yang ingin memperluas variasi kartu miliknya.',
                'image' => 'project5.jpg',
                'price' => 75000,
                'stock' => 10,
            ],
            [
                'title' => 'Pokémon Battle Card Pack',
                'description' => 'Paket kartu bertema pertarungan Pokémon yang dapat digunakan untuk melengkapi koleksi permainan kartu.',
                'image' => 'project6.jpg',
                'price' => 85000,
                'stock' => 5,
            ],
            [
                'title' => 'Pokémon Ultimate Collection',
                'description' => 'Pilihan koleksi Pokémon untuk penggemar yang menyukai berbagai ilustrasi dan desain kartu.',
                'image' => 'project7.jpg',
                'price' => 95000,
                'stock' => 18,
            ],
            [
                'title' => 'Pokémon Limited Card Pack',
                'description' => 'Paket koleksi dengan tampilan eksklusif untuk menambah variasi dan nilai koleksi kartu Pokémon.',
                'image' => 'project8.jpg',
                'price' => 110000,
                'stock' => 7,
            ],
            [
                'title' => 'Pokémon Special Collector Pack',
                'description' => 'Paket pilihan untuk kolektor yang ingin melengkapi koleksi dengan produk kartu Pokémon yang menarik.',
                'image' => 'project9.jpg',
                'price' => 125000,
                'stock' => 9,
            ],
            [
                'title' => 'Pokémon Deluxe Collection Pack',
                'description' => 'Koleksi Pokémon dengan pilihan produk menarik yang cocok untuk penggemar maupun kolektor berpengalaman.',
                'image' => 'project10.jpg',
                'price' => 150000,
                'stock' => 4,
            ],
        ];

        foreach ($products as $product) {
            Project::updateOrCreate(
                [
                    'kategori' => 'pokemon',
                    'image' => $product['image'],
                ],
                [
                    'title' => $product['title'],
                    'description' => $product['description'],
                    'teknologi' => 'Pokémon TCG',
                    'status' => 'Selesai',
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                ]
            );
        }
    }
}