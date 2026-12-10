<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Item;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_owner_can_register_and_public_registration_closes_afterward(): void
    {
        $this->post(route('register'), [
            'name' => 'Pemilik Bengkel',
            'email' => 'owner@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'owner@example.test', 'role' => 'owner']);

        $this->post(route('logout'));
        $this->get(route('register'))->assertRedirect(route('login'));
        $this->assertDatabaseCount('users', 1);
    }

    public function test_item_can_be_added_by_an_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('items.store'), [
            'code' => 'oli-01',
            'name' => 'Oli Mesin',
            'category' => 'part',
            'buy_price' => 40000,
            'sell_price' => 55000,
            'stock' => 5,
        ])->assertRedirect(route('items.index'));

        $this->assertDatabaseHas('items', [
            'code' => 'OLI-01',
            'name' => 'Oli Mesin',
            'stock' => 5,
        ]);
    }

    public function test_customer_can_be_created_with_a_motor_or_car_vehicle(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('customers.store'), [
            'name' => 'Siti',
            'phone' => '08123456789',
            'vehicle' => [
                'vehicle_type' => 'mobil',
                'plate_number' => ' b1234xyz ',
                'brand' => 'Honda',
                'model' => 'Brio',
            ],
        ])->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('vehicles', [
            'plate_number' => 'B1234XYZ',
            'vehicle_type' => 'mobil',
            'brand' => 'Honda',
            'model' => 'Brio',
        ]);
    }

    public function test_work_order_creation_records_invoice_and_deducts_part_stock(): void
    {
        $user = User::factory()->create();
        $customer = Customer::create(['name' => 'Siti', 'phone' => '08123456789']);
        $vehicle = Vehicle::create([
            'customer_id' => $customer->id,
            'plate_number' => 'B1234XYZ',
            'vehicle_type' => 'motor',
            'brand' => 'Honda',
            'model' => 'Beat',
        ]);
        $item = Item::create([
            'name' => 'Oli Mesin',
            'category' => 'part',
            'buy_price' => 40000,
            'sell_price' => 55000,
            'stock' => 2,
        ]);

        $this->actingAs($user)->post(route('work-orders.store'), [
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'odometer' => 12000,
            'complaint' => 'Ganti oli',
            'items' => [['item_id' => $item->id, 'qty' => 2]],
        ])->assertRedirect();

        $this->assertDatabaseCount('work_orders', 1);
        $this->assertDatabaseHas('work_orders', [
            'vehicle_id' => $vehicle->id,
            'mechanic_id' => $user->id,
            'total_price' => 110000,
            'status' => 'antre',
        ]);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'stock' => 0]);

        $workOrder = WorkOrder::query()->firstOrFail();
        $this->get(route('work-orders.show', $workOrder))->assertOk();
        $this->get(route('work-orders.receipt', $workOrder))->assertOk();
        $this->patch(route('work-orders.status', $workOrder), ['status' => 'proses'])
            ->assertRedirect();
        $this->patch(route('work-orders.payment', $workOrder), ['is_paid' => 1])
            ->assertRedirect();
        $this->assertDatabaseHas('work_orders', [
            'id' => $workOrder->id,
            'status' => 'proses',
            'is_paid' => 1,
        ]);
    }

    public function test_work_order_with_insufficient_stock_is_rejected_without_partial_changes(): void
    {
        $user = User::factory()->create();
        $customer = Customer::create(['name' => 'Siti']);
        $vehicle = Vehicle::create([
            'customer_id' => $customer->id,
            'plate_number' => 'B1234XYZ',
            'vehicle_type' => 'motor',
            'brand' => 'Honda',
            'model' => 'Beat',
        ]);
        $item = Item::create([
            'name' => 'Oli Mesin',
            'category' => 'part',
            'sell_price' => 55000,
            'stock' => 1,
        ]);

        $this->actingAs($user)
            ->from(route('work-orders.create'))
            ->post(route('work-orders.store'), [
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'items' => [['item_id' => $item->id, 'qty' => 2]],
            ])
            ->assertRedirect(route('work-orders.create'))
            ->assertSessionHasErrors('items');

        $this->assertDatabaseCount('work_orders', 0);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'stock' => 1]);
    }

    public function test_role_access_control_restricts_reports_and_delete_to_owner_or_admin(): void
    {
        $mekanik = User::factory()->create(['role' => 'mekanik']);
        $admin = User::factory()->create(['role' => 'admin']);
        $item = Item::create([
            'name' => 'Busi',
            'category' => 'part',
            'sell_price' => 20000,
            'stock' => 5,
        ]);

        $this->actingAs($mekanik)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($mekanik)->delete(route('items.destroy', $item))->assertForbidden();

        $this->actingAs($admin)->get(route('reports.index'))->assertOk();
        $this->actingAs($admin)->delete(route('items.destroy', $item))->assertRedirect(route('items.index'));
    }

    public function test_workshop_pages_render_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->get(route('items.index'))->assertOk();
        $this->get(route('items.create'))->assertOk();
        $this->get(route('customers.index'))->assertOk();
        $this->get(route('customers.create'))->assertOk();
        $this->get(route('work-orders.index'))->assertOk();
        $this->get(route('work-orders.create'))->assertOk();
        $this->get(route('profile.edit'))->assertOk();
    }
}
