<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $patient_id = $_GET['delete'];

   
    $stmt1 = $pdo->prepare("DELETE FROM consultations WHERE patient_id = ?");
    $stmt1->execute([$patient_id]);

    $stmt2 = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
    $stmt2->execute([$patient_id]);

    header("Location: landing.php");
    exit();
}
?>