<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function submitOptionExerciseExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $symbol = 'NVDA260930C00100000';
    $quantity = '1';
    $quoteAsset = 'USDC';
    $clientOrderId = 'web_2c9c92b74f1e4a7c8f3b9e1a2d3c4b5a';
    $recvWindow = 5000;
    $response = $api->submitOptionExercise($symbol, $quantity, $quoteAsset, $clientOrderId, $recvWindow);
    print_r($response);
}

submitOptionExerciseExample();
