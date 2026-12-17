<?php

// Domain publik bucket R2, bukan endpoint S3 dan bukan kunci rahasia.
return [
    'public_url' => env('R2_PUBLIC_URL', 'https://assets.code1.bond'),
    'cache_seconds' => 300,
];

