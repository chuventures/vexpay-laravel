# Changelog

## 0.1.21

- `<x-vexpay-checkout>` loads `@vexpay/js` 0.4.0 by default (`VEXPAY_JS_VERSION`; it was still 0.2.0, which opens the checkout on the old pay.vexwallet.co address). Set `VEXPAY_JS_VERSION` to keep another version.

## 0.1.20

- Allows `vexpay/vexpay-php` 0.26: checkout sessions in exact pesos (`amountCop`), customer `reference`, Cobros collection invoices (`collection`, `description`; `invoices()->list(['collection' => …])`) and the COP `pse` channel types (not offered until VEX Pay turns it on).
- New webhook events: `PaymentRefundRequested` and `PaymentRefundUpdated` (`payment.refund_requested` / `payment.refund_updated`: a buyer's refund request for an unfinished Pago Móvil and each step of it; `paymentId()`, `refundRequestId()`, `status()`), and for partner accounts `SellerUpdated`, `SellerNeedsInfo`, `SellerApproved` and `SellerSuspended` (`seller.*`: a seller you referred changed status).
- Package homepage now https://vexpay.app/desarrolladores.

## 0.1.19

- Allows `vexpay/vexpay-php` 0.25: `VexPay::paymentLinks()->create/list/retrieve/cancel` for one-shot payment links, `VexPay::payments()->list()` and `export()` (CSV), `VexPay::webhookEndpoints()->listDeliveries/resendDelivery/rotateSecret`, and `getDocUrl()` on API exceptions (`getErrorCode()` now reads the API's stable `code`). `VexPay::fake()` answers the new operations. README: a section on these calls.

## 0.1.18

- Allows `vexpay/vexpay-php` 0.24 (partial Pago Móvil progress on `payment.pending` and the expired `payment.failed`).

## 0.1.17

- Allows `vexpay/vexpay-php` 0.23 (checkout session `paymentInProgress` for Pago Móvil paid in several transfers).

## 0.1.16

- Requests made through the container client and the `VexPay` facade identify Laravel: with `vexpay/vexpay-php` 0.20 or later, the client passes `app_info` `vexpay-laravel` and the package version, sent in the `VexPay-Client` header and the `User-Agent`. Older `vexpay-php` versions keep working unchanged.
- Allows `vexpay/vexpay-php` 0.20 to 0.22 (0.21: retries only real rate limits; 0.22: merchant `displayName` and `logoUrl`).

## 0.1.15

- Allows `vexpay/vexpay-php` 0.16 to 0.19, so `composer require vexpay/laravel` gets marketplace `splits` (0.16), `amountVes` checkout sessions (0.17) and `successButtonLabel` (0.18) and merchant `applicationFeePercent` on create (0.19). It used to stop at 0.15.
- README: Colombian pesos are Bre-B, Nequi and Daviplata (card, PSE and Bancolombia were removed).

## 0.1.14

- Allows `vexpay/vexpay-php` 0.15 (checking-account payout accounts).
- Package metadata: the Packagist homepage and `support.docs` point at https://docs.vexpay.app/laravel, `support.source` at the GitHub repo, and VEX Pay (https://vexpay.app) is listed as the author.

## 0.1.13

- `VEXPAY_BASE_URL` now defaults to `https://api.vexpay.app`; the earlier host `https://api.pay.vexwallet.co` keeps working. Allows `vexpay/vexpay-php` 0.14.

## 0.1.12

- Allow `vexpay/vexpay-php` 0.13: `VexPay::crypto()->simulateDeposit()` for test-mode stablecoin deposits.

## 0.1.11

- Allow `vexpay/vexpay-php` 0.12: COP channels `pse`, `bancolombia_transfer` and `bancolombia_qr`, and `VexPay::cop()->channels()` for the channel catalog (PSE banks, terms links).
- With `vexpay/vexpay-php` 0.12: disbursements (`VexPay::merchants()->transfer()`, `listTransactions()`, `retrieveStatement()`, `retrieveStatementCsv()`) and balance top-ups (`VexPay::balance()->topups`). `PayoutCompleted` / `PayoutFailed` add `feePaidByTenant()` and `feeVes()`.

## 0.1.10

- Allow `vexpay/vexpay-php` 0.11: billing resources `VexPay::customers()`, `prices()`, `subscriptions()`, `invoices()`, `setupSessions()` and `paymentMethods()`. The `Billable` trait (one-time checkouts) is unchanged.

## 0.1.9

- Allow `vexpay/vexpay-php` 0.10: split a checkout session with a merchant. `$user->checkout($amount, ['merchantId' => …, 'applicationFeePercent' => 3, 'methods' => ['pago_movil']])`.

## 0.1.8

- Allow `vexpay/vexpay-php` 0.9: held balances (`heldVes`/`held`/`heldCop`, `nextReleaseAt`, `balanceHoldHours`) and the onward payout `waiting_release` status.

## 0.1.7

- Allow `vexpay/vexpay-php` 0.8: `onwardPayout` on Pago Móvil and C2P pay-ins, and `rate`/`rateSource` on quotes and receipts. New `OnwardPayoutUpdated` event for the `onward_payout.updated` webhook.

## 0.1.6

- Allow `vexpay/vexpay-php` 0.7: `VexPay::payments()->methods()` and C2P `vesAmount`.

## 0.1.5

- Allow `vexpay/vexpay-php` 0.6, whose conversions accept COP and add auto-convert settings. New `ConversionCreated` event for the `conversion.created` webhook.

## 0.1.4

- Allow `vexpay/vexpay-php` 0.5, which adds `cop` (Colombian pesos: Bre-B, Nequi, Daviplata). `VexPay::cop()` is documented on the facade, and a Billable checkout paid in COP syncs with `method` `COP`.

## 0.1.3

- Allow `vexpay/vexpay-php` 0.4, whose checkout sessions accept `cop` (Colombian pesos: Bre-B, Nequi, Daviplata).

## 0.1.2

- Allow `vexpay/vexpay-php` 0.3, which adds `balance->transactions->list()` (every movement in your VES balance, for automatic reconciliation). The new `payment.chargeback` / `payment.chargeback_closed` webhooks dispatch `PaymentChargeback` / `PaymentChargebackClosed` events.

## 0.1.1

- Allow `vexpay/vexpay-php` 0.2, which adds `conversions` (convert available VES to USDT). `VexPay::conversions()` is now documented on the facade, and the new `conversion.completed` / `conversion.canceled` webhooks dispatch `ConversionCompleted` / `ConversionCanceled` events.

## 0.1.0

- First release: `VexPay` facade and container-bound client, verified webhook route dispatching Laravel events, `Billable` checkouts with a webhook-synced `vexpay_payments` table and exactly-once billing events, `HasVexPayMerchant` onboarding and idempotent payouts, `<x-vexpay-checkout>` Blade component, `VexPay::fake()` with signed-webhook test helpers, and the `vexpay:install` / `vexpay:webhook-test` commands.
