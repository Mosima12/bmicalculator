<!DOCTYPE html>
<html>
<head>
<title>BMI Calculator</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>BMI Calculator</h1>

<form method="POST" action="results.php">

<label>First Name</label>
<input type="text" name="first_name" required>

<label>Last Name</label>
<input type="text" name="last_name" required>

<label>Age</label>
<input type="number" name="age" required>

<label>Weight (kg)</label>
<input type="number" name="weight" required>

<label>Height (cm)</label>
<input type="number" name="height" required>

<input type="submit" value="Calculate BMI">

</form>

</div>

</body>
</html>