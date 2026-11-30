<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\DerivativesTradingCoinFutures\Api\DerivativesTradingCoinFuturesRestApi;
use Binance\Client\DerivativesTradingCoinFutures\DerivativesTradingCoinFuturesRestApiUtil;
use Binance\Client\DerivativesTradingCoinFutures\Model\AlgoType;
use Binance\Client\DerivativesTradingCoinFutures\Model\NewAlgoOrderRequest;
use Binance\Client\DerivativesTradingCoinFutures\Model\OrderType;
use Binance\Client\DerivativesTradingCoinFutures\Model\Side;

function newAlgoOrderExample()
{
    $configurationBuilder = DerivativesTradingCoinFuturesRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new DerivativesTradingCoinFuturesRestApi($configurationBuilder->build());
    $newAlgoOrderRequest = new NewAlgoOrderRequest();
    $newAlgoOrderRequest->setAlgoType(AlgoType::CONDITIONAL);
    $newAlgoOrderRequest->setSymbol('BTCUSD_PERP');
    $newAlgoOrderRequest->setSide(Side::BUY);
    $newAlgoOrderRequest->setType(OrderType::LIMIT);
    $response = $api->newAlgoOrder($newAlgoOrderRequest);
    print_r($response);
}

newAlgoOrderExample();
