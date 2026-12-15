<?php

// Keys come from .env (never stored in the database):
//   TOYYIBPAY_SECRET_KEY=...   TOYYIBPAY_CATEGORY_CODE=...   TOYYIBPAY_SANDBOX=true
return [
    'secret_key' => env('TOYYIBPAY_SECRET_KEY'),
    'category_code' => env('TOYYIBPAY_CATEGORY_CODE'),
    'sandbox' => filter_var(env('TOYYIBPAY_SANDBOX', true), FILTER_VALIDATE_BOOLEAN),
];