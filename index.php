<?php
/**
 * Entry point: Cloaking routes bots to white label (Apex Solutions), humans to black label (Easy Play).
 * Use ?preview=white to force white label for testing.
 */
require_once 'includes/db.php';
require_once 'includes/cloak.php';

$show_white = cloak_should_show_white();

if ($show_white) {
    if (!empty($_GET['blog'])) {
        $_GET['post'] = $_GET['blog'];
        include 'project_white/blog.php';
    } else {
        include 'project_white/index.php';
    }
    exit;
}

// Black label: set human cookie so future requests are trusted (HttpOnly, 1 year)
if (!headers_sent()) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
    setcookie('_clk_h', '1', time() + 86400 * 365, '/', '', $secure, true);
}
include 'project_black/home.php';
