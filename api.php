<?php
// JSON API for the RoomGuard PHP backend.
//
//   POST api.php?action=predict
//     {"Light_Lux": 180, "Sound_dB": 58} (or {"light":..,"sound":..})
//     -> {"Light_Lux": 180, "Sound_dB": 58, "prediction": "Occupied",
//         "prediction_id": 1, "probability": 1.0, "recommendation": "..."}
//     The prediction is saved to history, like the Flask /api/predict endpoint.
//
//   POST api.php?action=record
//     {"light": 180, "sound": 58, "label": "Terisi",
//      "recorded_at": "2026-12-01 14:20:00"}
//     -> the recording is saved as a new row in `samples` with
//        Source "Private (Record live)", so it becomes part of the private
//        dataset (see export_private.php). The reply also includes the
//        model's prediction for those readings.
//     Invalid input is rejected with HTTP 400 and nothing is saved.
//
// CORS is open (*) so the static web demo (GitHub Pages) can send its
// Record live results here while this backend runs (XAMPP or php -S).
// A static page alone cannot write to GitHub or Google Drive — it has
// no server — so the recording has to be posted to this backend.
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/model.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    // Preflight from the browser: no body, just the CORS headers above.
    http_response_code(204);
    exit;
}
header('Content-Type: application/json');

$action = $_GET['action'] ?? 'predict';
$data = json_decode(file_get_contents('php://input'), true) ?? [];

if ($action === 'record') {
    record_sample($data);
    exit;
}
if ($action !== 'predict') {
    http_response_code(404);
    echo json_encode(['error' => 'Unknown action. Use api.php?action=predict or api.php?action=record']);
    exit;
}

$light = $data['Light_Lux'] ?? $data['light'] ?? $data['light_lux'] ?? null;
$sound = $data['Sound_dB'] ?? $data['sound'] ?? $data['sound_db'] ?? null;
try {
    [$light, $sound] = validate_inputs($light, $sound);
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}
$result = predict_occupancy($light, $sound);
save_prediction(db(), $light, $sound, $result, (string) ($data['note'] ?? ''));
echo json_encode([
    'label' => $result['label'],
    'Light_Lux' => $light, 'Sound_dB' => $sound,
    'prediction' => $result['label'], 'prediction_id' => $result['label_id'],
    'probability' => round($result['probability'], 4),
    'recommendation' => $result['recommendation'],
]);

/** Save one Record live recording as a private-dataset row. */
function record_sample(array $data): void
{
    $light = $data['Light_Lux'] ?? $data['light'] ?? $data['light_lux'] ?? null;
    $sound = $data['Sound_dB'] ?? $data['sound'] ?? $data['sound_db'] ?? null;
    $label = trim((string) ($data['label'] ?? $data['occupancy'] ?? $data['Occupancy'] ?? ''));
    // The web demo is in English, so accept both languages for the label.
    $label = match ($label) {
        'Occupied' => 'Terisi',
        'Empty' => 'Kosong',
        default => $label,
    };
    try {
        [$light, $sound] = validate_inputs($light, $sound);
        if (!in_array($label, ['Terisi', 'Kosong'], true)) {
            throw new InvalidArgumentException('Label must be Terisi or Kosong (or Occupied / Empty).');
        }
    } catch (InvalidArgumentException $e) {
        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
        return;
    }
    $recordedAt = trim((string) ($data['recorded_at'] ?? ''));
    if ($recordedAt === '' || strtotime($recordedAt) === false) {
        $recordedAt = date('Y-m-d H:i:s');
    } else {
        $recordedAt = date('Y-m-d H:i:s', strtotime($recordedAt));
    }
    $session = trim((string) ($data['session'] ?? ''));
    $pdo = db();
    $stmt = $pdo->prepare(
        'INSERT INTO samples (light_lux, sound_db, occupancy, occupancy_binary, source, session, recorded_at)'
        . ' VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $light, $sound, $label, $label === 'Terisi' ? 1 : 0,
        'Private (Record live)', $session, $recordedAt,
    ]);
    $id = (int) $pdo->lastInsertId();
    $result = predict_occupancy($light, $sound);
    echo json_encode([
        'saved' => true,
        'sample_id' => $id,
        'Light_Lux' => $light, 'Sound_dB' => $sound,
        'label' => $label,
        'recorded_at' => $recordedAt,
        'source' => 'Private (Record live)',
        'prediction' => $result['label'],
        'probability' => round($result['probability'], 4),
        'recommendation' => $result['recommendation'],
    ]);
}
