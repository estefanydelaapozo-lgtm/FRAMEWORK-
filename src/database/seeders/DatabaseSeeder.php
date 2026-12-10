<?php
namespace Database\Seeders;
use App\Models\{Product, User};

class DatabaseSeeder extends \Illuminate\Database\Seeder {
    public function run(): void {
        foreach (['cliente', 'bodega', 'admin'] as $rol) {
            User::firstOrCreate(['email' => "$rol@demo.com"], ['name' => ucfirst($rol), 'password' => 'password', 'role' => $rol]);
        }
        foreach ([['Cumandá', 'Juan León Mera', 12.5, 10], ['Don Quijote de la Mancha', 'Miguel de Cervantes', 22, 8],
            ['María', 'Jorge Isaacs', 10, 12], ['A la Costa', 'Luis A. Martínez', 11, 6],
            ['La Emancipada', 'Miguel Riofrío', 9, 15], ['Orgullo y prejuicio', 'Jane Austen', 14, 3]] as [$n, $a, $p, $s]) {
            Product::firstOrCreate(['nombre' => $n], ['autor' => $a, 'precio' => $p, 'stock' => $s]);
        }
    }
}
