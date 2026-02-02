<?php
// Valida il formato dell'indirizzo email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Verifica che la password rispetti i requisiti minimi di sicurezza
function validatePasswordFormat($password) {
    $hasLetter = preg_match('/[a-zA-Z]/', $password);
    $hasNumber = preg_match('/[0-9]/', $password);
    $hasSpecial = preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password);
    return $hasLetter && $hasNumber && $hasSpecial && strlen($password) >= 8;
}

// Controlla che tutti i campi forniti non siano vuoti
function validateNotEmpty($fields) {
    foreach ($fields as $field) {
        if (empty(trim($field))) return false;
    }
    return true;
}

// Verifica che la data sia valida e compresa negli ultimi 100 anni
function validateDateInRange($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) return false;

    $oggi = new DateTime();
    $centanniFa = (new DateTime())->modify('-100 years');

    return $d <= $oggi && $d >= $centanniFa;
}

// Verifica che due valori coincidano e non siano vuoti
function validateIdentical($val1, $val2) {
    return $val1 === $val2 && !empty($val1);
}
?>