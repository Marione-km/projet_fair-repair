<?php
require_once __DIR__ . '/../connexionBD/configureBD.php';

function gettouteslesquestions() {
    $pdo = connectDB();
    if(!$pdo){
        return false;
    }

    else{
    $stmt = $pdo->query("SELECT * FROM QUESTION_SECURITE");
    return $stmt->fetchAll();
}
}