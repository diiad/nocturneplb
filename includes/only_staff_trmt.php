<?php
// Accès gestionnaire, admin et super admin
require_once __DIR__ . '/roles.php';
if (!est_staff()) {
    header('Location: /dashboard?error=Accès refusé');
    exit();
}
?>
