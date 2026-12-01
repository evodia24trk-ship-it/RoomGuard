<?php
// Import the 2,000-row dataset into the `samples` table.
// Run once from the command line (from this folder):
//     php import_dataset.php
// It does nothing if the table already holds 2,000 rows.
declare(strict_types=1);
require __DIR__ . '/config.php';

$csv = __DIR__ . '/../data/processed/dataset_roomguard_2000.csv';
if (!is_file($csv)) {
    fwrite(STDERR, "Dataset CSV not found: $csv\n");
    exit(1);
}
$pdo = db();
$count = (int) $pdo->query('SELECT COUNT(*) FROM samples')->fetchColumn();
if ($count >= 2000) {
    echo "samples already has $count rows — nothing to import.\n";
    exit(0);
}
$handle = fopen($csv, 'r');
$header = fgetcsv($handle);
$idx = array_flip($header);
$stmt = $pdo->prepare(
    'INSERT INTO samples (light_lux, sound_db, occupancy, occupancy_binary, source, session, recorded_at)'
    . ' VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$pdo->beginTransaction();
$n = 0;
while (($row = fgetcsv($handle)) !== false) {
    $stmt->execute([
        (float) $row[$idx['Light_Lux']],
        (float) $row[$idx['Sound_dB']],
        $row[$idx['Occupancy']],
        (int) $row[$idx['Occupancy_Binary']],
        $row[$idx['Source']],
        $row[$idx['Session']],
        $row[$idx['timestamp']] ?: null,
    ]);
    $n++;
}
$pdo->commit();
fclose($handle);
echo "Imported $n rows into samples.\n";
