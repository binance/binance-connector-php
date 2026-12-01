<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\DerivativesTradingCoinFutures\Api\DerivativesTradingCoinFuturesRestApi;
use Binance\Client\DerivativesTradingCoinFutures\DerivativesTradingCoinFuturesRestApiUtil;

function cancelAlgoOrderExample()
{
    $configurationBuilder = DerivativesTradingCoinFuturesRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new DerivativesTradingCoinFuturesRestApi($configurationBuilder->build());
    $algoId = 2146760;
    $clientAlgoId = '6B2I9XVcJpCjqPAJ4YoFX7';
    $recvWindow = 5000;
    $response = $api->cancelAlgoOrder($algoId, $clientAlgoId, $recvWindow);
    print_r($response);
}

cancelAlgoOrderExample();
