# flash
Flash data and messages: values kept in the session for the next request only.

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/flash.svg?style=flat-square)](https://packagist.org/packages/bytic/flash)
[![Latest Stable Version](https://poser.pugx.org/bytic/flash/v/stable)](https://packagist.org/packages/bytic/flash)
[![Latest Unstable Version](https://poser.pugx.org/bytic/flash/v/unstable)](https://packagist.org/packages/bytic/flash)

[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Build Status](https://img.shields.io/travis/bytic/flash/master.svg?style=flat-square)](https://travis-ci.org/bytic/framework)
[![SensioLabsInsight](https://insight.sensiolabs.com/projects/92329f47-7940-4b14-91e9-45330b887bdd/mini.png)](https://insight.sensiolabs.com/projects/92329f47-7940-4b14-91e9-45330b887bdd)
[![Quality Score](https://img.shields.io/scrutinizer/g/bytic/flash.svg?style=flat-square)](https://scrutinizer-ci.com/g/bytic/flash)
[![StyleCI](https://styleci.io/repos/152237235/shield?branch=master)](https://styleci.io/repos/152237235)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/flash.svg?style=flat-square)](https://packagist.org/packages/bytic/flash)

## Usage

Register `Nip\FlashData\FlashServiceProvider`, then:

```php
flash_add('last_id', 5);              // save a value for the next request
flash_get('last_id');                 // read it in the next request

flash_success('posts', 'Post saved'); // also flash_error() and flash_info()
flashMessages()->get('posts');        // ['success' => ['Post saved']]
```

## Where the data is kept

With [bytic/session](https://github.com/bytic/session) 2.2 or later and its `StartSession` middleware, the data is in
the flash bag of the Symfony session, under the types `flash-data` and `flash-messages`. Messages that Symfony code
adds to the flash bag are not changed.

Without a started Symfony session, the data is in `$_SESSION`, as in version 1.

In Twig, name the types you want to show, for example `app.flashes(['success', 'error'])`. A plain `app.flashes` also
returns the ByTIC messages, which are grouped by controller name and not plain texts.

## Upgrading from version 1

- PHP 8.0 or later is required.
- Use `flash_get()` or `flashMessages()->get()` instead of reading `$_SESSION['flash-data']` and
  `$_SESSION['flash-messages']`. With a Symfony session, these keys are no longer filled.
