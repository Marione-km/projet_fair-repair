<?php
session_start();
require_once 'session.php';
require_once __DIR__ . '/controlleur/traitementrendezvous.php';

traiterAnnulationClient();
?>