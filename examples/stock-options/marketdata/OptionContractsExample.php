<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function optionContractsExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $underlyingSymbol = 'NVDA';
    $expirationDate = '2026-09-30';
    $rootSymbol = 'NVDA';
    $response = $api->optionContracts($underlyingSymbol, $expirationDate, $rootSymbol);
    print_r($response);
}

optionContractsExample();
