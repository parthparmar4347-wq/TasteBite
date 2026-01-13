<?php
session_start();

/* Completely destroy session */
$_SESSION = [];
session_unset();
session_destroy();

/* Prevent browser back/cache */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

/* Redirect to login */
header("Location: r1.html");
exit;
