<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',   // QUAN TRỌNG — Áp dụng cho toàn site
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}
