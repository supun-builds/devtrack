<?php require __DIR__.'/config/bootstrap.php';if($_SERVER['REQUEST_METHOD']==='POST'){require_csrf();logout_user();redirect('login.php');}redirect('dashboard.php');
