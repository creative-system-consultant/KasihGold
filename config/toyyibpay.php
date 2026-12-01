<?php
return [
  'key'  => env('TOYYIBPAY_KEY'),
  'category' => env('TOYYIBPAY_CATEGORY'),
  'url' => env('TOYYIBPAY_URL', 'https://dev.toyyibpay.com'),

  // When true, no request is sent to ToyyibPay. Bills are created locally and the
  // user is sent to a dummy payment screen that simulates a success/fail result
  // (fires the same callback + return URL the real gateway would).
  'dummy' => env('TOYYIBPAY_DUMMY', false),
];
