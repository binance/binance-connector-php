<?php

namespace Binance\Client\StockOptions;

use Binance\Common\Configuration\ConfigurationBuilder;

class StockOptionsRestApiUtil
{
    public const BASE_URL = 'https://api.binance.com';
    public const HAS_TIME_UNIT = false;

    public static function getConfigurationBuilder(): ConfigurationBuilder
    {
        $configurationBuilder = new ConfigurationBuilder();
        if (!static::HAS_TIME_UNIT) {
            $configurationBuilder->timeUnit(null);
        }
        $configurationBuilder->url(static::BASE_URL);

        return $configurationBuilder;
    }
}
