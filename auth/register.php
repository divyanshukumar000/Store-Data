<?php
// auth/register.php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if (!$name || !$email || !$pass) {
        $error = "Sab fields bhar dijiye.";
    } else {

        // Check if email exists
        $stmt = $con->prepare("SELECT id FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email pehle se registered hai.";
        } else {
            // Password hashing OK
            $hash = password_hash($pass, PASSWORD_BCRYPT);

            $stmt2 = $con->prepare("INSERT INTO user (name, email, password) VALUES (?, ?, ?)");
            $stmt2->bind_param("sss", $name, $email, $hash);

            if ($stmt2->execute()) {
                // FIXED REDIRECT PATH
                header("Location: /My_Shop/auth/login.php?registered=1");
                exit;
            } else {
                $error = "Registration failed.";
            }

            $stmt2->close();
        }

        $stmt->close();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<h2>Register</h2>
<div class="form">
  <?php if(isset($error)) echo "<p style='color:red'>".esc($error)."</p>"; ?>

  <form method="POST">
    <input class="input" type="text" name="name" placeholder="Full name" required>
    <input class="input" type="email" name="email" placeholder="Email" required>
    <input class="input" type="password" name="password" placeholder="Password" required>
    <button class="btn" type="submit">Register</button>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>