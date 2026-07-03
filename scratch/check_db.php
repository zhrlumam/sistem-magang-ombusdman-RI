<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "--- PERIODE COLUMNS ---\n";
print_r(Schema::getColumnListing('periode'));

echo "\n--- PENDAFTARAN COLUMNS ---\n";
print_r(Schema::getColumnListing('pendaftaran'));
