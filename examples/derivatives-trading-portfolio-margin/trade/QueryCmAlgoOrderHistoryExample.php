<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\DerivativesTradingPortfolioMargin\Api\DerivativesTradingPortfolioMarginRestApi;
use Binance\Client\DerivativesTradingPortfolioMargin\DerivativesTradingPortfolioMarginRestApiUtil;

function queryCmAlgoOrderHistoryExample()
{
    $configurationBuilder = DerivativesTradingPortfolioMarginRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new DerivativesTradingPortfolioMarginRestApi($configurationBuilder->build());
    $symbol = 'BTCUSD_PERP';
    $algoId = 2146760;
    $startTime = 1770130294138;
    $endTime = 1770736694138;
    $limit = 500;
    $recvWindow = 5000;
    $response = $api->queryCmAlgoOrderHistory($symbol, $algoId, $startTime, $endTime, $limit, $recvWindow);
    print_r($response);
}

queryCmAlgoOrderHistoryExample();
