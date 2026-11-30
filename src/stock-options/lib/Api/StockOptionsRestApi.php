<?php

namespace Binance\Client\StockOptions\Api;

use Binance\Client\StockOptions\Model\CancelAllOptionOrdersResponse;
use Binance\Client\StockOptions\Model\CancelOptionOrderResponse;
use Binance\Client\StockOptions\Model\CreateRenewListenKeyResponse;
use Binance\Client\StockOptions\Model\CurrentOpenOptionOrdersResponse;
use Binance\Client\StockOptions\Model\ExercisableOptionsResponse;
use Binance\Client\StockOptions\Model\OptionContractsResponse;
use Binance\Client\StockOptions\Model\OptionExchangeInfoResponse;
use Binance\Client\StockOptions\Model\OptionExerciseDetailResponse;
use Binance\Client\StockOptions\Model\OptionExerciseHistoryResponse;
use Binance\Client\StockOptions\Model\OptionExpirationsResponse;
use Binance\Client\StockOptions\Model\OptionOrderDetailResponse;
use Binance\Client\StockOptions\Model\OptionOrderHistoryResponse;
use Binance\Client\StockOptions\Model\OptionPositionsResponse;
use Binance\Client\StockOptions\Model\OptionSettlementEventDetailResponse;
use Binance\Client\StockOptions\Model\OptionSettlementEventHistoryResponse;
use Binance\Client\StockOptions\Model\OptionTradeHistoryResponse;
use Binance\Client\StockOptions\Model\PlaceOptionOrderResponse;
use Binance\Client\StockOptions\Model\PositionIntent;
use Binance\Client\StockOptions\Model\Side;
use Binance\Client\StockOptions\Model\SubmitOptionExerciseResponse;
use Binance\Client\StockOptions\Model\TimeInForce;
use Binance\Client\StockOptions\Model\WalletType;
use Binance\Common\ApiException;
use Binance\Common\Configuration\ClientConfiguration;
use Binance\Common\Dtos\ApiResponse;

class StockOptionsRestApi
{
    /**
     * @var MarketDataApi
     */
    private $marketDataApi;

    /**
     * @var TradeApi
     */
    private $tradeApi;

    /**
     * @var UserDataApi
     */
    private $userDataApi;

    /**
     * @var UserDataStreamsApi
     */
    private $userDataStreamsApi;

    public function __construct(
        ?ClientConfiguration $clientConfig = new ClientConfiguration(),
    ) {
        $this->marketDataApi = new MarketDataApi($clientConfig);
        $this->tradeApi = new TradeApi($clientConfig);
        $this->userDataApi = new UserDataApi($clientConfig);
        $this->userDataStreamsApi = new UserDataStreamsApi($clientConfig);
    }

    /**
     * Operation optionContracts.
     *
     * Option Contracts (MARKET_DATA)
     *
     * @param string      $underlyingSymbol Underlying US-equity ticker, e.g. &#x60;NVDA&#x60;. (required)
     * @param string      $expirationDate   Expiration date in &#x60;YYYY-MM-DD&#x60;, taken from Option Expirations. Other formats (e.g. &#x60;2026-9-30&#x60;, &#x60;2026/09/30&#x60;) are rejected. (required)
     * @param null|string $rootSymbol       OCC root. If omitted, only **standard** contracts are returned. To list corporate-action-adjusted contracts (e.g. &#x60;GOOG1&#x60;), pass the &#x60;rootSymbol&#x60; from Option Expirations. (optional)
     *
     * @return ApiResponse<OptionContractsResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionContracts($underlyingSymbol, $expirationDate, $rootSymbol = null): ApiResponse
    {
        return $this->marketDataApi->optionContracts($underlyingSymbol, $expirationDate, $rootSymbol);
    }

    /**
     * Operation optionExchangeInfo.
     *
     * Option Exchange Info (MARKET_DATA)
     *
     * @param string $symbol OCC contract symbol, e.g. &#x60;NVDA260930C00100000&#x60;. (required)
     *
     * @return ApiResponse<OptionExchangeInfoResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionExchangeInfo($symbol): ApiResponse
    {
        return $this->marketDataApi->optionExchangeInfo($symbol);
    }

    /**
     * Operation optionExpirations.
     *
     * Option Expirations (MARKET_DATA)
     *
     * @param string $underlyingSymbol Underlying US-equity ticker, e.g. &#x60;NVDA&#x60;. (required)
     *
     * @return ApiResponse<OptionExpirationsResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionExpirations($underlyingSymbol): ApiResponse
    {
        return $this->marketDataApi->optionExpirations($underlyingSymbol);
    }

    /**
     * Operation cancelAllOptionOrders.
     *
     * Cancel All Option Orders (TRADE)
     *
     * @param null|int $recvWindow The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<CancelAllOptionOrdersResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function cancelAllOptionOrders($recvWindow = null): ApiResponse
    {
        return $this->tradeApi->cancelAllOptionOrders($recvWindow);
    }

    /**
     * Operation cancelOptionOrder.
     *
     * Cancel Option Order (TRADE)
     *
     * @param string   $orderId    Option order ID. (required)
     * @param null|int $recvWindow The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<CancelOptionOrderResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function cancelOptionOrder($orderId, $recvWindow = null): ApiResponse
    {
        return $this->tradeApi->cancelOptionOrder($orderId, $recvWindow);
    }

    /**
     * Operation placeOptionOrder.
     *
     * Place Option Order (TRADE)
     *
     * @param string              $symbol         OCC contract symbol. (required)
     * @param Side                $side           &#x60;BUY&#x60; / &#x60;SELL&#x60;. (required)
     * @param string              $quantity       Number of contracts. Must be a whole number, minimum &#x60;1&#x60;. (required)
     * @param string              $price          Limit price (premium) per share, minimum &#x60;0.01&#x60;, must be a multiple of &#x60;tickSize&#x60;. For a put &#x60;SELL&#x60; order it cannot exceed the strike price (&#x60;497438&#x60;). (required)
     * @param null|string         $quoteAsset     Quote asset. Only &#x60;USDC&#x60; (default) is supported; other values return &#x60;497104&#x60;. (optional)
     * @param null|PositionIntent $positionIntent May be omitted and derived from &#x60;side&#x60; (&#x60;BUY&#x60; → &#x60;BUY_TO_OPEN&#x60;, &#x60;SELL&#x60; → &#x60;SELL_TO_CLOSE&#x60;); always pass it for the short side (&#x60;SELL_TO_OPEN&#x60; / &#x60;BUY_TO_CLOSE&#x60;). Must match &#x60;side&#x60; when passed. (optional)
     * @param null|TimeInForce    $timeInForce    Only &#x60;DAY&#x60; (default) is supported. Other values return a parameter error. (optional)
     * @param null|WalletType     $walletType     Payment wallet: &#x60;CARD&#x60; (default) / &#x60;MAIN&#x60;. (optional)
     * @param null|string         $clientOrderId  Client order ID. Format &#x60;^[a-zA-Z0-9-_]{32,36}$&#x60;. Generated by the server when omitted. (optional)
     * @param null|int            $recvWindow     The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<PlaceOptionOrderResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function placeOptionOrder($symbol, $side, $quantity, $price, $quoteAsset = null, $positionIntent = null, $timeInForce = null, $walletType = null, $clientOrderId = null, $recvWindow = null): ApiResponse
    {
        return $this->tradeApi->placeOptionOrder($symbol, $side, $quantity, $price, $quoteAsset, $positionIntent, $timeInForce, $walletType, $clientOrderId, $recvWindow);
    }

    /**
     * Operation submitOptionExercise.
     *
     * Submit Option Exercise (TRADE)
     *
     * @param string      $symbol        OCC contract symbol to exercise. (required)
     * @param string      $quantity      Number of contracts to exercise. Whole number, minimum &#x60;1&#x60;, up to &#x60;availableQty&#x60;. (required)
     * @param null|string $quoteAsset    Quote asset. Only &#x60;USDC&#x60; (default) is supported; other values return &#x60;497104&#x60;. (optional)
     * @param null|string $clientOrderId Client ID. Format &#x60;^[a-zA-Z0-9-_]{32,36}$&#x60;. Generated by the server when omitted. (optional)
     * @param null|int    $recvWindow    The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<SubmitOptionExerciseResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function submitOptionExercise($symbol, $quantity, $quoteAsset = null, $clientOrderId = null, $recvWindow = null): ApiResponse
    {
        return $this->tradeApi->submitOptionExercise($symbol, $quantity, $quoteAsset, $clientOrderId, $recvWindow);
    }

    /**
     * Operation currentOpenOptionOrders.
     *
     * Current Open Option Orders (USER_DATA)
     *
     * @param null|int $recvWindow The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<CurrentOpenOptionOrdersResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function currentOpenOptionOrders($recvWindow = null): ApiResponse
    {
        return $this->userDataApi->currentOpenOptionOrders($recvWindow);
    }

    /**
     * Operation exercisableOptions.
     *
     * Exercisable Options (USER_DATA)
     *
     * @param null|int $recvWindow The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<ExercisableOptionsResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function exercisableOptions($recvWindow = null): ApiResponse
    {
        return $this->userDataApi->exercisableOptions($recvWindow);
    }

    /**
     * Operation optionExerciseDetail.
     *
     * Option Exercise Detail (USER_DATA)
     *
     * @param null|int    $tranId        Exercise transaction ID returned by Submit Option Exercise. (optional)
     * @param null|string $clientOrderId Client ID used at submission. (optional)
     * @param null|int    $recvWindow    The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<OptionExerciseDetailResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionExerciseDetail($tranId = null, $clientOrderId = null, $recvWindow = null): ApiResponse
    {
        return $this->userDataApi->optionExerciseDetail($tranId, $clientOrderId, $recvWindow);
    }

    /**
     * Operation optionExerciseHistory.
     *
     * Option Exercise History (USER_DATA)
     *
     * @param null|string $status     Comma-separated status filter: &#x60;PROCESSING&#x60; / &#x60;SUCCESS&#x60; / &#x60;FAILED&#x60;. (optional)
     * @param null|int    $startTime  Start time (ms). (optional)
     * @param null|int    $endTime    End time (ms). (optional)
     * @param null|int    $current    Page number. Default &#x60;1&#x60;. (optional)
     * @param null|int    $size       Page size. Default &#x60;20&#x60;, max &#x60;100&#x60;. (optional)
     * @param null|int    $recvWindow The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<OptionExerciseHistoryResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionExerciseHistory($status = null, $startTime = null, $endTime = null, $current = null, $size = null, $recvWindow = null): ApiResponse
    {
        return $this->userDataApi->optionExerciseHistory($status, $startTime, $endTime, $current, $size, $recvWindow);
    }

    /**
     * Operation optionOrderDetail.
     *
     * Option Order Detail (USER_DATA)
     *
     * @param null|string $orderId       Option order ID. Provide at least one of &#x60;orderId&#x60; and &#x60;clientOrderId&#x60;. (optional)
     * @param null|string $clientOrderId Client order ID. Provide at least one of &#x60;orderId&#x60; and &#x60;clientOrderId&#x60;. (optional)
     * @param null|int    $recvWindow    The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<OptionOrderDetailResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionOrderDetail($orderId = null, $clientOrderId = null, $recvWindow = null): ApiResponse
    {
        return $this->userDataApi->optionOrderDetail($orderId, $clientOrderId, $recvWindow);
    }

    /**
     * Operation optionOrderHistory.
     *
     * Option Order History (USER_DATA)
     *
     * @param int         $startTime        Start of the order creation time (&#x60;createdAt&#x60;) filter (ms). If the span to &#x60;endTime&#x60; exceeds 180 days, it is truncated to 180 days before &#x60;endTime&#x60;. (required)
     * @param int         $endTime          End of the order creation time (&#x60;createdAt&#x60;) filter (ms). (required)
     * @param null|string $underlyingSymbol Underlying US-equity ticker filter, e.g. &#x60;NVDA&#x60;, case-insensitive. Matches orders on **all** contracts of that underlying, not a single OCC contract. An unlisted or delisted ticker returns &#x60;-26004&#x60;. (optional)
     * @param null|Side   $side             &#x60;BUY&#x60; / &#x60;SELL&#x60;. (optional)
     * @param null|string $orderStatus      Comma-separated status filter, without spaces: &#x60;FILLED&#x60; / &#x60;PARTIALLY_FILLED&#x60; / &#x60;CANCELED&#x60; / &#x60;EXPIRED&#x60; / &#x60;REJECTED&#x60;. If omitted, all statuses are returned except open orders with no fills (&#x60;NEW&#x60; / &#x60;ACCEPTED&#x60;, etc.). (optional)
     * @param null|int    $current          Page number. Default &#x60;1&#x60;. (optional)
     * @param null|int    $size             Page size. Default &#x60;20&#x60;, max &#x60;100&#x60;. (optional)
     * @param null|int    $recvWindow       The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<OptionOrderHistoryResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionOrderHistory($startTime, $endTime, $underlyingSymbol = null, $side = null, $orderStatus = null, $current = null, $size = null, $recvWindow = null): ApiResponse
    {
        return $this->userDataApi->optionOrderHistory($startTime, $endTime, $underlyingSymbol, $side, $orderStatus, $current, $size, $recvWindow);
    }

    /**
     * Operation optionPositions.
     *
     * Option Positions (USER_DATA)
     *
     * @param null|int $recvWindow The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<OptionPositionsResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionPositions($recvWindow = null): ApiResponse
    {
        return $this->userDataApi->optionPositions($recvWindow);
    }

    /**
     * Operation optionSettlementEventDetail.
     *
     * Option Settlement Event Detail (USER_DATA)
     *
     * @param string   $eventId    Event ID from Option Settlement Event History. (required)
     * @param null|int $recvWindow The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<OptionSettlementEventDetailResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionSettlementEventDetail($eventId, $recvWindow = null): ApiResponse
    {
        return $this->userDataApi->optionSettlementEventDetail($eventId, $recvWindow);
    }

    /**
     * Operation optionSettlementEventHistory.
     *
     * Option Settlement Event History (USER_DATA)
     *
     * @param null|string $underlyingSymbol Underlying US-equity ticker filter. (optional)
     * @param null|string $symbol           OCC contract symbol filter. If both &#x60;symbol&#x60; and &#x60;underlyingSymbol&#x60; are sent, &#x60;symbol&#x60; takes precedence. (optional)
     * @param null|string $eventType        Comma-separated event type filter: &#x60;EXERCISE&#x60; / &#x60;ASSIGNMENT&#x60; / &#x60;EXPIRY&#x60;, case-insensitive. (optional)
     * @param null|int    $startTime        Start of the event time (&#x60;eventTime&#x60;) filter (ms). (optional)
     * @param null|int    $endTime          End of the event time (&#x60;eventTime&#x60;) filter (ms). (optional)
     * @param null|int    $lastId           Cursor returned by the previous page. Omit on the first page. (optional)
     * @param null|int    $size             Page size. Default &#x60;20&#x60;, max &#x60;100&#x60;. (optional)
     * @param null|int    $recvWindow       The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<OptionSettlementEventHistoryResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionSettlementEventHistory($underlyingSymbol = null, $symbol = null, $eventType = null, $startTime = null, $endTime = null, $lastId = null, $size = null, $recvWindow = null): ApiResponse
    {
        return $this->userDataApi->optionSettlementEventHistory($underlyingSymbol, $symbol, $eventType, $startTime, $endTime, $lastId, $size, $recvWindow);
    }

    /**
     * Operation optionTradeHistory.
     *
     * Option Trade History (USER_DATA)
     *
     * @param int         $startTime        Start of the execution time (&#x60;executionAt&#x60;) filter (ms). (required)
     * @param int         $endTime          End of the execution time (&#x60;executionAt&#x60;) filter (ms). (required)
     * @param null|string $underlyingSymbol Underlying US-equity ticker filter, e.g. &#x60;NVDA&#x60;, case-insensitive. Matches fills on **all** contracts of that underlying, not a single OCC contract. An unlisted or delisted ticker returns &#x60;-26004&#x60;. (optional)
     * @param null|Side   $side             &#x60;BUY&#x60; / &#x60;SELL&#x60;. (optional)
     * @param null|string $orderId          Return fills of this order only. (optional)
     * @param null|int    $current          Page number. Default &#x60;1&#x60;. (optional)
     * @param null|int    $size             Page size. Default &#x60;20&#x60;, max &#x60;100&#x60;. (optional)
     * @param null|int    $recvWindow       The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<OptionTradeHistoryResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function optionTradeHistory($startTime, $endTime, $underlyingSymbol = null, $side = null, $orderId = null, $current = null, $size = null, $recvWindow = null): ApiResponse
    {
        return $this->userDataApi->optionTradeHistory($startTime, $endTime, $underlyingSymbol, $side, $orderId, $current, $size, $recvWindow);
    }

    /**
     * Operation createRenewListenKey.
     *
     * Create / Renew Listen Key (USER_STREAM)
     *
     * @param null|int $recvWindow The value cannot be greater than &#x60;60000&#x60;. (optional)
     *
     * @return ApiResponse<CreateRenewListenKeyResponse>
     *
     * @throws ApiException              on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     */
    public function createRenewListenKey($recvWindow = null): ApiResponse
    {
        return $this->userDataStreamsApi->createRenewListenKey($recvWindow);
    }
}
