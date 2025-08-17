<?php
namespace App\Services\Order;

use App\Services\Order\Strategies\AmazonOrderImporter;
use App\Services\Order\Strategies\HKTVmallOrderImporter;
use App\Services\Order\Strategies\MomoOrderImporter;

class OrderImportService
{

    protected array $strategies;

    public function __construct()
    {
        $this->strategies = [
            'amazon'   => new AmazonOrderImporter(),
            'hktvmall' => new HKTVmallOrderImporter(),
            'momo'     => new MomoOrderImporter(),
        ];
    }

    public function import(string $channel, array $data): void
    {
        $this->strategies[$channel]->import($data);
    }
}
