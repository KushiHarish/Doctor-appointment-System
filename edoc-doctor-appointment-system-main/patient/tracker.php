<<?php
session_start();
if(!isset($_SESSION['pid'])){
  header('location:../login.php');
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Health Tracker</title>
  <style>
    .options-container {
      display: flex;
      gap: 30px;
      padding: 50px;
    }
    .option-card {
      display: block;
      width: 250px;
      padding: 20px;
      text-decoration: none;
      color: #333;
      background-color: #f9f9f9;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      text-align: center;
      transition: 0.3s ease;
    }
    .option-card:hover {
      background-color: #e0f7fa;
      transform: translateY(-5px);
    }
    .option-card h3 {
      margin-bottom: 10px;
      color: #00796b;
    }
  </style>
</head>
<body>

  <h2 style="text-align:center; margin-top:30px;">Your Health Tracker</h2>

  <div class="options-container">
  <a href="http://localhost/edoc-doctor-appointment-system-main/patient/fitness_form.php" class="option-card">
    <h3>Fitness Recommendation & Tracker</h3>
    <p>Get fitness plans based on your health.</p>
  </a>
  <a href="http://localhost/edoc-doctor-appointment-system-main/patient/yoga_form.php" class="option-card">
    <h3>Yoga Suggestions</h3>
    <p>Personalized yoga routines for your condition.</p>
  </a>
  <a href="http://localhost/edoc-doctor-appointment-system-main/patient/nutrition_form.php" class="option-card">
    <h3>Nutrition & Diet Tracker</h3>
    <p>Customized diet plans for better health.</p>
  </a>
</div>


</body>
</html>
