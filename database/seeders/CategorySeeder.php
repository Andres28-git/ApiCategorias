<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * Seeder para poblar la tabla categories con datos iniciales.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Tecnología', 'description' => 'Productos y servicios tecnológicos', 'is_active' => true],
            ['name' => 'Deportes', 'description' => 'Artículos y equipamiento deportivo', 'is_active' => true],
            ['name' => 'Hogar', 'description' => 'Productos para el hogar y decoración', 'is_active' => true],
            ['name' => 'Moda', 'description' => 'Ropa, calzado y accesorios', 'is_active' => true],
            ['name' => 'Salud', 'description' => 'Productos de salud y bienestar', 'is_active' => true],
            ['name' => 'Educación', 'description' => 'Material educativo y formación', 'is_active' => true],
            ['name' => 'Alimentación', 'description' => 'Productos alimenticios y bebidas', 'is_active' => true],
            ['name' => 'Entretenimiento', 'description' => 'Ocio, juegos y diversión', 'is_active' => true],
            ['name' => 'Automotriz', 'description' => 'Vehículos, repuestos y accesorios', 'is_active' => true],
            ['name' => 'Mascotas', 'description' => 'Productos y servicios para mascotas', 'is_active' => true],
            ['name' => 'Belleza', 'description' => 'Cosméticos y cuidado personal', 'is_active' => true],
            ['name' => 'Jardín', 'description' => 'Herramientas y productos de jardinería', 'is_active' => true],
            ['name' => 'Electrónica', 'description' => 'Dispositivos y componentes electrónicos', 'is_active' => false],
            ['name' => 'Viajes', 'description' => 'Turismo, equipaje y accesorios de viaje', 'is_active' => true],
            ['name' => 'Oficina', 'description' => 'Suministros y mobiliario de oficina', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
