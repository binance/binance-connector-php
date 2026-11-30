<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\DerivativesTradingPortfolioMargin\Api\DerivativesTradingPortfolioMarginRestApi;
use Binance\Client\DerivativesTradingPortfolioMargin\DerivativesTradingPortfolioMarginRestApiUtil;
use Binance\Client\DerivativesTradingPortfolioMargin\Model\AlgoType;
use Binance\Client\DerivativesTradingPortfolioMargin\Model\NewCmAlgoOrderRequest;
use Binance\Client\DerivativesTradingPortfolioMargin\Model\OrderType;
use Binance\Client\DerivativesTradingPortfolioMargin\Model\Side;

function newCmAlgoOrderExample()
{
    $configurationBuilder = DerivativesTradingPortfolioMarginRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new DerivativesTradingPortfolioMarginRestApi($configurationBuilder->build());
    $newCmAlgoOrderRequest = new NewCmAlgoOrderRequest();
    $newCmAlgoOrderRequest->setAlgoType(AlgoType::CONDITIONAL);
    $newCmAlgoOrderRequest->setSymbol('BTCUSD_PERP');
    $newCmAlgoOrderRequest->setSide(Side::BUY);
    $newCmAlgoOrderRequest->setType(OrderType::LIMIT);
    $response = $api->newCmAlgoOrder($newCmAlgoOrderRequest);
    print_r($response);
}

newCmAlgoOrderExample();
