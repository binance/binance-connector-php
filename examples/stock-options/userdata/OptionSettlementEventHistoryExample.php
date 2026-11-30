<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function optionSettlementEventHistoryExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $underlyingSymbol = 'NVDA';
    $symbol = 'NVDA260930C00100000';
    $eventType = 'EXERCISE,ASSIGNMENT';
    $startTime = 1790700000000;
    $endTime = 1790900000000;
    $lastId = 10086;
    $size = 20;
    $recvWindow = 5000;
    $response = $api->optionSettlementEventHistory($underlyingSymbol, $symbol, $eventType, $startTime, $endTime, $lastId, $size, $recvWindow);
    print_r($response);
}

optionSettlementEventHistoryExample();
