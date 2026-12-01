<?php
// Predict page: form validation (JS + server-side), result + recommendation,
// and the prediction is saved to history (database) with its dataset link.
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/model.php';
require __DIR__ . '/layout.php';

$result = null;
$light_val = $_GET['light'] ?? '';
$sound_val = $_GET['sound'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        [$light, $sound] = validate_inputs($_POST['light'] ?? null, $_POST['sound'] ?? null);
        $result = predict_occupancy($light, $sound);
        save_prediction(db(), $light, $sound, $result, trim($_POST['note'] ?? ''));
        flash('Prediction saved to history.');
    } catch (InvalidArgumentException $e) {
        flash($e->getMessage(), 'error');
        $light_val = $_POST['light'] ?? '';
        $sound_val = $_POST['sound'] ?? '';
    }
}

page_header('Predict', 'predict.php');
?>
<h1>Predict Room Occupancy</h1>
<p>Enter the sensor readings from the smartphone in the room. Light must be between
   <strong>0&ndash;600 Lux</strong> and sound between <strong>25&ndash;85 dB</strong>.</p>

<form method="post" action="predict.php" id="predict-form" class="form-card">
  <label for="light">Light intensity (Lux)</label>
  <input type="number" id="light" name="light" min="0" max="600" step="any" required
         placeholder="e.g. 180" value="<?= esc((string) $light_val) ?>">
  <label for="sound">Sound level (dB)</label>
  <input type="number" id="sound" name="sound" min="25" max="85" step="any" required
         placeholder="e.g. 58" value="<?= esc((string) $sound_val) ?>">
  <label for="note">Note (optional)</label>
  <input type="text" id="note" name="note" maxlength="200" placeholder="e.g. Classroom A, morning session">
  <p class="error" id="form-error" hidden></p>
  <button type="submit" class="btn btn-primary">Predict</button>
</form>

<section>
  <h2>Quick examples</h2>
  <div class="examples">
    <button class="btn btn-example" data-light="180" data-sound="58">180 Lux &middot; 58 dB &mdash; bright &amp; noisy</button>
    <button class="btn btn-example" data-light="10" data-sound="36">10 Lux &middot; 36 dB &mdash; dark &amp; quiet</button>
    <button class="btn btn-example" data-light="35" data-sound="62">35 Lux &middot; 62 dB &mdash; low light, loud</button>
  </div>
  <p class="hint">Click an example to fill in the form, then press Predict.</p>
</section>

<?php if ($result): ?>
<section class="result result-<?= strtolower($result['label']) ?>">
  <h2>Result: <span class="badge badge-<?= strtolower($result['label']) ?>"><?= esc($result['label']) ?></span></h2>
  <p>Light: <strong><?= esc((string) $result['light']) ?> Lux</strong> &middot; Sound: <strong><?= esc((string) $result['sound']) ?> dB</strong></p>
  <p>Model confidence: <strong><?= esc((string) $result['probability_pct']) ?>%</strong></p>
  <p class="recommendation">&#128161; <strong>Recommendation:</strong> <?= esc($result['recommendation']) ?></p>
  <p><a href="history.php">See it in History &rarr;</a></p>
</section>
<?php endif; ?>

<script>
const form = document.getElementById('predict-form');
const err = document.getElementById('form-error');
form.addEventListener('submit', (e) => {
  const light = parseFloat(document.getElementById('light').value);
  const sound = parseFloat(document.getElementById('sound').value);
  let msg = '';
  if (isNaN(light) || light < 0 || light > 600) msg = 'Light must be a number between 0 and 600 Lux.';
  else if (isNaN(sound) || sound < 25 || sound > 85) msg = 'Sound must be a number between 25 and 85 dB.';
  if (msg) { e.preventDefault(); err.textContent = msg; err.hidden = false; }
});
document.querySelectorAll('.btn-example').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('light').value = btn.dataset.light;
    document.getElementById('sound').value = btn.dataset.sound;
    err.hidden = true;
    document.getElementById('light').focus();
  });
});
</script>
<?php page_footer(); ?>
