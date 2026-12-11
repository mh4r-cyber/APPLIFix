<?php

/*
| Shop details shown on the About Us window, the walk-in booking option and
| the customer dashboard. Override any of them in .env (SHOP_PHONE, SHOP_EMAIL,
| SHOP_ADDRESS, SHOP_HOURS) so they match the real shop.
*/
return [
    'name' => env('SHOP_NAME', 'APPLIFix Service Center'),
    'address' => env('SHOP_ADDRESS', 'San Isidro Village, Virac, Catanduanes'),
    'phone' => env('SHOP_PHONE', '+63 2 8555 0100'),
    'email' => env('SHOP_EMAIL', 'support@applifix.test'),
    'hours' => env('SHOP_HOURS', 'Every day, 8 AM to 8 PM'),
];
