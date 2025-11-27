<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get users and services
        $users = User::where('role', 0)->get(); // Get customers only
        $services = Service::all();

        // Create sample orders
        $this->createOrder($users[0], $services, 'Menunggu Konfirmasi', 'Jl. Sudirman No. 1', 'Jl. Sudirman No. 1');
        $this->createOrder($users[1], $services, 'Diproses', 'Jl. Thamrin No. 2', 'Jl. Thamrin No. 2');
        $this->createOrder($users[2], $services, 'Siap Diambil/Dikirim', 'Jl. Malioboro No. 3', 'Jl. Malioboro No. 3');
        $this->createOrder($users[0], $services, 'Selesai', 'Jl. Braga No. 4', 'Jl. Braga No. 4');
        $this->createOrder($users[1], $services, 'Dibatalkan', 'Jl. Asia Afrika No. 5', 'Jl. Asia Afrika No. 5');
    }

    private function createOrder($user, $services, $status, $pickupAddress, $deliveryAddress)
    {
        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => 0, // Will be calculated
            'pickup_address' => $pickupAddress,
            'delivery_address' => $deliveryAddress,
            'status' => $status,
        ]);

        $totalPrice = 0;
        $selectedServices = $services->random(rand(1, 3)); // Random 1-3 services per order

        foreach ($selectedServices as $service) {
            $quantity = $service->unit === 'kg' ? rand(1, 5) : rand(1, 2); // Different quantity based on unit
            $subtotal = $quantity * $service->price_per_unit;

            OrderDetail::create([
                'order_id' => $order->id,
                'service_id' => $service->id,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'notes' => $service->unit === 'kg' ? 'Parfum Lavender' : null,
            ]);

            $totalPrice += $subtotal;
        }

        // Update order total
        $order->update(['total_price' => $totalPrice]);
    }
}
