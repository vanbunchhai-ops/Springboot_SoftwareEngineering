<?php

return [
    'base_url' => env('TOURISM_API_URL', 'http://localhost:8080'),
    'timeout' => (int) env('TOURISM_API_TIMEOUT', 5),
    'enabled' => env('TOURISM_API_ENABLED', true),
];