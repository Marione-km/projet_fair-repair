<?php

require_once 'session.php';

if (isset($_SESSION['user_id'])) {
    header('Location: tableauboard.php');
    exit;
}
require_once __DIR__ . '/controlleur/traitementuser.php';
traiterinscription();

?>