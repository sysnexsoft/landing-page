<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $blade = app('blade.compiler');
    $path = 'resources/views/backEnd/admin/orders/index.blade.php';
    $compiledPath = $blade->compile($path);
    echo "Compiled successfully to: $compiledPath\n";
    
    // Lint the compiled file
    exec("php -l \"$compiledPath\"", $output, $returnVar);
    echo implode("\n", $output) . "\n";
    if ($returnVar !== 0) {
        exit(1);
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
