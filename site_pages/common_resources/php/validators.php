<?php
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validatePasswordFormat($password) {
    $hasLetter = preg_match('/[a-zA-Z]/', $password);
    $hasNumber = preg_match('/[0-9]/', $password);
    $hasSpecial = preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password);
    return $hasLetter && $hasNumber && $hasSpecial && strlen($password) >= 8;
}

function validateNotEmpty($fields) {
    foreach ($fields as $field) {
        if (empty(trim($field))) return false;
    }
    return true;
}

function validateDateInRange($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) return false;

    $oggi = new DateTime();
    $centanniFa = (new DateTime())->modify('-100 years');

    return $d <= $oggi && $d >= $centanniFa;
}

function validateIdentical($val1, $val2) {
    return $val1 === $val2 && !empty($val1);
}
?>