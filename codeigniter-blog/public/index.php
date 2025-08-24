<?php

require_once '../vendor/autoload.php';

use Config\Services;

$routes = Services::routes();

// Load the system's routing file first
if (file_exists(APPPATH . 'Config/Routes.php')) {
    require APPPATH . 'Config/Routes.php';
}

// Create a new instance of the application
$app = new \CodeIgniter\CodeIgniter();

// Run the application
$app->run();