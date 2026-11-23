<?php
require_once __DIR__ . '/roles.php';
if (!est_admin()) {
    header('Location: /dashboard?error=Accès refusé');
    exit();
}
?>
