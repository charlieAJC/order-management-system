<?php
namespace App\Services\Order\Strategies;

interface OrderImportStrategy
{
    public function import(array $data): void;
}
