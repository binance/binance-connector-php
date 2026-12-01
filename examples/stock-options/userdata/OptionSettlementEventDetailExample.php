<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function optionSettlementEventDetailExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $eventId = 'a7f3c2e1-4b5d-4e8f-9c0a-1b2c3d4e5f60';
    $recvWindow = 5000;
    $response = $api->optionSettlementEventDetail($eventId, $recvWindow);
    print_r($response);
}

optionSettlementEventDetailExample();
