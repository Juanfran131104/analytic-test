<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@tienda.test',
            'password' => Hash::make('password'),
            'address' => 'Calle Principal 1',
            'is_admin' => true,
        ]);

        Product::insert([
            ['name' => 'Teclado Mecánico RGB', 'description' => 'Switches táctiles y retroiluminación.', 'category' => 'Periféricos', 'price' => 79.99, 'stock' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Monitor 27" 144Hz', 'description' => 'Panel IPS QHD de baja latencia.', 'category' => 'Monitores', 'price' => 249.00, 'stock' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ratón Inalámbrico Pro', 'description' => 'Sensor óptico de alta precisión y batería de 70h.', 'category' => 'Periféricos', 'price' => 59.50, 'stock' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Auriculares Estudio', 'description' => 'Sonido neutro para edición y gaming.', 'category' => 'Audio', 'price' => 119.00, 'stock' => 12, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}