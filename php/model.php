<?php
// RoomGuard — Decision Tree model, ported 1:1 from the trained model.
// Trained in Colab: Decision Tree (gini, max_depth=3, min_samples_leaf=10)
// on 400 rows (300 UCI 864 + 100 private: 7 real Record live + 93
// protocol-based), features Light_Lux + Sound_dB.
// The if/else tree below was generated from the saved .pkl file, so every
// threshold and leaf probability is exactly the trained model's —
// predictions here match the Flask app and the Colab notebook.
declare(strict_types=1);

const METRICS = [
    'cv_accuracy' => 0.9679,
    'test' => [
        'accuracy' => 0.9667, 'precision' => 0.9667,
        'recall' => 0.9667, 'f1' => 0.9667, 'n' => 60,
    ],
    'confusion_matrix_test' => [[29, 1], [1, 29]],
    'feature_importance' => ['Light_Lux' => 0.0382, 'Sound_dB' => 0.9618],
];

function predict_tree(float $light, float $sound): array {
    if ($sound <= 42.10000038146973) {
        if ($light <= 103.0) {
            if ($light <= 55.5) {
                return ['label' => 'Empty', 'label_id' => 0, 'probability' => 1.0];
            } else {
                return ['label' => 'Empty', 'label_id' => 0, 'probability' => 0.9230769230769231];
            }
        } else {
            return ['label' => 'Empty', 'label_id' => 0, 'probability' => 0.5454545454545454];
        }
    } else {
        if ($light <= 23.5) {
            return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 0.8];
        } else {
            return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 1.0];
        }
    }
}

function validate_inputs(mixed $light, mixed $sound): array
{
    if (!is_numeric($light) || !is_numeric($sound)) {
        throw new InvalidArgumentException('Light and Sound must be numbers.');
    }
    $light = (float) $light;
    $sound = (float) $sound;
    if ($light < 0 || $light > 600) {
        throw new InvalidArgumentException('Light must be between 0 and 600 Lux.');
    }
    if ($sound < 25 || $sound > 85) {
        throw new InvalidArgumentException('Sound must be between 25 and 85 dB.');
    }
    return [$light, $sound];
}

function predict_occupancy(float $light, float $sound): array
{
    $leaf = predict_tree($light, $sound);
    if ($leaf['label'] === 'Occupied') {
        $recommendation = 'Room is occupied. Keep the lights as needed and '
            . 'check the air conditioning — no need to switch everything off.';
    } else {
        $recommendation = 'Room looks empty. Turn off the lights and AC to save energy, '
            . 'and check again in a few minutes before locking up.';
    }
    return [
        'label' => $leaf['label'],
        'label_id' => $leaf['label_id'],
        'probability' => $leaf['probability'],
        'probability_pct' => round($leaf['probability'] * 100, 1),
        'recommendation' => $recommendation,
        'light' => $light,
        'sound' => $sound,
    ];
}

/** Find the dataset row with exactly these readings, if one exists. */
function find_sample_id(PDO $pdo, float $light, float $sound): ?int
{
    $stmt = $pdo->prepare(
        'SELECT id FROM samples WHERE light_lux = ? AND sound_db = ? LIMIT 1'
    );
    $stmt->execute([$light, $sound]);
    $row = $stmt->fetch();
    return $row ? (int) $row['id'] : null;
}

function save_prediction(PDO $pdo, float $light, float $sound, array $result, string $note = ''): int
{
    $stmt = $pdo->prepare(
        'INSERT INTO predictions (sample_id, light_lux, sound_db, result, probability, note)'
        . ' VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        find_sample_id($pdo, $light, $sound),
        $light, $sound, $result['label'], $result['probability'], $note,
    ]);
    return (int) $pdo->lastInsertId();
}
