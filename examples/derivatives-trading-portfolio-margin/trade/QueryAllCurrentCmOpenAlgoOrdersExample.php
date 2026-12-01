<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\DerivativesTradingPortfolioMargin\Api\DerivativesTradingPortfolioMarginRestApi;
use Binance\Client\DerivativesTradingPortfolioMargin\DerivativesTradingPortfolioMarginRestApiUtil;

function queryAllCurrentCmOpenAlgoOrdersExample()
{
    $configurationBuilder = DerivativesTradingPortfolioMarginRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new DerivativesTradingPortfolioMarginRestApi($configurationBuilder->build());
    $algoType = 'CONDITIONAL';
    $symbol = 'BTCUSD_PERP';
    $algoId = 2146760;
    $recvWindow = 5000;
    $response = $api->queryAllCurrentCmOpenAlgoOrders($algoType, $symbol, $algoId, $recvWindow);
    print_r($response);
}

queryAllCurrentCmOpenAlgoOrdersExample();
