<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Product data source driver
    |--------------------------------------------------------------------------
    |
    | Controls which storage backend is used to fetch product data.
    | Supported: "elasticsearch", "mysql"
    |
    | Change via PRODUCT_DRIVER in .env — no code change needed.
    |
    */
    'driver' => env('PRODUCT_DRIVER', 'elasticsearch'),

];
