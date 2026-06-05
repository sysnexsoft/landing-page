<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use Illuminate\Http\Request;

try {
    $request = Request::create('/', 'GET');
    $response = $app->make('Illuminate\Contracts\Http\Kernel')->handle($request);
    echo "Status code: " . $response->getStatusCode() . "\n";
    if ($response->getStatusCode() == 500) {
        // If there's an exception, Laravel will put it in log, but let's see if we can get it from response or inspect it
        echo "Response content excerpt: " . substr($response->getContent(), 0, 1000) . "\n";
    }
} catch (\Exception $e) {
    echo "Caught exception: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
