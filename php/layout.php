<?php
// Shared page header/footer (same look as the web demo: cream + dark green).
declare(strict_types=1);

function page_header(string $title, string $active): void
{
    $nav = [
        'index.php' => 'Home', 'predict.php' => 'Predict', 'history.php' => 'History',
        'dataset.php' => 'Dataset', 'model_page.php' => 'Model', 'about.php' => 'About',
    ];
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 32 32\'%3E%3Crect width=\'32\' height=\'32\' rx=\'6\' fill=\'%23123f2b\'/%3E%3Ctext x=\'16\' y=\'23\' font-size=\'18\' text-anchor=\'middle\' fill=\'%23fdfcf8\' font-family=\'Georgia\'%3ER%3C/text%3E%3C/svg%3E">'
        . '<title>' . esc($title) . ' &mdash; RoomGuard</title>'
        . '<link rel="stylesheet" href="assets/style.css"></head><body>'
        . '<header class="topbar"><div class="container topbar-inner">'
        . '<a class="brand" href="index.php">&#127968; RoomGuard</a><nav>';
    foreach ($nav as $file => $label) {
        $cls = ($file === $active) ? ' class="active"' : '';
        echo '<a href="' . $file . '"' . $cls . '>' . $label . '</a>';
    }
    echo '</nav></div></header><main class="container">';
    if (!empty($_SESSION['flash'])) {
        foreach ($_SESSION['flash'] as $f) {
            echo '<div class="flash flash-' . esc($f['type']) . '">' . esc($f['message']) . '</div>';
        }
        $_SESSION['flash'] = [];
    }
}

function page_footer(): void
{
    echo '</main><footer class="footer"><div class="container">'
        . 'RoomGuard &mdash; Room occupancy classification with a Decision Tree '
        . 'on smartphone ambient sensors (Light &amp; Sound). '
        . 'Dataset: UCI Room Occupancy Estimation (864) + Phyphox private recordings.'
        . '</div></footer></body></html>';
}
