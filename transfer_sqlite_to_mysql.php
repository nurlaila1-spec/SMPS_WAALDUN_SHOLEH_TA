
<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$sourcePath = __DIR__ . '/database/database.sqlite';

if (!file_exists($sourcePath)) {
    exit("File SQLite tidak ditemukan.\n");
}

$source = new PDO('sqlite:' . $sourcePath);
$source->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$tables = [
    'users',
    'telegram_notification_preferences',
];

try {
    foreach ($tables as $table) {
        $targetCount = DB::table($table)->count();

        if ($targetCount > 0) {
            throw new RuntimeException(
                "Tabel MySQL {$table} sudah berisi data. Pemindahan dibatalkan."
            );
        }
    }

    DB::transaction(function () use ($source, $tables) {
        foreach ($tables as $table) {
            $sourceColumns = $source->query(
                'PRAGMA table_info("' . $table . '")'
            )->fetchAll(PDO::FETCH_COLUMN, 1);

            $targetColumns = Schema::getColumnListing($table);

            $missing = array_diff($sourceColumns, $targetColumns);

            if (!empty($missing)) {
                throw new RuntimeException(
                    "Kolom tidak cocok pada {$table}: " .
                    implode(', ', $missing)
                );
            }

            $rows = $source->query(
                'SELECT * FROM "' . $table . '"'
            )->fetchAll(PDO::FETCH_ASSOC);

            if (empty($rows)) {
                echo "{$table}: tidak ada data.\n";
                continue;
            }

            foreach (array_chunk($rows, 100) as $batch) {
                DB::table($table)->insert($batch);
            }

            echo "{$table}: " . count($rows) . " data berhasil dipindahkan.\n";
        }
    });

    echo "\nPEMINDAHAN DATA SELESAI.\n";

} catch (Throwable $e) {
    echo "\nPEMINDAHAN DIBATALKAN: " . $e->getMessage() . "\n";
    exit(1);
}

$source = null;
