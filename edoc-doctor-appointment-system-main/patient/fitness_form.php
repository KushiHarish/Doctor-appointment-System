<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Fitness Health Details</title>
</head>
<body>
  <h2>Enter Your Health Details</h2>
  <form action="fitness_result.php" method="POST">
    <label>Current Health Condition:</label>
    <select name="condition">
      <option value="good">Good</option>
      <option value="moderate">Moderate</option>
      <option value="poor">Poor</option>
    </select><br><br>

    <label>Existing Diseases:</label><br>
    <input type="checkbox" name="diseases[]" value="diabetes"> Diabetes<br>
    <input type="checkbox" name="diseases[]" value="bp"> Blood Pressure<br>
    <input type="checkbox" name="diseases[]" value="obesity"> Obesity<br>
    <input type="checkbox" name="diseases[]" value="hormonal"> Hormonal Conditions<br><br>

    <button type="submit">Submit</button>
  </form>
</body>
</html>
