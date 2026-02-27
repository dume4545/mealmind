<?php

function sanitize(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function isEmailValid(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
