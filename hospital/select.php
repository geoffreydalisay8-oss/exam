<?php
require 'config.php';

$sql = "SELECT p.patient_id, p.full_name, p.age, p.gender, p.contact_number, 
               c.doctor_name, c.consultation_date, c.diagnosis, c.treatment 
        FROM patients p
        INNER JOIN consultations c ON p.patient_id = c.patient_id";

$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>