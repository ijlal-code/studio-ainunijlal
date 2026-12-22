<?php

return [
    // Isi LIBREOFFICE_BINARY di .env jika binary tidak ada di PATH PHP.
    'libreoffice_binary' => env('LIBREOFFICE_BINARY', 'libreoffice'),
];
