<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Employee;
use App\Models\Store;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@jumbo.nl',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create test customer
        User::create([
            'name' => 'Jan Bakker',
            'email' => 'jan@example.nl',
            'password' => Hash::make('welkom123'),
            'role' => 'customer',
            'phone' => '06-12345678',
            'address' => 'Bakkerstraat 1',
            'postal_code' => '1234 AB',
            'city' => 'Amsterdam',
        ]);

        // Create employee
        Employee::create([
            'name' => 'Bakkerij Medewerker',
            'username' => 'medewerker',
            'password' => Hash::make('bakkerij'),
            'role' => 'employee',
        ]);

        // Create stores
        Store::create([
            'name' => 'Jumbo Amsterdam Centrum',
            'address' => 'Damstraat 1',
            'city' => 'Amsterdam',
            'postal_code' => '1012 JL',
            'phone' => '020-1234567',
            'is_active' => true,
        ]);

        Store::create([
            'name' => 'Jumbo Rotterdam Zuid',
            'address' => 'Zuidplein 100',
            'city' => 'Rotterdam',
            'postal_code' => '3083 CW',
            'phone' => '010-7654321',
            'is_active' => true,
        ]);

        Store::create([
            'name' => 'Jumbo Utrecht Centrum',
            'address' => 'Vredenburg 40',
            'city' => 'Utrecht',
            'postal_code' => '3511 BD',
            'phone' => '030-2345678',
            'is_active' => true,
        ]);

        // Create categories
        $brood = Category::create(['name' => 'Brood', 'description' => 'Vers gebakken brood']);
        $gebak = Category::create(['name' => 'Gebak', 'description' => 'Heerlijke gebakjes']);
        $koek = Category::create(['name' => 'Koeken', 'description' => 'Zoete koeken']);

        // Create products
        Product::create([
            'name' => 'Volkoren Brood',
            'description' => 'Gezond volkorenbrood, vers gebakken',
            'price' => 2.49,
            'category_id' => $brood->id,
            'available' => true,
        ]);

        Product::create([
            'name' => 'Brood met zaden',
            'description' => 'Lekker brood met zonnebloemzaden en sesamzaden',
            'price' => 2.79,
            'category_id' => $brood->id,
            'available' => true,
        ]);

        Product::create([
            'name' => 'Croissant',
            'description' => 'Krokante Franse croissant met boter',
            'price' => 1.29,
            'category_id' => $gebak->id,
            'available' => true,
        ]);

        Product::create([
            'name' => 'Roomsoes',
            'description' => 'Gevuld met verse slagroom',
            'price' => 1.99,
            'category_id' => $gebak->id,
            'available' => true,
        ]);

        Product::create([
            'name' => 'Stroopwafel',
            'description' => 'Echte Goudse stroopwafel',
            'price' => 0.89,
            'category_id' => $koek->id,
            'available' => true,
        ]);

        Product::create([
            'name' => 'Appeltaart',
            'description' => 'Huisgemaakte appeltaart met slagroom',
            'price' => 12.95,
            'category_id' => $gebak->id,
            'available' => true,
        ]);

        Product::create([
            'name' => 'Wit Brood',
            'description' => 'Klassiek wit brood',
            'price' => 1.99,
            'category_id' => $brood->id,
            'available' => true,
        ]);
    }
}
