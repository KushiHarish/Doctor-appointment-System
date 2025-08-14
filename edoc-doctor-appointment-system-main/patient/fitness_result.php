<?php
$condition = $_POST['condition'];
$diseases = $_POST['diseases'];

echo "<h2>Your Fitness Recommendation</h2>";

if (in_array("diabetes", $diseases)) {
  echo "<p>- Daily 30 min brisk walk</p>";
}
if (in_array("bp", $diseases)) {
  echo "<p>- Low-intensity yoga and breathing exercises</p>";
}
if (in_array("obesity", $diseases)) {
  echo "<p>- Cardio, cycling, light weight training</p>";
}
if (in_array("hormonal", $diseases)) {
  echo "<p>- Relaxation exercises, strength yoga</p>";
}

if ($condition == "poor") {
  echo "<p>- Start slow. Prioritize rest, walking, light stretches.</p>";
}
elseif ($condition == "moderate") {
  echo "<p>- Mix light cardio and yoga with strength work.</p>";
}
else {
  echo "<p>- Full workout plans including cardio, strength, and mobility exercises.</p>";
}
?>
