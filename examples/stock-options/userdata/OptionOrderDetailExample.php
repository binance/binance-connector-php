<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function optionOrderDetailExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $orderId = 'c3c58f49-7b0d-4b9e-a2db-1a2f9a3b8c71';
    $clientOrderId = 'web_2c9c92b74f1e4a7c8f3b9e1a2d3c4b5a';
    $recvWindow = 5000;
    $response = $api->optionOrderDetail($orderId, $clientOrderId, $recvWindow);
    print_r($response);
}

optionOrderDetailExample();
