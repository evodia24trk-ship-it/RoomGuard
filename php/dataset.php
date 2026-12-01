<?php
// Dataset (CRUD on the second table): stats, first 50 rows, add / edit /
// delete a sample. A sample linked to predictions cannot vanish from
// history: the foreign key is ON DELETE SET NULL.
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/model.php';
require __DIR__ . '/layout.php';

$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    // Delete needs no sensor values (its form only sends action + id).
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM samples WHERE id = ?')->execute([$id]);
        flash("Sample #$id deleted. Linked predictions stay in History (their dataset link is cleared).");
        header('Location: dataset.php');
        exit;
    }
    try {
        [$light, $sound] = validate_inputs($_POST['light'] ?? null, $_POST['sound'] ?? null);
        $label = trim($_POST['occupancy'] ?? '');
        if (!in_array($label, ['Terisi', 'Kosong'], true)) {
            throw new InvalidArgumentException('Occupancy must be Terisi or Kosong.');
        }
        $binary = $label === 'Terisi' ? 1 : 0;
        $source = trim($_POST['source'] ?? 'Private (Phyphox)');
        if ($action === 'add') {
            $pdo->prepare(
                'INSERT INTO samples (light_lux, sound_db, occupancy, occupancy_binary, source, session)'
                . ' VALUES (?, ?, ?, ?, ?, ?)'
            )->execute([$light, $sound, $label, $binary, $source, trim($_POST['session'] ?? '')]);
            flash('Sample added to the dataset.');
        } elseif ($action === 'edit') {
            $pdo->prepare(
                'UPDATE samples SET light_lux = ?, sound_db = ?, occupancy = ?,'
                . ' occupancy_binary = ?, source = ?, session = ? WHERE id = ?'
            )->execute([$light, $sound, $label, $binary, $source, trim($_POST['session'] ?? ''), $id]);
            flash("Sample #$id updated.");
        }
    } catch (InvalidArgumentException $e) {
        flash($e->getMessage(), 'error');
    }
    header('Location: dataset.php');
    exit;
}

$stats = $pdo->query(
    'SELECT COUNT(*) AS total,'
    . " SUM(occupancy = 'Terisi') AS occupied, SUM(occupancy = 'Kosong') AS empty,"
    . " SUM(source LIKE 'Public%') AS public_n, SUM(source LIKE 'Private%') AS private_n,"
    . ' ROUND(AVG(light_lux), 1) AS light_mean, MIN(light_lux) AS light_min, MAX(light_lux) AS light_max,'
    . ' ROUND(AVG(sound_db), 1) AS sound_mean, MIN(sound_db) AS sound_min, MAX(sound_db) AS sound_max'
    . ' FROM samples'
)->fetch();
$rows = $pdo->query(
    'SELECT s.*, COUNT(p.id) AS predictions FROM samples s'
    . ' LEFT JOIN predictions p ON p.sample_id = s.id'
    . ' GROUP BY s.id ORDER BY s.id ASC LIMIT 50'
)->fetchAll();
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM samples WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

page_header('Dataset', 'dataset.php');
?>
<h1>Dataset &mdash; <?= (int) $stats['total'] ?> Rows</h1>
<p>Combined dataset: <strong><?= (int) $stats['public_n'] ?> public</strong> rows from the UCI Room Occupancy
   Estimation dataset (dataset 864) and <strong><?= (int) $stats['private_n'] ?> private</strong> rows recorded
   with Phyphox on group members' smartphones (30-second interval, manual labels).</p>
<section class="cards">
  <div class="card"><div class="stat"><?= (int) $stats['total'] ?></div><div class="label">Total rows</div></div>
  <div class="card"><div class="stat"><?= (int) $stats['occupied'] ?></div><div class="label">Occupied</div></div>
  <div class="card"><div class="stat"><?= (int) $stats['empty'] ?></div><div class="label">Empty</div></div>
  <div class="card"><div class="stat"><?= (int) $stats['public_n'] ?> / <?= (int) $stats['private_n'] ?></div><div class="label">Public / Private</div></div>
  <div class="card"><div class="stat"><?= esc((string) $stats['light_mean']) ?> Lux</div><div class="label">Mean light (range <?= esc((string) $stats['light_min']) ?>&ndash;<?= esc((string) $stats['light_max']) ?>)</div></div>
  <div class="card"><div class="stat"><?= esc((string) $stats['sound_mean']) ?> dB</div><div class="label">Mean sound (range <?= esc((string) $stats['sound_min']) ?>&ndash;<?= esc((string) $stats['sound_max']) ?>)</div></div>
</section>

<h2><?= $edit ? 'Edit sample #' . (int) $edit['id'] : 'Add a sample' ?></h2>
<form method="post" action="dataset.php" class="form-card">
  <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
  <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int) $edit['id'] ?>"><?php endif; ?>
  <label for="light">Light intensity (Lux, 0&ndash;600)</label>
  <input type="number" id="light" name="light" min="0" max="600" step="any" required value="<?= esc((string) ($edit['light_lux'] ?? '')) ?>">
  <label for="sound">Sound level (dB, 25&ndash;85)</label>
  <input type="number" id="sound" name="sound" min="25" max="85" step="any" required value="<?= esc((string) ($edit['sound_db'] ?? '')) ?>">
  <label for="occupancy">Occupancy</label>
  <select id="occupancy" name="occupancy">
    <option value="Terisi"<?= ($edit['occupancy'] ?? '') === 'Terisi' ? ' selected' : '' ?>>Occupied</option>
    <option value="Kosong"<?= ($edit['occupancy'] ?? '') === 'Kosong' ? ' selected' : '' ?>>Empty</option>
  </select>
  <label for="source">Source</label>
  <input type="text" id="source" name="source" maxlength="50" value="<?= esc($edit['source'] ?? 'Private (Phyphox)') ?>">
  <label for="session">Session (optional)</label>
  <input type="text" id="session" name="session" maxlength="100" value="<?= esc($edit['session'] ?? '') ?>">
  <button type="submit" class="btn btn-primary"><?= $edit ? 'Save changes' : 'Add sample' ?></button>
  <?php if ($edit): ?><a class="btn btn-outline" href="dataset.php">Cancel</a><?php endif; ?>
</form>

<h2>First 50 rows</h2>
<div class="table-scroll">
<table>
  <thead><tr><th>#</th><th>Light (Lux)</th><th>Sound (dB)</th><th>Occupancy</th><th>Source</th><th>Session</th><th>Predictions</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= (int) $r['id'] ?></td><td><?= esc($r['light_lux']) ?></td><td><?= esc($r['sound_db']) ?></td>
        <td><?= $r['occupancy'] === 'Terisi' ? 'Occupied' : 'Empty' ?></td><td><?= esc($r['source']) ?></td><td><?= $r['session'] ? esc($r['session']) : '&mdash;' ?></td>
        <td><?= (int) $r['predictions'] ?></td>
        <td class="actions">
          <a class="btn btn-small" href="predict.php?light=<?= esc($r['light_lux']) ?>&amp;sound=<?= esc($r['sound_db']) ?>">Predict</a>
          <a class="btn btn-small" href="dataset.php?edit=<?= (int) $r['id'] ?>">Edit</a>
          <form method="post" action="dataset.php" class="inline-form"
                onsubmit="return confirm('Delete sample #<?= (int) $r['id'] ?>?');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
            <button type="submit" class="btn btn-small btn-danger">Delete</button>
          </form>
        </td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<p><a class="btn btn-outline" href="export_private.php">Download private dataset (CSV)</a> &mdash; all Private rows, including Record live recordings, with the same columns as <code>data/processed/dataset_private_500.csv</code>.</p>
<p>Public source: <a href="https://archive.ics.uci.edu/dataset/864/room+occupancy+estimation" target="_blank" rel="noopener">UCI Machine Learning Repository &mdash; Room Occupancy Estimation (864)</a></p>
<?php page_footer(); ?>
