<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\DerivativesTradingCoinFutures\Api\DerivativesTradingCoinFuturesRestApi;
use Binance\Client\DerivativesTradingCoinFutures\DerivativesTradingCoinFuturesRestApiUtil;

function queryAllAlgoOrdersExample()
{
    $configurationBuilder = DerivativesTradingCoinFuturesRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new DerivativesTradingCoinFuturesRestApi($configurationBuilder->build());
    $symbol = 'BTCUSD_PERP';
    $algoId = 2146760;
    $startTime = 1623319461670;
    $endTime = 1641782889000;
    $limit = 50;
    $recvWindow = 5000;
    $response = $api->queryAllAlgoOrders($symbol, $algoId, $startTime, $endTime, $limit, $recvWindow);
    print_r($response);
}

queryAllAlgoOrdersExample();
