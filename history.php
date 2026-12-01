<?php
// History (CRUD): list every prediction, edit its label/note, delete it.
// Delete asks for confirmation in JavaScript before submitting.
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/model.php';
require __DIR__ . '/layout.php';

$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'edit') {
        // Change the readings: the result is worked out again from the
        // new values, so the label, confidence and dataset link update too.
        $note = trim($_POST['note'] ?? '');
        try {
            [$light, $sound] = validate_inputs($_POST['light'] ?? null, $_POST['sound'] ?? null);
        } catch (InvalidArgumentException $e) {
            flash($e->getMessage(), 'error');
        }
        if (isset($light, $sound)) {
            $result = predict_occupancy($light, $sound);
            $pdo->prepare(
                'UPDATE predictions SET light_lux = ?, sound_db = ?, result = ?,'
                . ' probability = ?, sample_id = ?, note = ? WHERE id = ?'
            )->execute([
                $light, $sound, $result['label'], $result['probability'],
                find_sample_id($pdo, $light, $sound), $note, $id,
            ]);
            flash("Record #$id updated — now {$result['label']} ({$result['probability_pct']}%).");
        }
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM predictions WHERE id = ?')->execute([$id]);
        flash("Record #$id deleted.");
    }
    header('Location: history.php');
    exit;
}

$rows = $pdo->query(
    'SELECT p.*, s.source AS sample_source FROM predictions p'
    . ' LEFT JOIN samples s ON s.id = p.sample_id ORDER BY p.id DESC'
)->fetchAll();

page_header('History', 'history.php');
?>
<h1>Prediction History</h1>
<p>Every prediction is stored in the database with its timestamp, sensor values, result,
   confidence and note. You can change the readings &mdash; the result is worked out again
   from the new values &mdash; or correct a note, or delete a record.</p>
<?php if ($rows): ?>
<div class="table-scroll">
<table>
  <thead><tr><th>#</th><th>Time</th><th>Light (Lux)</th><th>Sound (dB)</th><th>Result</th><th>Confidence</th><th>Dataset row</th><th>Note</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= (int) $r['id'] ?></td><td><?= esc($r['created_at']) ?></td><td><?= esc($r['light_lux']) ?></td><td><?= esc($r['sound_db']) ?></td>
      <td><span class="badge badge-<?= strtolower($r['result']) ?>"><?= esc($r['result']) ?></span></td>
      <td><?= round((float) $r['probability'] * 100, 1) ?>%</td>
      <td><?= $r['sample_source'] ? esc($r['sample_source']) : '&mdash;' ?></td>
      <td><?= $r['note'] ? esc($r['note']) : '&mdash;' ?></td>
      <td class="actions">
        <form method="post" action="history.php" class="inline-form">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
          <input type="number" name="light" min="0" max="600" step="any" required value="<?= esc($r['light_lux']) ?>" aria-label="Light (Lux)">
          <input type="number" name="sound" min="25" max="85" step="any" required value="<?= esc($r['sound_db']) ?>" aria-label="Sound (dB)">
          <input type="text" name="note" value="<?= esc($r['note'] ?? '') ?>" maxlength="200" placeholder="Note" aria-label="Note">
          <button type="submit" class="btn btn-small">Update</button>
        </form>
        <form method="post" action="history.php" class="inline-form"
              onsubmit="return confirm('Delete record #<?= (int) $r['id'] ?>?');">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
          <button type="submit" class="btn btn-small btn-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php else: ?>
<p class="empty">No predictions yet. <a href="predict.php">Make your first prediction &rarr;</a></p>
<?php endif; ?>
<?php page_footer(); ?>
