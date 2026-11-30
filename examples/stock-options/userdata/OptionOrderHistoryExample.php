<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\Model\Side;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function optionOrderHistoryExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $startTime = 1790100000000;
    $endTime = 1790200000000;
    $underlyingSymbol = 'NVDA';
    $side = Side::BUY;
    $orderStatus = 'FILLED,CANCELED';
    $current = 1;
    $size = 20;
    $recvWindow = 5000;
    $response = $api->optionOrderHistory($startTime, $endTime, $underlyingSymbol, $side, $orderStatus, $current, $size, $recvWindow);
    print_r($response);
}

optionOrderHistoryExample();
