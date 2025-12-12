<?php

$name = $email = ""; 
$errors = []; 
$successMessage = ""; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$name = trim($_POST["name"]); 
	$email = trim($_POST["email"]); 
	$password = $_POST["password"]; 
	$confirmPassword = $_POST["confirm_password"];

	if(empty($name)) {
		$errors['name'] = "Name is required."; 
	}
	if (empty($email)) {
		$errors['email'] = "Email is required."; 
	} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$errors['email'] = "Invalid email format."; 
	}
	if (empty($password)) {
		$errors['password'] = "Password is required."; 
	} else if (strlen($password) < 6) {
		$errors['password'] = "Password must be at least 6 characters."; 
	} elseif (!preg_match('/[@#$%^&*]/', $password)) {
		$errors['password'] = "Password must contain a special character."; 
	}
	if ($password !== $confirmPassword) {
		$errors['confirm_password'] = "Passwords do not match."; 
	}
	if (empty($errors)) {
		$file = "users.json"; 
		if (!file_exists($file)) {
			$errors['file'] = "User storage file not found.";
		} else {
			$jsonData = file_get_contents($file); 
			if ($jsonData === false) {
				$errors['file'] = "Error reading users.json file."; 
			} else {
				$users = json_decode($jsonData, true);
				if (!is_array($users)) {
					$users = [];
				}
				$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
				$newUser = [
					"name" => $name,
					"email" => $email,
					"password" => $hashedPassword
				];
				$users[] = $newUser;
				$jsonData = json_encode($users, JSON_PRETTY_PRINT);
				if (file_put_contents($file, $jsonData) === false) {
					$errors['file'] = "Error writing to users.json.";
				} else {
					$successMessage = "Registration successfull"; 
					$name = $email = "";
				}
			}
		}
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>User Registration</title>
	<style>
		.error { color: red; font-size:14px; }
		.success { color: green; font-size: 16px; margin-bottom: 10px; }
		form { width: 300px; margin: auto; }
		label { font-weight: bold; }
		input { width: 100%; padding: 8px; margin-bottom: 8px; }
	</style>
</head>
<body>
	<h2 style = "text-align:center;">User Registration</h2>

	<?php if ($successMessage): ?>
		<div class = "success"><?= $successMessage ?></div>
	<?php endif; ?>

	<form method = "POST" action = "registration.php">
		<label>Name: </label>
		<input type = "text" name="name" value="<?= htmlspecialchars($name) ?>">
		<div class = "error"><?= $errors['name'] ?? "" ?></div>

		<label>Email: </label>
		<input type = "text" name = "email" value="<?= htmlspecialchars($email) ?>">
		<div class = "error"><?= $errors['email'] ?? "" ?></div>

		<label>Password: </label>
		<input type = "password" name = "password">
		<div class = "error"><?= $errors['password'] ?? "" ?></div>

		<label>Confirm Password:</label>
		<input type = "password" name="confirm_password">
		<div class = "error"><?= $errors['confirm_password'] ?? "" ?></div>
		<div class = "error"><?= $errors['file'] ?? "" ?></div>

		<button type = "submit">Register</button>
	</form>
</body>
</html>
