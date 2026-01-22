<?php

return [
    'MerchantID' => env('ECPAY_MERCHANT_ID', '3002607'),
    'HashKey' => env('ECPAY_HASH_KEY', 'pwFHCqoQZGmho4w6'),
    'HashIV' => env('ECPAY_HASH_IV', 'EkRm7iFT261dPEvs'),
    'ServiceURL' => env('ECPAY_ACTION_URL', 'https://payment-stage.ecpay.com.tw/Cashier/AioCheckOut/V5'),
    'ReturnURL' => env('ECPAY_RETURN_URL'),
    'ClientBackURL' => env('ECPAY_CLIENT_BACK_URL'),
    'OrderResultURL' => env('ECPAY_ORDER_RESULT_URL'), // For client redirect after payment
];
