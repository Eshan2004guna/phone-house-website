<?php
session_start();
require_once "db.php";

$message = "";
$success = $_GET["success"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $message = "All fields are required.";
    } else {
        $sql = "SELECT id, name, email, password, role FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["user_role"] = $user["role"];

                header("Location: index.php");
                exit();
            } else {
                $message = "Invalid password.";
            }
        } else {
            $message = "User not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - PhoneHub</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">
    <h1 class="text-3xl font-bold text-center mb-2">Welcome Back</h1>
    <p class="text-center text-slate-500 mb-6">Login to your account</p>

    <?php if (!empty($success)): ?>
      <div class="mb-4 bg-green-100 text-green-700 p-3 rounded-xl"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
      <div class="mb-4 bg-red-100 text-red-700 p-3 rounded-xl"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="email" name="email" placeholder="Email" class="w-full border border-slate-300 rounded-xl px-4 py-3" required>
      <input type="password" name="password" placeholder="Password" class="w-full border border-slate-300 rounded-xl px-4 py-3" required>

      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold">
        Login
      </button>
    </form>

    <p class="text-center text-slate-600 mt-6">
      Don’t have an account?
      <a href="signup.php" class="text-blue-600 font-semibold">Sign Up</a>
    </p>
  </div>
</body>
</html>