<?php
namespace Database\Seeders;

use App\Models\Channel;
use Illuminate\Database\Seeder;

class ChannelsSeeder extends Seeder
{
    public function run()
    {
        Channel::insert([
            ['name' => 'MOMO', 'code' => 'momo'],
            ['name' => 'Amazon', 'code' => 'amazon'],
            ['name' => 'HKTVmall', 'code' => 'hktvmall'],
        ]);
    }
}
