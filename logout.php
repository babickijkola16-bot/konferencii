<?php
require __DIR__ . '/src/bootstrap.php';

if (is_post()) {
    Auth::logout();
}
redirect('login.php');
