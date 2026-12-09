<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@electrostore.test'],
            [
                'name' => 'Admin ElectroStore',
                'password' => Hash::make('password'),
            ]
        );

        $categories = [
            ['category_name' => 'Televisi & Audio', 'description' => 'Smart TV, LED TV, Soundbar, dan Home Theater'],
            ['category_name' => 'Pendingin Ruangan (AC)', 'description' => 'AC Split, AC Inverter, dan Kipas Angin'],
            ['category_name' => 'Mesin Cuci & Kulkas', 'description' => 'Kulkas 1-2 Pintu, Mesin Cuci Top & Front Loading'],
            ['category_name' => 'Peralatan Dapur', 'description' => 'Rice Cooker, Blender, Microwave, dan Kompor Listrik'],
            ['category_name' => 'Aksesoris & Kelistrikan', 'description' => 'Stabilizer, Stop Kontak, Kabel HDMI, dan Bracket TV'],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[] = Category::create($cat);
        }

        $products = [
            ['category_id' => $categoryModels[0]->id, 'product_name' => 'Smart TV 43 Inch 4K UHD', 'brand' => 'Samsung', 'price' => 5499000, 'stock' => 12, 'description' => 'Crystal UHD 4K Smart TV dengan Tizen OS'],
            ['category_id' => $categoryModels[0]->id, 'product_name' => 'Soundbar 2.1ch Wireless Subwoofer', 'brand' => 'Sony', 'price' => 2850000, 'stock' => 8, 'description' => 'Audio jernih 320W dengan koneksi Bluetooth & HDMI ARC'],
            ['category_id' => $categoryModels[1]->id, 'product_name' => 'AC Split Inverter 1 PK', 'brand' => 'Daikin', 'price' => 4850000, 'stock' => 7, 'description' => 'Hemat listrik dengan teknologi Flash Inverter'],
            ['category_id' => $categoryModels[1]->id, 'product_name' => 'Kipas Angin Berdiri 16 Inch', 'brand' => 'Panasonic', 'price' => 425000, 'stock' => 25, 'description' => 'Motor bertenaga dengan 3 tingkat kecepatan'],
            ['category_id' => $categoryModels[2]->id, 'product_name' => 'Kulkas 2 Pintu Inverter 256L', 'brand' => 'LG', 'price' => 4690000, 'stock' => 6, 'description' => 'LinearCooling menjaga kesegaran makanan lebih lama'],
            ['category_id' => $categoryModels[2]->id, 'product_name' => 'Mesin Cuci Front Loading 8 Kg', 'brand' => 'Sharp', 'price' => 4290000, 'stock' => 4, 'description' => 'Dilengkapi fitur Steam Care & Eco Logic'],
            ['category_id' => $categoryModels[3]->id, 'product_name' => 'Digital Rice Cooker 1.8L', 'brand' => 'Philips', 'price' => 899000, 'stock' => 18, 'description' => 'Panci Bakuhanseki 5 lapis anti lengket'],
            ['category_id' => $categoryModels[3]->id, 'product_name' => 'Blender Kaca 1.5L', 'brand' => 'Miyako', 'price' => 365000, 'stock' => 20, 'description' => 'Pisau stainless steel tajam dengan motor tahan panas'],
            ['category_id' => $categoryModels[4]->id, 'product_name' => 'Stabilizer Listrik 1000VA', 'brand' => 'Matsunaga', 'price' => 550000, 'stock' => 15, 'description' => 'Menjaga kestabilan tegangan peralatan elektronik'],
            ['category_id' => $categoryModels[4]->id, 'product_name' => 'Bracket TV Swivel 32-55 Inch', 'brand' => 'North Bayou', 'price' => 275000, 'stock' => 3, 'description' => 'Bracket dinding kokoh fleksibel hingga 55 inch'],
        ];

        $productModels = [];
        foreach ($products as $prod) {
            $productModels[] = Product::create($prod);
        }

        $customers = [
            ['customer_name' => 'Budi Santoso', 'phone' => '081234567890', 'address' => 'Jl. Merdeka No. 45, Jakarta Selatan'],
            ['customer_name' => 'Siti Rahmawati', 'phone' => '082198765432', 'address' => 'Jl. Ahmad Yani No. 12, Bandung'],
            ['customer_name' => 'Andi Wijaya', 'phone' => '085211223344', 'address' => 'Jl. Diponegoro No. 88, Surabaya'],
            ['customer_name' => 'Dewi Lestari', 'phone' => '087855667788', 'address' => 'Jl. Sudirman No. 21, Yogyakarta'],
            ['customer_name' => 'Pelanggan Umum (Walk-in)', 'phone' => '-', 'address' => 'Transaksi Langsung di Toko'],
        ];

        $customerModels = [];
        foreach ($customers as $cust) {
            $customerModels[] = Customer::create($cust);
        }

        // Sample Sales
        $sale1 = Sale::create([
            'customer_id' => $customerModels[0]->id,
            'invoice_number' => 'INV-20261201-0001',
            'sale_date' => now()->subDays(5)->toDateString(),
            'total_price' => 5774000,
        ]);

        SaleDetail::create([
            'sale_id' => $sale1->id,
            'product_id' => $productModels[0]->id,
            'quantity' => 1,
            'price' => 5499000,
            'subtotal' => 5499000,
        ]);

        SaleDetail::create([
            'sale_id' => $sale1->id,
            'product_id' => $productModels[9]->id,
            'quantity' => 1,
            'price' => 275000,
            'subtotal' => 275000,
        ]);

        $sale2 = Sale::create([
            'customer_id' => $customerModels[1]->id,
            'invoice_number' => 'INV-20261204-0002',
            'sale_date' => now()->subDays(2)->toDateString(),
            'total_price' => 5749000,
        ]);

        SaleDetail::create([
            'sale_id' => $sale2->id,
            'product_id' => $productModels[2]->id,
            'quantity' => 1,
            'price' => 4850000,
            'subtotal' => 4850000,
        ]);

        SaleDetail::create([
            'sale_id' => $sale2->id,
            'product_id' => $productModels[6]->id,
            'quantity' => 1,
            'price' => 899000,
            'subtotal' => 899000,
        ]);

        $sale3 = Sale::create([
            'customer_id' => $customerModels[2]->id,
            'invoice_number' => 'INV-20261207-0003',
            'sale_date' => now()->toDateString(),
            'total_price' => 5055000,
        ]);

        SaleDetail::create([
            'sale_id' => $sale3->id,
            'product_id' => $productModels[4]->id,
            'quantity' => 1,
            'price' => 4690000,
            'subtotal' => 4690000,
        ]);

        SaleDetail::create([
            'sale_id' => $sale3->id,
            'product_id' => $productModels[7]->id,
            'quantity' => 1,
            'price' => 365000,
            'subtotal' => 365000,
        ]);
    }
}
