<?php
// Model page: metrics, confusion matrix, feature importance, tree rules.
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/model.php';
require __DIR__ . '/layout.php';

$rules = <<<'RULES'
|--- Sound_dB <= 41.50
|   |--- Light_Lux <= 110.50
|   |   |--- Light_Lux <= 23.50
|   |   |   |--- class: 0
|   |   |--- Light_Lux >  23.50
|   |   |   |--- Light_Lux <= 25.50
|   |   |   |   |--- class: 0
|   |   |   |--- Light_Lux >  25.50
|   |   |   |   |--- Sound_dB <= 39.85
|   |   |   |   |   |--- class: 0
|   |   |   |   |--- Sound_dB >  39.85
|   |   |   |   |   |--- class: 0
|   |--- Light_Lux >  110.50
|   |   |--- Sound_dB <= 36.85
|   |   |   |--- class: 0
|   |   |--- Sound_dB >  36.85
|   |   |   |--- Light_Lux <= 130.00
|   |   |   |   |--- class: 1
|   |   |   |--- Light_Lux >  130.00
|   |   |   |   |--- Light_Lux <= 210.00
|   |   |   |   |   |--- class: 0
|   |   |   |   |--- Light_Lux >  210.00
|   |   |   |   |   |--- class: 1
|--- Sound_dB >  41.50
|   |--- Sound_dB <= 46.35
|   |   |--- Light_Lux <= 66.50
|   |   |   |--- Light_Lux <= 30.00
|   |   |   |   |--- class: 0
|   |   |   |--- Light_Lux >  30.00
|   |   |   |   |--- class: 0
|   |   |--- Light_Lux >  66.50
|   |   |   |--- Light_Lux <= 156.50
|   |   |   |   |--- class: 1
|   |   |   |--- Light_Lux >  156.50
|   |   |   |   |--- Light_Lux <= 222.00
|   |   |   |   |   |--- class: 1
|   |   |   |   |--- Light_Lux >  222.00
|   |   |   |   |   |--- class: 1
|   |--- Sound_dB >  46.35
|   |   |--- Light_Lux <= 43.50
|   |   |   |--- Sound_dB <= 50.85
|   |   |   |   |--- class: 1
|   |   |   |--- Sound_dB >  50.85
|   |   |   |   |--- class: 1
|   |   |--- Light_Lux >  43.50
|   |   |   |--- class: 1
RULES;

page_header('Model', 'model_page.php');
$cm = METRICS['confusion_matrix_test'];
?>
<h1>Model &mdash; Decision Tree</h1>
<p>Decision Tree classifier: criterion <code>gini</code>, <code>max_depth=5</code>,
   <code>min_samples_leaf=10</code>. Split 70/15/15 (train 1,400 / validation 300 / test 300).</p>

<section class="cards">
  <div class="card"><div class="stat">97.29%</div><div class="label">CV Accuracy (5-fold)</div></div>
  <div class="card"><div class="stat">95.33%</div><div class="label">Test Accuracy</div></div>
  <div class="card"><div class="stat">95.95%</div><div class="label">Test Precision</div></div>
  <div class="card"><div class="stat">94.67%</div><div class="label">Test Recall</div></div>
  <div class="card"><div class="stat">95.30%</div><div class="label">Test F1-Score</div></div>
</section>

<h2>Confusion Matrix (test set, n = 300)</h2>
<table class="cm">
  <thead><tr><th></th><th>Predicted Empty</th><th>Predicted Occupied</th></tr></thead>
  <tbody>
    <tr><th>Actual Empty</th><td class="cm-tn"><?= $cm[0][0] ?> (TN)</td><td class="cm-fp"><?= $cm[0][1] ?> (FP)</td></tr>
    <tr><th>Actual Occupied</th><td class="cm-fn"><?= $cm[1][0] ?> (FN)</td><td class="cm-tp"><?= $cm[1][1] ?> (TP)</td></tr>
  </tbody>
</table>
<p>144 of 150 empty rooms and 142 of 150 occupied rooms were classified correctly.</p>

<h2>Feature Importance</h2>
<ul>
  <li><strong>Sound_dB &mdash; 90.06%</strong>: sound level is by far the strongest signal; a quiet room is usually empty.</li>
  <li><strong>Light_Lux &mdash; 9.94%</strong>: light helps, especially in low-light cases where sound decides.</li>
</ul>

<h2>Decision Rules (learned tree)</h2>
<pre class="rules"><?= esc($rules) ?></pre>
<?php page_footer(); ?>
