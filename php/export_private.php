<?php
// Download the private dataset as CSV: every sample whose Source starts
// with "Private" — the 500 Phyphox rows plus any Record live recordings
// saved through api.php?action=record.
// Columns match data/processed/dataset_private_500.csv exactly:
//   timestamp,Light_Lux,Sound_dB,Occupancy,Source,Session
// (timestamp comes from recorded_at, falling back to created_at.)
// From here the file can be pushed to GitHub (data/private/) or uploaded
// to Google Drive — the static web demo cannot do that by itself.
declare(strict_types=1);
require __DIR__ . '/config.php';

$pdo = db();
$rows = $pdo->query(
    'SELECT COALESCE(recorded_at, created_at) AS timestamp, light_lux, sound_db,'
    . " occupancy, source, session FROM samples WHERE source LIKE 'Private%' ORDER BY id ASC"
)->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="dataset_private.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['timestamp', 'Light_Lux', 'Sound_dB', 'Occupancy', 'Source', 'Session']);
foreach ($rows as $r) {
    fputcsv($out, [
        $r['timestamp'], $r['light_lux'], $r['sound_db'],
        $r['occupancy'], $r['source'], $r['session'],
    ]);
}
fclose($out);
