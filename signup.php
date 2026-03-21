<?php
session_start();
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } else {
        $checkSql = "SELECT id FROM users WHERE email = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $message = "Email already exists.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $name, $email, $hashedPassword);

            if ($stmt->execute()) {
                header("Location: login.php?success=Account created successfully");
                exit();
            } else {
                $message = "Something went wrong.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up - PhoneHub</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
    <h1 class="text-3xl font-bold text-center mb-2">Create Account</h1>
    <p class="text-center text-slate-500 mb-6">Join PhoneHub</p>

    <?php if (!empty($message)): ?>
      <div class="mb-4 bg-red-100 text-red-700 p-3 rounded-xl"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="text" name="name" placeholder="Full Name" class="w-full border border-slate-300 rounded-xl px-4 py-3" required>
      <input type="email" name="email" placeholder="Email" class="w-full border border-slate-300 rounded-xl px-4 py-3" required>
      <input type="password" name="password" placeholder="Password" class="w-full border border-slate-300 rounded-xl px-4 py-3" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" class="w-full border border-slate-300 rounded-xl px-4 py-3" required>

      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold">
        Sign Up
      </button>
    </form>

    <p class="text-center text-slate-600 mt-6">
      Already have an account?
      <a href="login.php" class="text-blue-600 font-semibold">Login</a>
    </p>
  </div>
</body>
</html>