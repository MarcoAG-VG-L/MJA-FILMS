<?php

return [
    'username' => env('MJA_USERNAME', 'admin'),
    'name' => env('MJA_NAME', 'Admin'),
    // Hash bcrypt de la contrasena de demostracion 1234. Solo para pruebas locales.
    'password_hash' => env('MJA_PASSWORD_HASH', '$2y$12$1SENp1xT2QZQBbFqtszerOlWbp5c3ceVZl3ZMjtc9.fkbndcf/aDu'),
];
