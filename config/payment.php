<?php

return [
    'bank_code' => env('BANK_CODE', 'VCB'),
    'bank_name' => env('BANK_NAME', 'Vietcombank'),
    'account_number' => env('BANK_ACCOUNT_NUMBER', '1040681392'),
    'account_name' => env('BANK_ACCOUNT_NAME', 'NGUYEN THANH TU'),
    'transfer_prefix' => env('BANK_TRANSFER_PREFIX', 'LP'),
    // Khóa SePay gửi kèm webhook (header "Authorization: Apikey <khóa>")
    // false khi demo bằng Test mode của SePay (giao dịch test có thể mang số tài khoản khác)
    'sepay_check_account' => filter_var(env('SEPAY_CHECK_ACCOUNT', true), FILTER_VALIDATE_BOOLEAN),
    'sepay_api_key' => env('SEPAY_API_KEY', ''),
];
