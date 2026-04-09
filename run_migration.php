<?php
// Run via: php run_migration.php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    \Illuminate\Support\Facades\DB::statement(
        "ALTER TABLE peminjaman MODIFY COLUMN status ENUM('menunggu','dipinjam','ditolak','dikembalikan','terlambat') NOT NULL DEFAULT 'menunggu'"
    );
    echo "SUCCESS: Enum updated.\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
