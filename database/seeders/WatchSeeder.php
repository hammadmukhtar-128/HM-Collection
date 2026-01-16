<?php

namespace Database\Seeders;

use App\Models\Watch;
use Illuminate\Database\Seeder;

class WatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $watches = [
            [
                'name' => 'Classic Elegance',
                'brand' => 'Rolex',
                'price' => 5999.99,
                'description' => 'A timeless piece that combines elegance with precision. Perfect for any occasion with its sophisticated design and superior craftsmanship.',
                'image' => 'img1.jpg',
            ],
            [
                'name' => 'Sport Master',
                'brand' => 'Omega',
                'price' => 4599.99,
                'description' => 'Designed for the active lifestyle, featuring advanced water resistance and durability. Ideal for sports enthusiasts and adventurers.',
                'image' => 'img2.jpg',
            ],
            [
                'name' => 'Luxury Heritage',
                'brand' => 'Tag Heuer',
                'price' => 3299.99,
                'description' => 'Heritage-inspired design with modern technology and exceptional craftsmanship. A perfect blend of tradition and innovation.',
                'image' => 'img3.jpg',
            ],
            [
                'name' => 'Executive Timepiece',
                'brand' => 'Seiko',
                'price' => 1899.99,
                'description' => 'Professional timepiece for the modern executive, combining style and functionality. Perfect for business meetings and formal events.',
                'image' => 'img4.jpg',
            ],
            [
                'name' => 'Vintage Classic',
                'brand' => 'Citizen',
                'price' => 1499.99,
                'description' => 'Vintage-inspired design with contemporary features and eco-friendly technology. A sustainable choice for watch enthusiasts.',
                'image' => 'img5.jpg',
            ],
            [
                'name' => 'Premium Diver',
                'brand' => 'Omega',
                'price' => 5299.99,
                'description' => 'Professional diving watch with exceptional water resistance and precision. Built for underwater adventures and marine exploration.',
                'image' => 'img7.jpg',
            ],
            [
                'name' => 'Modern Chronograph',
                'brand' => 'Tag Heuer',
                'price' => 3899.99,
                'description' => 'Contemporary chronograph with advanced features and sleek design. Perfect for timing events and measuring performance.',
                'image' => 'img8.jpg',
            ],
            [
                'name' => 'Luxury Classic',
                'brand' => 'Rolex',
                'price' => 6499.99,
                'description' => 'Exquisite luxury timepiece with premium materials and exceptional attention to detail. A statement of refined taste and elegance.',
                'image' => 'img9.jpg',
            ],
            [
                'name' => 'Business Professional',
                'brand' => 'Seiko',
                'price' => 2199.99,
                'description' => 'Sleek business watch designed for professionals who value precision and style. Perfect companion for corporate success.',
                'image' => 'img10.jpg',
            ],
            [
                'name' => 'Sport Chrono',
                'brand' => 'Citizen',
                'price' => 1799.99,
                'description' => 'Sporty chronograph with advanced features for active individuals. Combines functionality with a dynamic design aesthetic.',
                'image' => 'img11.jpg',
            ],
            [
                'name' => 'Elegant Precision',
                'brand' => 'Rolex',
                'price' => 5799.99,
                'description' => 'Exquisite craftsmanship meets precision engineering. A sophisticated timepiece that makes a bold statement of luxury.',
                'image' => 'img12.jpg',
            ],
            [
                'name' => 'Ocean Explorer',
                'brand' => 'Omega',
                'price' => 4999.99,
                'description' => 'Dive watch engineered for the depths. Features superior water resistance and a robust design for ocean adventures.',
                'image' => 'img13.jpg',
            ],
            [
                'name' => 'Racing Heritage',
                'brand' => 'Tag Heuer',
                'price' => 3499.99,
                'description' => 'Inspired by racing excellence, this timepiece captures the spirit of speed and precision. Perfect for motorsport enthusiasts.',
                'image' => 'img14.jpg',
            ],
            [
                'name' => 'Solar Power Classic',
                'brand' => 'Citizen',
                'price' => 1699.99,
                'description' => 'Eco-Drive technology powered by light. Never needs a battery change while maintaining exceptional accuracy and reliability.',
                'image' => 'img15.jpg',
            ],
            [
                'name' => 'Professional Diver',
                'brand' => 'Seiko',
                'price' => 2499.99,
                'description' => 'Professional-grade diving watch with exceptional build quality. Designed for serious divers and water sports enthusiasts.',
                'image' => 'img16.jpg',
            ],
            [
                'name' => 'Luxury Submariner',
                'brand' => 'Rolex',
                'price' => 6999.99,
                'description' => 'Iconic submariner design with premium materials. The ultimate symbol of luxury diving watches with unmatched quality.',
                'image' => 'img17.jpg',
            ],
            [
                'name' => 'Speedmaster Classic',
                'brand' => 'Omega',
                'price' => 4899.99,
                'description' => 'Legendary speedmaster design with chronograph functionality. A piece of horological history on your wrist.',
                'image' => 'img18.jpg',
            ],
            [
                'name' => 'Carrera Elegance',
                'brand' => 'Tag Heuer',
                'price' => 3699.99,
                'description' => 'Elegant Carrera collection timepiece with sophisticated design. Perfect for those who appreciate timeless style.',
                'image' => 'img19.jpg',
            ],
            [
                'name' => 'Presage Collection',
                'brand' => 'Seiko',
                'price' => 2299.99,
                'description' => 'Japanese craftsmanship meets modern design. A beautiful timepiece that showcases Seiko\'s heritage of precision.',
                'image' => 'img20.jpg',
            ],
            [
                'name' => 'Eco-Drive Pro',
                'brand' => 'Citizen',
                'price' => 1999.99,
                'description' => 'Advanced Eco-Drive technology with professional features. Sustainable luxury that never compromises on performance.',
                'image' => 'img21.jpg',
            ],
            [
                'name' => 'GMT Master',
                'brand' => 'Rolex',
                'price' => 6299.99,
                'description' => 'Dual timezone functionality for frequent travelers. A sophisticated watch for the modern globetrotter.',
                'image' => 'img22.jpg',
            ],
            [
                'name' => 'Seamaster Professional',
                'brand' => 'Omega',
                'price' => 5099.99,
                'description' => 'Professional seamaster with superior water resistance. Built for those who demand the best in maritime timekeeping.',
                'image' => 'img23.jpg',
            ],
            [
                'name' => 'Formula 1 Collection',
                'brand' => 'Tag Heuer',
                'price' => 3199.99,
                'description' => 'Inspired by Formula 1 racing, this watch embodies speed and precision. For those who live life in the fast lane.',
                'image' => 'img24.jpg',
            ],
            [
                'name' => 'Grand Seiko',
                'brand' => 'Seiko',
                'price' => 2799.99,
                'description' => 'Grand Seiko excellence in a refined package. Showcasing Japanese watchmaking at its finest with meticulous attention to detail.',
                'image' => 'img25.jpg',
            ],
            [
                'name' => 'Promaster Diver',
                'brand' => 'Citizen',
                'price' => 1899.99,
                'description' => 'Professional diving watch with exceptional durability. Engineered for serious underwater exploration and adventure.',
                'image' => 'img26.jpg',
            ],
            [
                'name' => 'Daytona Chronograph',
                'brand' => 'Rolex',
                'price' => 7499.99,
                'description' => 'Ultimate chronograph precision with iconic design. The pinnacle of racing-inspired timepieces for discerning collectors.',
                'image' => 'img27.jpg',
            ],
        ];

        // Clear existing watches (avoid truncate due to foreign keys)
        Watch::query()->delete();

        foreach ($watches as $watch) {
            Watch::create($watch);
        }
    }
}