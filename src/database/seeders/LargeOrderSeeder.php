<?php
namespace Database\Seeders;

use App\Models\Channel;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipment;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class LargeOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Factory::create('zh_TW');

        if (Channel::count() === 0) {
            Channel::insert([
                ['name' => 'MOMO', 'code' => 'momo'],
                ['name' => 'Amazon', 'code' => 'amazon'],
                ['name' => 'HKTVmall', 'code' => 'hktvmall'],
            ]);
        }

        if (Order::count() === 0) {

            $channelIds = Channel::pluck('id')->toArray();

            // $totalOrders = 10000;
            $totalOrders = 100;

            $bar = $this->command->getOutput()->createProgressBar($totalOrders);
            $bar->start();

            for ($i = 0; $i < $totalOrders; $i++) {
                $order = Order::create([
                    'channel_id'        => Arr::random($channelIds),
                    'order_number'      => strtoupper($faker->bothify('ORD###??')),
                    'order_date'        => $faker->dateTimeBetween('-6 months', 'now'),
                    'recipient_name'    => $faker->name,
                    'recipient_phone'   => $faker->phoneNumber,
                    'recipient_address' => $faker->address,
                    'channel_data'      => [],
                ]);

                // 每筆訂單建立 1~3 筆出貨單
                $shipmentCount = rand(1, 3);
                for ($s = 0; $s < $shipmentCount; $s++) {
                    $shipment = Shipment::create([
                        'order_id'        => $order->id,
                        'shipment_number' => strtoupper($faker->bothify('SHP###??')),
                        'shipping_date'   => $faker->dateTimeBetween('now', '+1 months'),
                        'status'          => Arr::random(['pending', 'shipped', 'cancelled']),
                    ]);

                    // 每筆出貨單建立 1~5 個商品
                    $itemCount = rand(1, 5);
                    for ($it = 0; $it < $itemCount; $it++) {
                        OrderItem::create([
                            'shipment_id'  => $shipment->id,
                            'product_name' => $faker->word,
                            'sku'          => strtoupper($faker->bothify('SKU###??')),
                            'quantity'     => rand(1, 10),
                            'unit_price'   => $faker->randomFloat(2, 10, 500),
                        ]);
                    }
                }

                $bar->advance();
            }

            $bar->finish();
            $this->command->info("\n{$totalOrders} 筆訂單資料建立完成！");
        }
    }
}
