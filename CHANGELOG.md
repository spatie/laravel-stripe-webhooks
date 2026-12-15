# Changelog

All notable changes to `laravel-stripe-webhooks` will be documented in this file

## [Unreleased](https://github.com/spatie/laravel-stripe-webhooks/compare/3.12.3...HEAD)

## [3.12.3](https://github.com/spatie/laravel-stripe-webhooks/compare/3.12.2...3.12.3) - 2026-12-15

### What's Changed

* Fix duplicate Stripe event detection when using a configured webhook model with a custom table, by @mokshupadhyay in https://github.com/spatie/laravel-stripe-webhooks/pull/206. Retries now check the configured model, matching where incoming webhook calls are stored.
* Add regression coverage for custom-table retries and distinct events.

No PHP, Laravel, Stripe SDK or other dependency requirements have changed.

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.12.2...3.12.3

## [3.12.2](https://github.com/spatie/laravel-stripe-webhooks/compare/3.12.1...3.12.2) - 2026-12-01

### What's Changed

* Test PHP 8.6 alongside PHP 8.5 by @freekmurze in https://github.com/spatie/laravel-stripe-webhooks/pull/204
* Allow Stripe 23 by @QuentinGab in https://github.com/spatie/laravel-stripe-webhooks/pull/205

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.12.1...3.12.2

## [3.12.1](https://github.com/spatie/laravel-stripe-webhooks/compare/3.12.0...3.12.1) - 2026-10-26

### What’s Changed

* Replace deprecated `Request::get()` with Laravel’s `input()` when checking Stripe event IDs, avoiding the Symfony HttpFoundation 7.4 deprecation, by @adriandmitroca in https://github.com/spatie/laravel-stripe-webhooks/pull/203.
* Prefer the JSON/body event ID over conflicting query parameters, matching the stored payload. Request attributes no longer override the event ID. Duplicate-event suppression remains scoped to Stripe webhooks and keyed by event ID, regardless of event type.
* Add signed-request regression coverage for event-ID precedence and duplicate-event suppression.

No PHP, Laravel, Stripe SDK or other dependency requirements have changed.

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.12.0...3.12.1

## [3.12.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.11.1...3.12.0) - 2026-10-08

### What's Changed

* Allow Stripe 22 by @sergeipringiers in https://github.com/spatie/laravel-stripe-webhooks/pull/202

### New Contributors

* @sergeipringiers made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/202

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.11.1...3.12.0

## [3.11.1](https://github.com/spatie/laravel-stripe-webhooks/compare/3.11.0...3.11.1) - 2026-08-07

### What's Changed

* Allow Stripe 21 by @billypoke in https://github.com/spatie/laravel-stripe-webhooks/pull/201

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.11.0...3.11.1

## [3.11.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.7...3.11.0) - 2026-04-01

Allow Stripe v20

## [3.10.7](https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.6...3.10.7) - 2026-02-21

Support Laravel 13

## [3.10.6](https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.5...3.10.6) - 2026-02-09

### What's Changed

* Fix #193: Dispatch configured jobs on the configured connection and queue

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.5...3.10.6

## [3.10.5](https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.4...3.10.5) - 2026-01-13

### What's Changed

* Allow Stripe v19 by @QuentinGab in https://github.com/spatie/laravel-stripe-webhooks/pull/195

### New Contributors

* @QuentinGab made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/195

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.4...3.10.5

## [3.10.4](https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.3...3.10.4) - 2025-11-11

### What's Changed

* Update issue template by @AlexVanderbist in https://github.com/spatie/laravel-stripe-webhooks/pull/187
* Allow stripe-php v18 by @billypoke in https://github.com/spatie/laravel-stripe-webhooks/pull/191

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.3...3.10.4

## [3.10.3](https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.2...3.10.3) - 2025-04-04

### What's Changed

* stripe v17 compatibility by @tgabi333 in https://github.com/spatie/laravel-stripe-webhooks/pull/186

### New Contributors

* @tgabi333 made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/186

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.2...3.10.3

## [3.10.2](https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.1...3.10.2) - 2025-02-21

### What's Changed

* Laravel 12.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-stripe-webhooks/pull/185

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.1...3.10.2

## [3.10.1](https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.0...3.10.1) - 2024-12-30

### What's Changed

* Add null union type to fix php 8.4 deprecation message by @billypoke in https://github.com/spatie/laravel-stripe-webhooks/pull/183

### New Contributors

* @billypoke made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/183

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.10.0...3.10.1

## [3.10.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.9.0...3.10.0) - 2024-10-07

### What's Changed

* Stripe 16 by @CNSam in https://github.com/spatie/laravel-stripe-webhooks/pull/180

### New Contributors

* @CNSam made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/180

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.9.0...3.10.0

## [3.9.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.8.0...3.9.0) - 2024-07-22

### What's Changed

* Allow stripe/stripe-php:^15.0 by @pb30 in https://github.com/spatie/laravel-stripe-webhooks/pull/179

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.8.0...3.9.0

## [3.8.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.7.0...3.8.0) - 2024-05-02

### What's Changed

* Allow stripe/stripe-php:^14.0 by @pb30 in https://github.com/spatie/laravel-stripe-webhooks/pull/176

### New Contributors

* @pb30 made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/176

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.7.0...3.8.0

## [3.7.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.6.0...3.7.0) - 2024-03-02

### What's Changed

* Laravel 11.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-stripe-webhooks/pull/172

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.6.0...3.7.0

## [3.6.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.5.0...3.6.0) - 2023-10-18

### What's Changed

- allow stripe-php v13.x by @ankurk91 in https://github.com/spatie/laravel-stripe-webhooks/pull/167

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.5.0...3.6.0

## [3.5.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.4.0...3.5.0) - 2023-08-21

### What's Changed

- Allow Stripe php 12 by @ankurk91 in https://github.com/spatie/laravel-stripe-webhooks/pull/166

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.4.0...3.5.0

## [3.4.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.3.0...3.4.0) - 2023-08-18

### What's Changed

- Update README.md by @Khuthaily in https://github.com/spatie/laravel-stripe-webhooks/pull/163
- Allow stripe-php v11 by @ankurk91 in https://github.com/spatie/laravel-stripe-webhooks/pull/165

### New Contributors

- @Khuthaily made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/163

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.3.0...3.4.0

## [3.3.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.2.3...3.3.0) - 2023-06-06

### What's Changed

- Configurable connection and queue by @diogogomeswww in https://github.com/spatie/laravel-stripe-webhooks/pull/159

### New Contributors

- @diogogomeswww made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/159

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.2.3...3.3.0

## [3.2.3](https://github.com/spatie/laravel-stripe-webhooks/compare/3.2.2...3.2.3) - 2023-01-25

### What's Changed

- Add PHP 8.2 Support by @patinthehat in https://github.com/spatie/laravel-stripe-webhooks/pull/144
- Laravel 10.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-stripe-webhooks/pull/151

### New Contributors

- @patinthehat made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/144

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.2.2...3.2.3

## [3.2.2](https://github.com/spatie/laravel-stripe-webhooks/compare/3.2.1...3.2.2) - 2022-12-02

### What's Changed

- allow stripe sdk v10 by @maximepvrt in https://github.com/spatie/laravel-stripe-webhooks/pull/141

### New Contributors

- @maximepvrt made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/141

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.2.1...3.2.2

## [3.2.1](https://github.com/spatie/laravel-stripe-webhooks/compare/3.2.0...3.2.1) - 2022-08-03

### What's Changed

- Add docs for transforming `WebhookCall` payload into Stripe object by @stevebauman in https://github.com/spatie/laravel-stripe-webhooks/pull/129
- allow stripe sdk v9 by @ankurk91 in https://github.com/spatie/laravel-stripe-webhooks/pull/130

### New Contributors

- @stevebauman made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/129

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.2.0...3.2.1

## [3.2.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.1.3...3.2.0) - 2022-06-07

### What's Changed

- Update UPGRADING.md by @mstaack in https://github.com/spatie/laravel-stripe-webhooks/pull/125
- let user able to define a default job as a catchall event handler by @wanghanlin in https://github.com/spatie/laravel-stripe-webhooks/pull/128

### New Contributors

- @mstaack made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/125
- @wanghanlin made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/128

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.1.3...3.2.0

## [3.1.3](https://github.com/spatie/laravel-stripe-webhooks/compare/3.1.2...3.1.3) - 2022-05-18

## What's Changed

- Update UPGRADING.md by @flatcapco in https://github.com/spatie/laravel-stripe-webhooks/pull/116
- Update README.md by @flatcapco in https://github.com/spatie/laravel-stripe-webhooks/pull/117
- UPGRADING.md v3: Add payload column type change by @andzandz in https://github.com/spatie/laravel-stripe-webhooks/pull/122
- Allow stripe sdk v8 by @ankurk91 in https://github.com/spatie/laravel-stripe-webhooks/pull/123

## New Contributors

- @flatcapco made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/116
- @andzandz made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/122

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.1.2...3.1.3

## [3.1.2](https://github.com/spatie/laravel-stripe-webhooks/compare/3.1.1...3.1.2) - 2022-03-07

## What's Changed

- fix: only check for stripe webhooks by @ankurk91 in https://github.com/spatie/laravel-stripe-webhooks/pull/110

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.1.1...3.1.2

## [3.1.1](https://github.com/spatie/laravel-stripe-webhooks/compare/3.1.0...3.1.1) - 2022-02-05

## What's Changed

- feat: process webhook once by @ankurk91 in https://github.com/spatie/laravel-stripe-webhooks/pull/107

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.1.0...3.1.1

## [3.1.0](https://github.com/spatie/laravel-stripe-webhooks/compare/3.0.2...3.1.0) - 2022-01-14

- allow Laravel 9

## [3.0.2](https://github.com/spatie/laravel-stripe-webhooks/compare/3.0.1...3.0.2) - 2021-11-24

## What's Changed

- Add Unreleased Heading to Changelog by @stefanzweifel in https://github.com/spatie/laravel-stripe-webhooks/pull/101
- docs: fix upgrade guide by @ankurk91 in https://github.com/spatie/laravel-stripe-webhooks/pull/102
- Corrected potential WebhookConfig issues. by @accu-clw in https://github.com/spatie/laravel-stripe-webhooks/pull/104

## New Contributors

- @stefanzweifel made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/101
- @accu-clw made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/104

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.0.1...3.0.2

## [3.0.1](https://github.com/spatie/laravel-stripe-webhooks/compare/3.0.0...3.0.1) - 2021-11-05

## What's Changed

- Update README.md by @Faks in https://github.com/spatie/laravel-stripe-webhooks/pull/98
- Fix publish commands by @ryanito in https://github.com/spatie/laravel-stripe-webhooks/pull/99
- Fix routing by @ankurk91 in https://github.com/spatie/laravel-stripe-webhooks/pull/100

## New Contributors

- @Faks made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/98
- @ryanito made their first contribution in https://github.com/spatie/laravel-stripe-webhooks/pull/99

**Full Changelog**: https://github.com/spatie/laravel-stripe-webhooks/compare/3.0.0...3.0.1

## 3.0.0 - 2021-10-25

- use spatie/laravel-webhook-client v3
- require PHP 8
- require Laravel 8

No changes to the API have been made, so it should be an easy upgrade

## 2.6.2 - 2021-10-04

- Fix model from config not being used

## 2.6.1 - 2021-06-28

- Process everything by default (#89)
- restore Postgres compat

## 2.6.0 - 2021-06-18

- process Stripe calls only once

## 2.5.0 - 2020-01-12

- add `verify_signature` config option

## 2.4.0 - 2020-12-07

- add support for PHP 8

## 2.3.1 - 2020-09-09

- Add Laravel 8 support

## 2.3.0 - 2020-03-03

- Add Laravel 7 support

## 2.2.1 - 2019-09-04

- Allow Stripe 7.x

## 2.2.0 - 2019-09-04

- Add Laravel 6 support

## 2.1.0 - 2019-07-08

- upgrade spatie/laravel-webhook-client from v1 to v2

## 2.0.0 - 2019-06-24

- this package now makes use of spatie/laravel-webhook-client

## 1.2.0 - 2018-02-27

- drop support for Laravel 5.7 and below
- drop support for PHP 7.1 and below

## 1.1.4 - 2018-02-27

- add support for Laravel 5.8

## 1.1.3 - 2018-11-03

- use `STRIPE_WEBHOOK_SECRET` env variable

## 1.1.2 - 2018-08-29

- send a response in the controller

## 1.1.1 - 2018-08-29

- add support for Laravel 5.7

## 1.1.0 - 2018-07-23

- add support for Stripe Connect

## 1.0.3 - 2018-02-17

- add support for stripe api v6

## 1.0.2 - 2018-02-08

- add support for L5.6

## 1.0.1 - 2017-10-12

- added missing parameter to `jobClassDoesNotExist` method

## 1.0.0 - 2017-10-09

- initial release
