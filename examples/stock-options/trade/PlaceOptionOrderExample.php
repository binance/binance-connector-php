<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\StockOptions\Api\StockOptionsRestApi;
use Binance\Client\StockOptions\Model\PositionIntent;
use Binance\Client\StockOptions\Model\Side;
use Binance\Client\StockOptions\Model\TimeInForce;
use Binance\Client\StockOptions\Model\WalletType;
use Binance\Client\StockOptions\StockOptionsRestApiUtil;

function placeOptionOrderExample()
{
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->apiKey('apiKey')->privateKey('file:///path/to/private.key');
    $api = new StockOptionsRestApi($configurationBuilder->build());
    $symbol = 'NVDA260930C00100000';
    $side = Side::BUY;
    $quantity = '1';
    $price = '1.5';
    $quoteAsset = 'USDC';
    $positionIntent = PositionIntent::BUY_TO_OPEN;
    $timeInForce = TimeInForce::DAY;
    $walletType = WalletType::CARD;
    $clientOrderId = 'web_2c9c92b74f1e4a7c8f3b9e1a2d3c4b5a';
    $recvWindow = 5000;
    $response = $api->placeOptionOrder($symbol, $side, $quantity, $price, $quoteAsset, $positionIntent, $timeInForce, $walletType, $clientOrderId, $recvWindow);
    print_r($response);
}

placeOptionOrderExample();
