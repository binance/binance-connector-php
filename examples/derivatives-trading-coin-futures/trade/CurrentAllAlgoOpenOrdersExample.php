<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\DerivativesTradingCoinFutures\Api\DerivativesTradingCoinFuturesRestApi;
use Binance\Client\DerivativesTradingCoinFutures\DerivativesTradingCoinFuturesRestApiUtil;

function currentAllAlgoOpenOrdersExample()
{
    $configurationBuilder = DerivativesTradingCoinFuturesRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new DerivativesTradingCoinFuturesRestApi($configurationBuilder->build());
    $algoType = 'CONDITIONAL';
    $symbol = 'BTCUSD_PERP';
    $algoId = 2148627;
    $recvWindow = 5000;
    $response = $api->currentAllAlgoOpenOrders($algoType, $symbol, $algoId, $recvWindow);
    print_r($response);
}

currentAllAlgoOpenOrdersExample();
