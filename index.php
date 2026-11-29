<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}



require "router.php";

route($uri, $routes);
