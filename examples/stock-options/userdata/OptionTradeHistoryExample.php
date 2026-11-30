<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\Model\Side;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function optionTradeHistoryExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $startTime = 1790100000000;
    $endTime = 1790200000000;
    $underlyingSymbol = 'NVDA';
    $side = Side::BUY;
    $orderId = 'c3c58f49-7b0d-4b9e-a2db-1a2f9a3b8c71';
    $current = 1;
    $size = 20;
    $recvWindow = 5000;
    $response = $api->optionTradeHistory($startTime, $endTime, $underlyingSymbol, $side, $orderId, $current, $size, $recvWindow);
    print_r($response);
}

optionTradeHistoryExample();
