<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\Stocks\Api\StocksRestApi;
use Binance\Client\Stocks\StocksRestApiUtil;

function bstocksCorporateActionRecordsExample()
{
    $configurationBuilder = StocksRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StocksRestApi($configurationBuilder->build());
    $limit = 20;
    $lastTime = 1795593600000;
    $lastId = 123456;
    $recvWindow = 5000;
    $response = $api->bstocksCorporateActionRecords($limit, $lastTime, $lastId, $recvWindow);
    print_r($response);
}

bstocksCorporateActionRecordsExample();
