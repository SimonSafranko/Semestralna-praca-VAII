<?php

// Require the class loader to enable automatic loading of classes
require __DIR__ . '/../Framework/ClassLoader.php';

use App\Configuration;
use Framework\Core\App;

// Set the application time zone (the Docker container runs in UTC)
date_default_timezone_set(Configuration::TIMEZONE);

try {
    // Create an instance of the App class
    $app = new App();

    // Run the application
    $app->run();
} catch (Exception $e) {
    // Handle any exceptions that occur during the application run
    die('An error occurred: ' . $e->getMessage());
}
