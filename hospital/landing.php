<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require 'config.php';
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';
?>

<h2>HealthyCare Hospital</h2>

<?php
$editUser = null;

if (isset($_GET['edit'])) {
  $patient_id = $_GET['edit'];
  $stmt = $pdo->prepare("SELECT p.*, c.doctor_name, c.consultation_date, c.diagnosis, c.treatment 
                         FROM patients p 
                         INNER JOIN consultations c ON p.patient_id = c.patient_id 
                         WHERE p.patient_id = ?");
  $stmt->execute([$patient_id]);
  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h3><?= $editUser ? 'Update Patient' : 'Add Patient' ?></h3>
<form method="POST">
  <?php if (!empty($editUser)): ?>
    <input type="hidden" name="patient_id" value="<?= $editUser['patient_id'] ?>">
  <?php endif; ?>
<p><strong id="customer">Patient identity</strong></p>

  <label>Full Name:</label>
  <input type="text" name="full_name" value="<?= !empty($editUser) ? $editUser['full_name'] : '' ?>" required><br>

  <label>Age:</label>
  <input type="number" name="age" value="<?= !empty($editUser) ? $editUser['age'] : '' ?>" required><br>

  <label>Gender:</label>
  <input type="text" name="gender" value="<?= !empty($editUser) ? $editUser['gender'] : '' ?>"><br>

  <label>Contact Number:</label>
  <input type="text" name="contact_number" value="<?= !empty($editUser) ? $editUser['contact_number'] : '' ?>"><br>

  <p><strong id="customer">Doctor consult</strong></p>
  <label>Doctor Name:</label>
  <input type="text" name="doctor_name" value="<?= !empty($editUser) ? $editUser['doctor_name'] : '' ?>" required><br>

  <label>Consultation Date:</label>
  <input type="date" name="consultation_date" value="<?= !empty($editUser) ? $editUser['consultation_date'] : '' ?>"><br>

  <label>Diagnosis:</label>
  <input type="text" name="diagnosis" value="<?= !empty($editUser) ? $editUser['diagnosis'] : '' ?>"><br>

  <label>Treatment:</label>
  <input type="text" name="treatment" value="<?= !empty($editUser) ? $editUser['treatment'] : '' ?>"><br>

  <?php if (!empty($editUser)): ?>
    <button type="submit" name="update">Update</button>
    <a href="landing.php" class="cancel-btn">Cancel</a>
  <?php else: ?>
    <button type="submit" name="add">Add</button>
  <?php endif; ?>
</form>

<hr>

<h3>Patient List</h3>
<table border="1" cellpadding="10">
  <tr>
    <th>Patient ID</th>
    <th>Full Name</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Contact</th>
    <th>Doctor</th>
    <th>Consultation Date</th>
    <th>Diagnosis</th>
    <th>Treatment</th>
    <th>Action</th>
  </tr>

  <?php foreach ($users as $user): ?>
  <tr>
    <td><?= $user['patient_id'] ?></td>
    <td><?= $user['full_name'] ?></td>
    <td><?= $user['age'] ?></td>
    <td><?= $user['gender'] ?></td>
    <td><?= $user['contact_number'] ?></td>
    <td><?= $user['doctor_name'] ?></td>
    <td><?= $user['consultation_date'] ?></td>
    <td><?= $user['diagnosis'] ?></td>
    <td><?= $user['treatment'] ?></td>
    <td>
      <a href="?edit=<?= $user['patient_id'] ?>">Edit</a>
      <a href="?delete=<?= $user['patient_id'] ?>">Delete</a>
    </td>
  </tr>
<?php endforeach; ?>
</table>
  
</body>
</html>
