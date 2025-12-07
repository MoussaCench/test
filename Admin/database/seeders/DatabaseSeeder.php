<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Producer;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProducerProfile;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer l'admin s'il n'existe pas
        $admin = User::firstOrCreate(
            ['email' => 'admin@senrecolte.com'],
            [
                'name' => 'Administrateur',
                'phone' => '+221771234567',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Créer les catégories
        $categories = [
            ['name' => 'Mil', 'slug' => 'mil', 'description' => 'Céréale nutritive riche en protéines', 'is_active' => true],
            ['name' => 'Maïs', 'slug' => 'mais', 'description' => 'Céréale polyvalente pour l\'alimentation', 'is_active' => true],
            ['name' => 'Arachides', 'slug' => 'arachides', 'description' => 'Légumineuse riche en protéines et lipides', 'is_active' => true],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[] = Category::firstOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // Supprimer l'ancienne table producers si elle existe (on utilise users maintenant)
        // Les producteurs seront des users avec role='producer'
        
        // Créer les producteurs avec leurs profils
        $producers = [
            [
                'user' => [
                    'name' => 'Ferme A',
                    'email' => 'fermea@example.com',
                    'phone' => '+221771234567',
                    'password' => Hash::make('password'),
                    'role' => 'producer',
                    'is_active' => true,
                ],
                'profile' => [
                    'company_name' => 'Ferme A',
                    'bio' => 'Ferme familiale spécialisée dans la culture du mil',
                    'address' => 'Thiès, Sénégal',
                    'city' => 'Thiès',
                    'country' => 'Sénégal',
                ],
            ],
            [
                'user' => [
                    'name' => 'Ferme B',
                    'email' => 'fermeb@example.com',
                    'phone' => '+221771234568',
                    'password' => Hash::make('password'),
                    'role' => 'producer',
                    'is_active' => true,
                ],
                'profile' => [
                    'company_name' => 'Ferme B',
                    'bio' => 'Producteur de maïs de qualité',
                    'address' => 'Kaolack, Sénégal',
                    'city' => 'Kaolack',
                    'country' => 'Sénégal',
                ],
            ],
            [
                'user' => [
                    'name' => 'Coop C',
                    'email' => 'coopc@example.com',
                    'phone' => '+221771234569',
                    'password' => Hash::make('password'),
                    'role' => 'producer',
                    'is_active' => true,
                ],
                'profile' => [
                    'company_name' => 'Coopérative C',
                    'bio' => 'Coopérative d\'arachides',
                    'address' => 'Dakar, Sénégal',
                    'city' => 'Dakar',
                    'country' => 'Sénégal',
                ],
            ],
        ];

        $producerUsers = [];
        foreach ($producers as $prod) {
            $user = User::firstOrCreate(
                ['email' => $prod['user']['email']],
                $prod['user']
            );
            
            if (!$user->producerProfile) {
                ProducerProfile::create(array_merge($prod['profile'], ['user_id' => $user->id]));
            }
            
            $producerUsers[] = $user;
        }

        // Créer les produits (15 produits)
        $products = [
            // Mil (5 produits)
            ['category' => 0, 'producer' => 0, 'name' => 'Mil Rouge Premium', 'slug' => 'mil-rouge-premium', 'description' => 'Mil rouge de qualité supérieure', 'price' => 1500, 'unit' => 'kg', 'stock' => 500, 'status' => 'published'],
            ['category' => 0, 'producer' => 0, 'name' => 'Mil Blanc', 'slug' => 'mil-blanc', 'description' => 'Mil blanc bio', 'price' => 1400, 'unit' => 'kg', 'stock' => 300, 'status' => 'published'],
            ['category' => 0, 'producer' => 0, 'name' => 'Mil en Sac 25kg', 'slug' => 'mil-sac-25kg', 'description' => 'Sac de mil de 25kg', 'price' => 35000, 'unit' => 'sac', 'stock' => 50, 'status' => 'published'],
            ['category' => 0, 'producer' => 0, 'name' => 'Mil Décortiqué', 'slug' => 'mil-decortique', 'description' => 'Mil décortiqué prêt à consommer', 'price' => 2000, 'unit' => 'kg', 'stock' => 200, 'status' => 'pending'],
            ['category' => 0, 'producer' => 0, 'name' => 'Farine de Mil', 'slug' => 'farine-mil', 'description' => 'Farine de mil fraîchement moulue', 'price' => 1800, 'unit' => 'kg', 'stock' => 150, 'status' => 'published'],
            
            // Maïs (5 produits)
            ['category' => 1, 'producer' => 1, 'name' => 'Maïs Jaune', 'slug' => 'mais-jaune', 'description' => 'Maïs jaune frais', 'price' => 1200, 'unit' => 'kg', 'stock' => 800, 'status' => 'published'],
            ['category' => 1, 'producer' => 1, 'name' => 'Maïs Blanc', 'slug' => 'mais-blanc', 'description' => 'Maïs blanc de qualité', 'price' => 1150, 'unit' => 'kg', 'stock' => 600, 'status' => 'published'],
            ['category' => 1, 'producer' => 1, 'name' => 'Maïs en Sac 50kg', 'slug' => 'mais-sac-50kg', 'description' => 'Sac de maïs de 50kg', 'price' => 55000, 'unit' => 'sac', 'stock' => 20, 'status' => 'published'],
            ['category' => 1, 'producer' => 1, 'name' => 'Maïs Popcorn', 'slug' => 'mais-popcorn', 'description' => 'Maïs spécial pour popcorn', 'price' => 1500, 'unit' => 'kg', 'stock' => 100, 'status' => 'pending'],
            ['category' => 1, 'producer' => 1, 'name' => 'Semoule de Maïs', 'slug' => 'semoule-mais', 'description' => 'Semoule de maïs fine', 'price' => 1300, 'unit' => 'kg', 'stock' => 250, 'status' => 'published'],
            
            // Arachides (5 produits)
            ['category' => 2, 'producer' => 2, 'name' => 'Arachides Décortiquées', 'slug' => 'arachides-decortiquees', 'description' => 'Arachides décortiquées', 'price' => 2500, 'unit' => 'kg', 'stock' => 400, 'status' => 'published'],
            ['category' => 2, 'producer' => 2, 'name' => 'Arachides en Coques', 'slug' => 'arachides-coques', 'description' => 'Arachides fraîches en coques', 'price' => 1800, 'unit' => 'kg', 'stock' => 350, 'status' => 'published'],
            ['category' => 2, 'producer' => 2, 'name' => 'Beurre d\'Arachide', 'slug' => 'beurre-arachide', 'description' => 'Beurre d\'arachide artisanal', 'price' => 3500, 'unit' => 'pot', 'stock' => 50, 'status' => 'published'],
            ['category' => 2, 'producer' => 2, 'name' => 'Huile d\'Arachide', 'slug' => 'huile-arachide', 'description' => 'Huile d\'arachide pressée à froid', 'price' => 4500, 'unit' => 'litre', 'stock' => 80, 'status' => 'pending'],
            ['category' => 2, 'producer' => 2, 'name' => 'Arachides Grillées', 'slug' => 'arachides-grillees', 'description' => 'Arachides grillées et salées', 'price' => 3000, 'unit' => 'kg', 'stock' => 120, 'status' => 'published'],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['slug' => $product['slug']],
                [
                'category_id' => $categoryModels[$product['category']]->id,
                'producer_id' => $producerUsers[$product['producer']]->id,
                'name' => $product['name'],
                'slug' => $product['slug'],
                'description' => $product['description'],
                'short_description' => substr($product['description'], 0, 100),
                'price' => $product['price'],
                'unit' => $product['unit'],
                'stock' => $product['stock'],
                'whatsapp_number' => $producerUsers[$product['producer']]->phone,
                'status' => $product['status'],
                'is_approved' => $product['status'] === 'published',
                'is_active' => true,
                ]
            );
        }

        // Créer des clients
        $clients = [];
        for ($i = 1; $i <= 5; $i++) {
            $clients[] = User::firstOrCreate(
                ['email' => "client$i@example.com"],
                [
                    'name' => "Client $i",
                    'phone' => "+22177123456$i",
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                    'is_active' => true,
                ]
            );
        }

        // Créer 10 commandes
        $orderStatuses = ['new', 'confirmed', 'preparing', 'delivered'];
        $paymentMethods = ['cod', 'mobile_money'];
        
        for ($i = 1; $i <= 10; $i++) {
            $client = $clients[array_rand($clients)];
            $status = $orderStatuses[array_rand($orderStatuses)];
            $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
            
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'client_id' => $client->id,
                'customer_name' => $client->name,
                'customer_email' => $client->email,
                'customer_phone' => $client->phone,
                'customer_address' => 'Adresse de livraison ' . $i,
                'shipping_address' => [
                    'address' => 'Adresse de livraison ' . $i,
                    'city' => 'Dakar',
                    'country' => 'Sénégal',
                ],
                'status' => $status,
                'total' => rand(5000, 50000),
                'total_amount' => rand(5000, 50000),
                'payment_method' => $paymentMethod,
                'notes' => $i % 2 === 0 ? 'Note de commande ' . $i : null,
            ]);

            // Ajouter 1-3 items par commande
            $numItems = rand(1, 3);
            $allProducts = Product::where('status', 'published')->get();
            
            for ($j = 0; $j < $numItems; $j++) {
                $product = $allProducts->random();
                $quantity = rand(1, 5);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $product->price * $quantity,
                ]);
            }
        }
    }
}
