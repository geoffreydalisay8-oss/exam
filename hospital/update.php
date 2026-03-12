<?php
require 'config.php';

if (isset($_POST['update'])) {
    $patient_id = $_POST['patient_id'];
    
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $contact_number = $_POST['contact_number'];

    $doctor_name = $_POST['doctor_name'];
    $consultation_date = $_POST['consultation_date'];
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];

    // Update Table 1 (Parent)
    $stmt = $pdo->prepare("UPDATE patients SET full_name = ?, age = ?, gender = ?, contact_number = ? WHERE patient_id = ?");
    $stmt->execute([$full_name, $age, $gender, $contact_number, $patient_id]);

    // Update Table 2 (Child)
    $stmt2 = $pdo->prepare("UPDATE consultations SET doctor_name = ?, consultation_date = ?, diagnosis = ?, treatment = ? WHERE patient_id = ?");
    $stmt2->execute([$doctor_name, $consultation_date, $diagnosis, $treatment, $patient_id]);

    header("Location: landing.php");
    exit();
}
?>