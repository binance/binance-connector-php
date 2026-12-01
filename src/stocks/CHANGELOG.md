# Changelog

## 9.0.0 - 2026-11-30

**Stocks**

### Added (2)

#### REST API

- `bstocksCorporateActionRecords()` (`GET /sapi/v1/bstocks/corp-action/history`)
- `corporateActionRecords()` (`GET /sapi/v1/equity/corp-action/history`)

### Changed (11)

#### REST API

- Added parameter `tokenizedAssetSettleWalletType`
  - affected methods:
    - `placeEquityOrder()` (`POST /sapi/v1/equity/order/place`)
    - `tokenizedMint()` (`POST /sapi/v1/equity/tokenized/mint`)
    - `tokenizedRedeem()` (`POST /sapi/v1/equity/tokenized/redeem`)
- Modified response for `tokenizedConvertStatus()` (`GET /sapi/v1/equity/tokenized/convert-status`):
  - property `tokenizedAssetSettleWalletType` added

- Modified response for `tokenizedConvertHistory()` (`GET /sapi/v1/equity/tokenized/history`):
  - `rows`.items: property `tokenizedAssetSettleWalletType` added
  - `rows`.items: item property `tokenizedAssetSettleWalletType` added

- Modified response for `tokenizedMint()` (`POST /sapi/v1/equity/tokenized/mint`):
  - property `tokenizedAssetSettleWalletType` added

- Modified response for `tokenizedRedeem()` (`POST /sapi/v1/equity/tokenized/redeem`):
  - property `tokenizedAssetSettleWalletType` added

- Added response field `tokenizedAssetSettleWalletType`
  - affected events:
    - `tokenizedConvertStatusResponse`
    - `tokenizedMintResponse`
    - `tokenizedRedeemResponse`
- Modified response field `rows`:
  - items: property `tokenizedAssetSettleWalletType` added
  - items: item property `tokenizedAssetSettleWalletType` added
  - affected events:
    - `tokenizedConvertHistoryResponse`
- Added response schema `bstocksCorporateActionRecordsResponse`
- Added response schema `corporateActionRecordsResponse`

#### WebSocket Streams

- Modified response for `priceStream()` (`price` stream):
  - `rates`.items: property `lrc` added
  - `rates`.items: property `prc` added
  - `rates`.items: item property `lrc` added
  - `rates`.items: item property `prc` added

- Modified response field `rates`:
  - items: property `prc` added
  - items: property `lrc` added
  - items: item property `prc` added
  - items: item property `lrc` added
  - affected events:
    - `priceStreamResponse`

## 1.0.0 - 2025-08-17

- Initial release
