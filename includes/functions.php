<?php
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function validateInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>