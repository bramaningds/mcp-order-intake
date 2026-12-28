<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_admin_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_authenticated_user_can_open_admin_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertOk();
        $this->actingAs($user)->get('/admin/products')->assertOk();
        $this->actingAs($user)->get('/admin/products/create')->assertOk();
        $this->actingAs($user)->get('/admin/customers')->assertOk();
        $this->actingAs($user)->get('/admin/customers/create')->assertOk();
        $this->actingAs($user)->get('/admin/orders')->assertOk();
    }

    public function test_product_can_be_created_from_the_admin_panel(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Kopi Arabika',
                'price' => 25000,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'name' => 'Kopi Arabika',
            'price' => 25000,
        ]);
    }

    public function test_order_pages_are_viewable_and_not_editable(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create(['name' => 'Budi Santoso']);
        $product = Product::factory()->create(['name' => 'Kopi Arabika', 'price' => 25000]);
        $order = Order::factory()->create([
            'customer_id' => $customer->id,
            'total' => 50000,
            'notes' => 'Tanpa gula, bungkus terpisah',
            'ordered_at' => now(),
        ]);
        $item = OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 25000,
            'subtotal' => 50000,
        ]);

        $this->actingAs($user)
            ->get("/admin/orders/{$order->id}")
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Tanpa gula, bungkus terpisah');

        $this->actingAs($user)
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee('Tanpa gula, bungkus terpisah');

        $this->actingAs($user)->get('/admin/orders/create')->assertNotFound();
        $this->actingAs($user)->get("/admin/orders/{$order->id}/edit")->assertNotFound();

        Livewire::test(ItemsRelationManager::class, [
            'ownerRecord' => $order,
            'pageClass' => ViewOrder::class,
        ])
            ->assertCanSeeTableRecords([$item])
            ->assertTableActionDoesNotExist('edit')
            ->assertTableActionDoesNotExist('delete');
    }
}
