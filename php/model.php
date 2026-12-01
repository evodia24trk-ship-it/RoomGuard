<?php
// RoomGuard — Decision Tree model, ported 1:1 from the trained model.
// Trained in Colab: Decision Tree (gini, max_depth=5, min_samples_leaf=10)
// on 2,000 rows (1,500 UCI 864 + 500 Phyphox), features Light_Lux + Sound_dB.
// The if/else tree below was generated from the saved .pkl file, so every
// threshold and leaf probability is exactly the trained model's —
// predictions here match the Flask app and the Colab notebook.
declare(strict_types=1);

const METRICS = [
    'cv_accuracy' => 0.9729,
    'test' => [
        'accuracy' => 0.9533, 'precision' => 0.9595,
        'recall' => 0.9467, 'f1' => 0.953, 'n' => 300,
    ],
    'confusion_matrix_test' => [[144, 6], [8, 142]],
    'feature_importance' => ['Light_Lux' => 0.0994, 'Sound_dB' => 0.9006],
];

function predict_tree(float $light, float $sound): array {
    if ($sound <= 41.5) {
        if ($light <= 110.5) {
            if ($light <= 23.5) {
                return ['label' => 'Empty', 'label_id' => 0, 'probability' => 1];
            } else {
                if ($light <= 25.5) {
                    return ['label' => 'Empty', 'label_id' => 0, 'probability' => 0.8181818181818182];
                } else {
                    if ($sound <= 39.85000038146973) {
                        return ['label' => 'Empty', 'label_id' => 0, 'probability' => 0.9925925925925926];
                    } else {
                        return ['label' => 'Empty', 'label_id' => 0, 'probability' => 0.9591836734693877];
                    }
                }
            }
        } else {
            if ($sound <= 36.85000038146973) {
                return ['label' => 'Empty', 'label_id' => 0, 'probability' => 1];
            } else {
                if ($light <= 130) {
                    return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 0.9545454545454546];
                } else {
                    if ($light <= 210) {
                        return ['label' => 'Empty', 'label_id' => 0, 'probability' => 0.625];
                    } else {
                        return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 0.8];
                    }
                }
            }
        }
    } else {
        if ($sound <= 46.35000038146973) {
            if ($light <= 66.5) {
                if ($light <= 30) {
                    return ['label' => 'Empty', 'label_id' => 0, 'probability' => 0.5714285714285714];
                } else {
                    return ['label' => 'Empty', 'label_id' => 0, 'probability' => 1];
                }
            } else {
                if ($light <= 156.5) {
                    return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 1];
                } else {
                    if ($light <= 222) {
                        return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 0.6470588235294118];
                    } else {
                        return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 0.9545454545454546];
                    }
                }
            }
        } else {
            if ($light <= 43.5) {
                if ($sound <= 50.84999847412109) {
                    return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 0.75];
                } else {
                    return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 1];
                }
            } else {
                return ['label' => 'Occupied', 'label_id' => 1, 'probability' => 1];
            }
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
