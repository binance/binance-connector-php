<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function optionExpirationsExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $underlyingSymbol = 'NVDA';
    $response = $api->optionExpirations($underlyingSymbol);
    print_r($response);
}

optionExpirationsExample();
