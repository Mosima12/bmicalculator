
<!DOCTYPE html>
<html>
<head>
<title>BMI Results</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container result">

<?php

$first = $_POST["first_name"];
$last = $_POST["last_name"];
$age = $_POST["age"];
$weight = $_POST["weight"];
$height = $_POST["height"]/100;

$bmi = $weight / ($height*$height);
$bmi = round($bmi,2);

?>

<h1>BMI Result</h1>

<p><strong>Name:</strong> <?php echo $first." ".$last; ?></p>
<p><strong>Age:</strong> <?php echo $age; ?></p>
<p><strong>Weight:</strong> <?php echo $weight; ?> kg</p>
<p><strong>Height:</strong> <?php echo $_POST["height"]; ?> cm</p>

<h2>Your BMI: <?php echo $bmi; ?></h2>

<?php

if ($bmi < 18.5){
echo "<p>Status: Underweight</p>";
}
elseif ($bmi < 25){
echo "<p>Status: Normal weight</p>";
}
elseif ($bmi < 30){
echo "<p>Status: Overweight</p>";
}
else{
echo "<p>Status: Obese</p>";
}

?>

<a href="index.php">Calculate Again</a>

</div>

</body>
</html>