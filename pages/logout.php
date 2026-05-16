<?php
require_once '../includes/Session.php';
Session::demarrer();
Session::deconnecter();
header('Location: ../index.php');
exit;
?>