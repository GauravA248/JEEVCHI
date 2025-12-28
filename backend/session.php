<?php
// Only set ini settings and start session if not already active
if (session_status() === PHP_SESSION_NONE) {
    ini_set("session.cookie_httponly", 1);
    ini_set("session.use_only_cookies", 1);
    ini_set("session.cookie_secure", 0);
    session_start();
}
