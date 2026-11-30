<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function createRenewListenKeyExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $recvWindow = 5000;
    $response = $api->createRenewListenKey($recvWindow);
    print_r($response);
}

createRenewListenKeyExample();
