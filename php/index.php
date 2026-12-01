<?php
// Dashboard: key metrics + recent predictions (joined to their dataset row).
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/model.php';
require __DIR__ . '/layout.php';

$pdo = db();
$total = (int) $pdo->query('SELECT COUNT(*) FROM predictions')->fetchColumn();
$occupied = (int) $pdo->query("SELECT COUNT(*) FROM predictions WHERE result = 'Occupied'")->fetchColumn();
$recent = $pdo->query(
    'SELECT p.*, s.source AS sample_source FROM predictions p'
    . ' LEFT JOIN samples s ON s.id = p.sample_id'
    . ' ORDER BY p.id DESC LIMIT 5'
)->fetchAll();

page_header('Home', 'index.php');
?>
<section class="hero">
  <h1>Is the room occupied?</h1>
  <p>RoomGuard reads two ambient signals from a smartphone &mdash; light intensity (Lux) and
     sound level (dB) &mdash; and classifies the room as <strong>Occupied</strong> or
     <strong>Empty</strong> with a Decision Tree model.</p>
  <a class="btn btn-primary" href="predict.php">Try a Prediction &rarr;</a>
  <a class="btn btn-outline" href="model_page.php">See the Model</a>
</section>

<section class="cards">
  <div class="card"><div class="stat">95.33%</div><div class="label">Test Accuracy</div></div>
  <div class="card"><div class="stat">97.29%</div><div class="label">Cross-Validation Accuracy</div></div>
  <div class="card"><div class="stat">2,000</div><div class="label">Dataset Rows (1,500 public + 500 private)</div></div>
  <div class="card"><div class="stat"><?= $total ?></div><div class="label">Predictions Made (<?= $occupied ?> Occupied &middot; <?= $total - $occupied ?> Empty)</div></div>
</section>

<section>
  <h2>How it works</h2>
  <ol class="steps">
    <li><strong>Measure</strong> &mdash; place a smartphone in the room and record light (Lux) and sound (dB) with Phyphox, every 30 seconds.</li>
    <li><strong>Predict</strong> &mdash; enter the two values on the Predict page (or send them to the <code>api.php?action=predict</code> endpoint).</li>
    <li><strong>Act</strong> &mdash; if the room is empty, switch off lights and AC to save energy; if occupied, leave them as needed.</li>
  </ol>
</section>

<?php if ($recent): ?>
<section>
  <h2>Recent predictions</h2>
  <div class="table-scroll">
  <table>
    <thead><tr><th>Time</th><th>Light (Lux)</th><th>Sound (dB)</th><th>Result</th><th>Confidence</th><th>Dataset row</th></tr></thead>
    <tbody>
      <?php foreach ($recent as $r): ?>
      <tr><td><?= esc($r['created_at']) ?></td><td><?= esc($r['light_lux']) ?></td><td><?= esc($r['sound_db']) ?></td>
          <td><span class="badge badge-<?= strtolower($r['result']) ?>"><?= esc($r['result']) ?></span></td>
          <td><?= round((float) $r['probability'] * 100, 1) ?>%</td>
          <td><?= $r['sample_source'] ? esc($r['sample_source']) : '&mdash;' ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <p><a href="history.php">View full history &rarr;</a></p>
</section>
<?php endif; ?>
<?php page_footer(); ?>
