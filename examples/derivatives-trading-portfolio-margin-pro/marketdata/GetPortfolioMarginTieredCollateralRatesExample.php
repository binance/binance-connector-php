<?php

require_once __DIR__.'/../vendor/autoload.php';

use Binance\Client\DerivativesTradingPortfolioMarginPro\Api\DerivativesTradingPortfolioMarginProRestApi;
use Binance\Client\DerivativesTradingPortfolioMarginPro\DerivativesTradingPortfolioMarginProRestApiUtil;

function getPortfolioMarginTieredCollateralRatesExample()
{
    $configurationBuilder = DerivativesTradingPortfolioMarginProRestApiUtil::getConfigurationBuilder();
    $api = new DerivativesTradingPortfolioMarginProRestApi($configurationBuilder->build());
    $response = $api->getPortfolioMarginTieredCollateralRates();
    print_r($response);
}

getPortfolioMarginTieredCollateralRatesExample();
