<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function optionExchangeInfoExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $symbol = 'NVDA260930C00100000';
    $response = $api->optionExchangeInfo($symbol);
    print_r($response);
}

optionExchangeInfoExample();
