<?php
// Met un numéro de mobile français au format stocké en base : 0612345678.
// Accepte les espaces, points, tirets, parenthèses et les préfixes +33 / 0033 / 33.
// Renvoie null si ce n'est pas un mobile français (06 ou 07).
function normaliser_telephone(string $saisie): ?string
{
    $chiffres = preg_replace('/\D+/', '', $saisie);

    if (str_starts_with($chiffres, '0033')) {
        $chiffres = substr($chiffres, 4);
    } elseif (str_starts_with($chiffres, '33') && in_array(strlen($chiffres), [11, 12], true)) {
        $chiffres = substr($chiffres, 2);
    }
    // +33 (0)6… : le 0 entre parenthèses reste après le préfixe
    if (strlen($chiffres) === 10 && $chiffres[0] === '0') {
        $chiffres = substr($chiffres, 1);
    }

    return preg_match('/^[67][0-9]{8}$/', $chiffres) ? '0' . $chiffres : null;
}
