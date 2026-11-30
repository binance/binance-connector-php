# Compression Configuration

```php
    use Binance\Client\Spot\Api\StockOptionsRestApi;
    use Binance\Client\Spot\StockOptionsRestApiUtil;
    
    // set up a client array
    $configurationBuilder = StockOptionsRestApiUtil::getConfigurationBuilder();
    $configurationBuilder->compression(false);

    $api = new StockOptionsRestApi($configurationBuilder->build());
```