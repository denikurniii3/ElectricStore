<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElectroStoreTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create([
            'email' => 'admin@electrostore.test',
        ]);

        $this->actingAs($admin);

        return $admin;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/categories')->assertRedirect('/login');
        $this->get('/products')->assertRedirect('/login');
        $this->get('/customers')->assertRedirect('/login');
        $this->get('/sales')->assertRedirect('/login');
        $this->get('/sale-details')->assertRedirect('/login');
        $this->get('/reports/sales')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_logout(): void
    {
        User::factory()->create([
            'email' => 'admin@electrostore.test',
            'password' => bcrypt('password'),
        ]);

        $this->post('/login', [
            'email' => 'admin@electrostore.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin@electrostore.test',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertOk()->assertSee('ElectroStore');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_category_product_and_customer_crud(): void
    {
        $this->actingAsAdmin();

        // Category CRUD
        $this->post('/categories', [
            'category_name' => 'Televisi',
            'description' => 'TV LED & Smart TV',
        ])->assertRedirect('/categories');

        $category = Category::firstOrFail();
        $this->get('/categories')->assertOk()->assertSee('Televisi');
        $this->get("/categories/{$category->id}")->assertOk()->assertSee('Televisi');
        $this->put("/categories/{$category->id}", [
            'category_name' => 'Televisi & Audio',
            'description' => 'Updated',
        ])->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['category_name' => 'Televisi & Audio']);

        // Product CRUD
        $this->post('/products', [
            'category_id' => $category->id,
            'product_name' => 'Smart TV 43',
            'brand' => 'Samsung',
            'price' => 5000000,
            'stock' => 10,
            'description' => '4K UHD',
        ])->assertRedirect('/products');

        $product = Product::firstOrFail();
        $this->get('/products')->assertOk()->assertSee('Smart TV 43');
        $this->put("/products/{$product->id}", [
            'category_id' => $category->id,
            'product_name' => 'Smart TV 43 Inch',
            'brand' => 'Samsung',
            'price' => 5200000,
            'stock' => 12,
        ])->assertRedirect('/products');
        $this->assertDatabaseHas('products', ['product_name' => 'Smart TV 43 Inch', 'stock' => 12]);

        // Customer CRUD
        $this->post('/customers', [
            'customer_name' => 'Budi Santoso',
            'phone' => '08123456789',
            'address' => 'Jakarta',
        ])->assertRedirect('/customers');

        $customer = Customer::firstOrFail();
        $this->get('/customers')->assertOk()->assertSee('Budi Santoso');
        $this->put("/customers/{$customer->id}", [
            'customer_name' => 'Budi S.',
            'phone' => '08123456789',
            'address' => 'Bandung',
        ])->assertRedirect('/customers');
        $this->assertDatabaseHas('customers', ['customer_name' => 'Budi S.', 'address' => 'Bandung']);
    }

    public function test_sale_creation_updates_stock_and_calculates_total(): void
    {
        $this->actingAsAdmin();

        $category = Category::create(['category_name' => 'Elektronik']);
        $product = Product::create([
            'category_id' => $category->id,
            'product_name' => 'Kipas Angin',
            'brand' => 'Panasonic',
            'price' => 400000,
            'stock' => 5,
        ]);
        $customer = Customer::create([
            'customer_name' => 'Andi',
            'phone' => '0811111111',
        ]);

        // Render create & edit pages to ensure zero Blade syntax errors
        $this->get('/sales/create')->assertOk()->assertSee('Buat Transaksi Penjualan');

        // Attempt exceeding stock
        $this->post('/sales', [
            'customer_id' => $customer->id,
            'sale_date' => '2026-12-07',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 10],
            ],
        ])->assertSessionHasErrors('items');

        $this->assertEquals(5, $product->fresh()->stock);

        // Valid sale
        $response = $this->post('/sales', [
            'customer_id' => $customer->id,
            'sale_date' => '2026-12-07',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3],
            ],
        ]);

        $sale = Sale::firstOrFail();
        $response->assertRedirect("/sales/{$sale->id}");
        $this->assertEquals(1200000, (float) $sale->total_price);
        $this->assertEquals(2, $product->fresh()->stock);

        // Render show & edit pages and test update
        $this->get("/sales/{$sale->id}")->assertOk()->assertSee($sale->invoice_number);
        $this->get("/sales/{$sale->id}/edit")->assertOk()->assertSee($sale->invoice_number);
        $this->put("/sales/{$sale->id}", [
            'customer_id' => $customer->id,
            'sale_date' => '2026-12-07',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ])->assertRedirect("/sales/{$sale->id}");
        $this->assertEquals(800000, (float) $sale->fresh()->total_price);
        $this->assertEquals(3, $product->fresh()->stock);

        // Delete sale restores stock
        $this->delete("/sales/{$sale->id}")->assertRedirect('/sales');
        $this->assertEquals(5, $product->fresh()->stock);
        $this->assertDatabaseCount('sales', 0);
    }

    public function test_sale_detail_crud_syncs_stock_and_sale_total(): void
    {
        $this->actingAsAdmin();

        $category = Category::create(['category_name' => 'Dapur']);
        $product = Product::create([
            'category_id' => $category->id,
            'product_name' => 'Rice Cooker',
            'brand' => 'Philips',
            'price' => 500000,
            'stock' => 10,
        ]);
        $customer = Customer::create([
            'customer_name' => 'Siti',
            'phone' => '0822222222',
        ]);
        $sale = Sale::create([
            'customer_id' => $customer->id,
            'invoice_number' => 'INV-20261207-0001',
            'sale_date' => '2026-12-07',
            'total_price' => 0,
        ]);

        // Render create page
        $this->get('/sale-details/create')->assertOk()->assertSee('Tambah Detail Penjualan');

        // Add detail
        $this->post('/sale-details', [
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect('/sale-details');

        $detail = SaleDetail::firstOrFail();
        $this->assertEquals(8, $product->fresh()->stock);
        $this->assertEquals(1000000, (float) $sale->fresh()->total_price);

        $this->get("/sale-details/{$detail->id}")->assertOk();
        $this->get("/sale-details/{$detail->id}/edit")->assertOk()->assertSee('Edit Detail Penjualan');

        // Update detail
        $this->put("/sale-details/{$detail->id}", [
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => 4,
        ])->assertRedirect('/sale-details');

        $this->assertEquals(6, $product->fresh()->stock);
        $this->assertEquals(2000000, (float) $sale->fresh()->total_price);

        // Delete detail
        $this->delete("/sale-details/{$detail->id}")->assertRedirect('/sale-details');
        $this->assertEquals(10, $product->fresh()->stock);
        $this->assertEquals(0, (float) $sale->fresh()->total_price);
    }

    public function test_sales_report_displays_filtered_transactions(): void
    {
        $this->actingAsAdmin();

        $customer = Customer::create([
            'customer_name' => 'Dewi',
            'phone' => '0833333333',
        ]);

        Sale::create([
            'customer_id' => $customer->id,
            'invoice_number' => 'INV-20261207-0099',
            'sale_date' => '2026-12-07',
            'total_price' => 750000,
        ]);

        $this->get('/reports/sales?start_date=2026-12-01&end_date=2026-12-31')
            ->assertOk()
            ->assertSee('INV-20261207-0099')
            ->assertSee('750.000');
    }
}
