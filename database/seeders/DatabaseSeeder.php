<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Companies\Models\Company;
use App\Modules\Customers\Models\Customer;
use App\Modules\Products\Models\Product;
use App\Modules\Suppliers\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->delete();
        Product::query()->delete();
        Supplier::query()->delete();
        Customer::query()->delete();
        Company::query()->delete();

        User::query()->create([
            'name' => 'David Gomes Marques',
            'email' => 'davidtherion412294@gmail.com',
            'password' => '123456',
            'email_verified_at' => now(),
        ]);

        User::factory(9)->create([
            'password' => '123456',
        ]);

        $companyNames = [
            'Pichau Informática',
            'Terabyte Shop',
            'Kabum Tech',
            'InfoVarejo Brasil',
            'Byte Center',
            'Mega Hardware',
            'Prime Informática',
            'Digital Parts',
            'SSD & Cia',
            'Smart Componentes',
        ];

        $companies = collect($companyNames)->map(function (string $name, int $index): Company {
            return Company::query()->create([
                'name' => $name,
                'document' => str_pad((string) (10000000000000 + $index), 14, '0', STR_PAD_LEFT),
                'email' => Str::slug($name).'@empresa.com.br',
                'phone' => sprintf('(31) 9%08d', 10000000 + $index),
                'status' => 'active',
            ]);
        });

        $supplierNames = [
            'Distribuidora Pichau',
            'Fábrica de Pendrives Pro',
            'HD Storage Solutions',
            'CPU Core Imports',
            'Memória Flash Brasil',
            'Storage Express',
            'Silicon Components',
            'Tech Fornecimentos',
            'Power Chips',
            'Data Drive Atacado',
        ];

        $suppliers = collect($supplierNames)->map(function (string $name, int $index) use ($companies): Supplier {
            return Supplier::query()->create([
                'company_id' => $companies[$index]->id,
                'name' => $name,
                'document' => str_pad((string) (20000000000000 + $index), 14, '0', STR_PAD_LEFT),
                'email' => Str::slug($name).'@fornecedor.com.br',
                'phone' => sprintf('(31) 8%08d', 20000000 + $index),
                'status' => 'active',
            ]);
        });

        for ($index = 0; $index < 10; $index++) {
            Customer::query()->create([
                'company_id' => $companies[$index]->id,
                'name' => fake()->name(),
                'document' => str_pad((string) (30000000000 + $index), 11, '0', STR_PAD_LEFT),
                'email' => fake()->unique()->safeEmail(),
                'phone' => sprintf('(31) 7%08d', 30000000 + $index),
                'status' => 'active',
            ]);
        }

        $productNames = [
            'Pendrive 64GB USB 3.2',
            'HD Externo 1TB USB 3.0',
            'Processador Ryzen 5 5600',
            'SSD NVMe 1TB Gen4',
            'Placa de Vídeo RTX 4060',
            'Memória RAM DDR4 16GB',
            'Placa-Mãe B550 ATX',
            'Fonte 650W 80 Plus',
            'Cooler Air Tower 120mm',
            'Gabinete Gamer Mid Tower',
        ];

        collect($productNames)->each(function (string $name, int $index) use ($companies, $suppliers): void {
            Product::query()->create([
                'company_id' => $companies[$index]->id,
                'supplier_id' => $suppliers[$index]->id,
                'name' => $name,
                'sku' => 'INF-'.strtoupper(Str::random(8)).'-'.($index + 1),
                'price' => fake()->randomFloat(2, 49.90, 8999.90),
                'status' => 'active',
            ]);
        });
    }
}
