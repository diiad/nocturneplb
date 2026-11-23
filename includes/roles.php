<?php
// Rôles des comptes (colonne user.role).
// Super admin = admin + suppression d'éléments du journal + gestion des autres super admins.

const ROLE_MEMBRE = 0;
const ROLE_ADMIN = 1;
const ROLE_GESTIONNAIRE = 2;
const ROLE_SUPER_ADMIN = 3;

function role_session(): int
{
    return (int) ($_SESSION['role'] ?? ROLE_MEMBRE);
}

/** Admin ou super admin. */
function est_admin(?int $role = null): bool
{
    return in_array($role ?? role_session(), [ROLE_ADMIN, ROLE_SUPER_ADMIN], true);
}

function est_super_admin(?int $role = null): bool
{
    return ($role ?? role_session()) === ROLE_SUPER_ADMIN;
}

/** Tout le staff : gestionnaire, admin, super admin. */
function est_staff(?int $role = null): bool
{
    return in_array($role ?? role_session(), [ROLE_ADMIN, ROLE_GESTIONNAIRE, ROLE_SUPER_ADMIN], true);
}
