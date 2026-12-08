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
//   GET api.php?action=list_private
//     -> [{"id": 1, "Light_Lux": 180, "Sound_dB": 58, "label": "Terisi",
//         "source": "Private (Record live)", "recorded_at": "2026-12-01 14:20:00"}, ...]
//     Newest first, at most 500. Only rows saved through action=record
//     (Source "Private (Record live)") — the original 500 Phyphox rows
//     are not in this table unless the full import was run, and even then
//     they carry a different source. The static web demo calls this on
//     page load to show recordings from every device; where the backend
//     is absent (GitHub Pages) the request fails and the page stays local.
//
//   POST api.php?action=upload_media (multipart/form-data)
//     fields: file, kind ("video" or "photo"), light, sound, label,
//     recorded_at. The file is stored under php/uploads/ with a
//     server-generated random name; the reply is
//     {"ok": true, "id": 1, "kind": "video", "url": "php/uploads/....webm"}.
//     Video accepts video/webm and video/mp4 only; photo accepts
//     image/jpeg and image/png only; every file must be at most 10 MB
//     (the free hosting limit). Invalid input is rejected with HTTP 400
//     and nothing is saved.
//
//   GET api.php?action=list_media
//     -> [{"id": 1, "kind": "video", "url": "php/uploads/....webm",
//         "light": 180, "sound": 58, "label": "Terisi",
//         "recorded_at": "2026-12-01 14:20:00", "size": 12345}, ...]
//     Newest first, at most 200. The static web demo calls this on page
//     load to show videos and photos from every device next to its own.
//
// CORS is open (*) so the static web demo (GitHub Pages) can send its
// Record live results here while this backend runs (XAMPP or php -S).
// A static page alone cannot write to GitHub or Google Drive — it has
// no server — so the recording has to be posted to this backend.
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/model.php';

/** Max upload size: the free hosting plan caps files at 10 MB. */
define('RG_MEDIA_MAX_BYTES', 10 * 1024 * 1024);

/** MIME types accepted per kind, with the file extension they map to.
 *  The extension always comes from this list, never from the file the
 *  client sent, so a renamed script can never land in uploads/. */
function rg_media_types(): array
{
    return [
        'video' => ['video/webm' => 'webm', 'video/mp4' => 'mp4'],
        'photo' => ['image/jpeg' => 'jpg', 'image/png' => 'png'],
    ];
}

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
if ($action === 'list_private') {
    list_private();
    exit;
}
if ($action === 'upload_media') {
    upload_media();
    exit;
}
if ($action === 'list_media') {
    list_media();
    exit;
}
if ($action !== 'predict') {
    http_response_code(404);
    echo json_encode(['error' => 'Unknown action. Use api.php?action=predict, api.php?action=record, api.php?action=list_private, api.php?action=upload_media or api.php?action=list_media']);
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

/** List the Record live recordings saved through action=record, newest first.
 *  Only Source "Private (Record live)": the original 500 Phyphox rows are
 *  never in this list, so the web demo cannot double-count them against its
 *  own "Original private dataset: 500 rows" line. No delete here on purpose:
 *  this API is open (CORS *), so any visitor could wipe the shared dataset. */
function list_private(): void
{
    $rows = db()->query(
        "SELECT id, light_lux, sound_db, occupancy, source,"
        . ' COALESCE(recorded_at, created_at) AS recorded_at FROM samples'
        . " WHERE source = 'Private (Record live)'"
        . ' ORDER BY COALESCE(recorded_at, created_at) DESC, id DESC LIMIT 500'
    )->fetchAll();
    echo json_encode(array_map(function ($r) {
        return [
            'id' => (int) $r['id'],
            'Light_Lux' => (float) $r['light_lux'],
            'Sound_dB' => (float) $r['sound_db'],
            'label' => $r['occupancy'],
            'source' => $r['source'],
            'recorded_at' => $r['recorded_at'],
        ];
    }, $rows));
}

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

/** Save one Record live video or photo (multipart/form-data).
 *  On any invalid input the reply is HTTP 400 and nothing is saved:
 *  no file is moved and no database row is written. No delete here on
 *  purpose: this API is open (CORS *), so any visitor could wipe the
 *  shared media. */
function upload_media(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(400);
        echo json_encode(['error' => 'upload_media needs a POST with a file.']);
        return;
    }
    // When the request is bigger than the server's post_max_size, PHP
    // drops the whole body: $_POST and $_FILES arrive empty. Say so
    // plainly instead of complaining about a missing "kind".
    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        http_response_code(400);
        echo json_encode(['error' => 'File is too large (max 10 MB).']);
        return;
    }
    $kind = trim((string) ($_POST['kind'] ?? ''));
    $types = rg_media_types();
    if (!isset($types[$kind])) {
        http_response_code(400);
        echo json_encode(['error' => 'kind must be video or photo.']);
        return;
    }
    $file = $_FILES['file'] ?? null;
    if (!is_array($file) || !isset($file['error'])) {
        http_response_code(400);
        echo json_encode(['error' => 'No file was uploaded.']);
        return;
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        http_response_code(400);
        echo json_encode(['error' => 'File is too large (max 10 MB).']);
        return;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file((string) ($file['tmp_name'] ?? ''))) {
        http_response_code(400);
        echo json_encode(['error' => 'The file upload failed.']);
        return;
    }
    if ((int) $file['size'] > RG_MEDIA_MAX_BYTES) {
        http_response_code(400);
        echo json_encode(['error' => 'File is too large (max 10 MB).']);
        return;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? (string) finfo_file($finfo, (string) $file['tmp_name']) : '';
    if ($finfo) finfo_close($finfo);
    if (!isset($types[$kind][$mime])) {
        http_response_code(400);
        echo json_encode(['error' => $kind === 'video'
            ? 'Video must be WebM or MP4.'
            : 'Photo must be JPEG or PNG.']);
        return;
    }
    $light = $_POST['light'] ?? $_POST['Light_Lux'] ?? null;
    $sound = $_POST['sound'] ?? $_POST['Sound_dB'] ?? null;
    $label = trim((string) ($_POST['label'] ?? ''));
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
    $recordedAt = trim((string) ($_POST['recorded_at'] ?? ''));
    if ($recordedAt === '' || strtotime($recordedAt) === false) {
        $recordedAt = date('Y-m-d H:i:s');
    } else {
        $recordedAt = date('Y-m-d H:i:s', strtotime($recordedAt));
    }
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        http_response_code(500);
        echo json_encode(['error' => 'Could not create the uploads folder.']);
        return;
    }
    $ext = $types[$kind][$mime];
    do {
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest = $dir . '/' . $name;
    } while (file_exists($dest));
    if (!move_uploaded_file((string) $file['tmp_name'], $dest)) {
        http_response_code(500);
        echo json_encode(['error' => 'Could not save the uploaded file.']);
        return;
    }
    $pdo = db();
    try {
        $stmt = $pdo->prepare(
            'INSERT INTO media (kind, filename, mime, size_bytes, light_lux, sound_db, occupancy, recorded_at)'
            . ' VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $kind, $name, $mime, (int) $file['size'],
            $light, $sound, $label, $recordedAt,
        ]);
    } catch (Throwable $e) {
        @unlink($dest);
        http_response_code(500);
        echo json_encode(['error' => 'Could not save the uploaded file.']);
        return;
    }
    echo json_encode([
        'ok' => true,
        'id' => (int) $pdo->lastInsertId(),
        'kind' => $kind,
        'url' => 'php/uploads/' . $name,
    ]);
}

/** List the Record live videos and photos saved through action=upload_media,
 *  newest first. No delete here on purpose: the API is open (CORS *). */
function list_media(): void
{
    $rows = db()->query(
        'SELECT id, kind, filename, mime, size_bytes, light_lux, sound_db, occupancy,'
        . ' COALESCE(recorded_at, created_at) AS recorded_at FROM media'
        . ' ORDER BY COALESCE(recorded_at, created_at) DESC, id DESC LIMIT 200'
    )->fetchAll();
    echo json_encode(array_map(function ($r) {
        return [
            'id' => (int) $r['id'],
            'kind' => $r['kind'],
            'url' => 'php/uploads/' . $r['filename'],
            'light' => (float) $r['light_lux'],
            'sound' => (float) $r['sound_db'],
            'label' => $r['occupancy'],
            'recorded_at' => $r['recorded_at'],
            'size' => (int) $r['size_bytes'],
        ];
    }, $rows));
}
