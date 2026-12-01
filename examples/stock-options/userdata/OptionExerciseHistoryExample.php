<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function optionExerciseHistoryExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $status = 'SUCCESS,FAILED';
    $startTime = 1790600000000;
    $endTime = 1790800000000;
    $current = 1;
    $size = 20;
    $recvWindow = 5000;
    $response = $api->optionExerciseHistory($status, $startTime, $endTime, $current, $size, $recvWindow);
    print_r($response);
}

optionExerciseHistoryExample();
