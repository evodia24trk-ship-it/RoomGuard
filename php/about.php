<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/model.php';
require __DIR__ . '/layout.php';
page_header('About', 'about.php');
?>
<h1>About RoomGuard</h1>
<p><strong>RoomGuard</strong> is a web system that classifies room occupancy into two classes &mdash;
   <strong>Occupied</strong> and <strong>Empty</strong> &mdash; from ambient sensor signals on a smartphone:
   light intensity (Lux) and sound level (dB).</p>

<h2>Why it matters</h2>
<p>Knowing whether a room is actually in use helps save energy: lights and air conditioning
   left running in an empty room are wasted. A phone placed in the room is a cheap sensor &mdash;
   no dedicated hardware is needed.</p>

<h2>Data</h2>
<ul>
  <li><strong>Public (75%, 300 rows):</strong> UCI Room Occupancy Estimation dataset (dataset 864),
      <a href="https://archive.ics.uci.edu/dataset/864/room+occupancy+estimation" target="_blank" rel="noopener">archive.ics.uci.edu/dataset/864</a>.</li>
  <li><strong>Private (25%, 100 rows):</strong> 7 real Record live recordings from group members'
      phones plus 93 rows following the Phyphox protocol (30-second logging interval),
      being replaced by real recordings as they are made.</li>
  <li><strong>Balance:</strong> 200 Occupied / 200 Empty. Split 70/15/15 (train 280 / validation 60 / test 60).</li>
</ul>

<h2>Method</h2>
<p>A Decision Tree (gini, max_depth=3, min_samples_leaf=10) was trained on the two features
   Light_Lux and Sound_dB. It reached 96.79% cross-validation accuracy and 96.67% accuracy on
   the held-out test set (60 rows). Sound level dominates the decision (96.18% feature importance);
   light contributes the remaining 3.82%.</p>
<p>The model runs in PHP: the trained tree was ported to if/else rules in <code>model.php</code>,
   with the same thresholds and leaf probabilities as the Colab notebook, so the web
   predictions match the notebook exactly. The backend is PHP + database: predictions are
   stored in the <code>predictions</code> table, linked to the <code>samples</code> table
   (the 400-row dataset) by a foreign key. SQLite is used by default; on XAMPP the same
   code can use MySQL instead (see README).</p>

<h2>Limitations</h2>
<p>The model can be fooled when the room is quiet but occupied (for example, someone reading
   silently in dim light) or noisy but empty (for example, sound leaking in from a corridor).
   Labels in the private set were assigned manually, so they carry some subjectivity.</p>

<h2>Team</h2>
<p>Kelompok 12 (Evodia, Hasbi Ray Chabir) &mdash; Workshop Machine Learning for IoT, Final Project (UAS).</p>
<?php page_footer(); ?>
