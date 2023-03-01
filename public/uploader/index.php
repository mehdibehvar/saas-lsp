<?php

if (file_exists(dirname(__FILE__).'/vendor/autoload.php')) {
    require_once dirname(__FILE__).'/vendor/autoload.php';
}

header('Access-Control-Allow-Origin: *');

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

if (! is_writable(__DIR__.'/s/')) {
    echo 'Folder not writable: storage'."\n";
    die;
}

$app = new \App\Kernel(require __DIR__.'/config/app.php');
$app->sendResponse();
