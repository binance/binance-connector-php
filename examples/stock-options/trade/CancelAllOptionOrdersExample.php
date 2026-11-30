<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function cancelAllOptionOrdersExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $recvWindow = 5000;
    $response = $api->cancelAllOptionOrders($recvWindow);
    print_r($response);
}

cancelAllOptionOrdersExample();
