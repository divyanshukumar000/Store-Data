<?php
require_once __DIR__ . '/../includes/functions.php';

// If already logged in
if (isLoggedIn()) {

    if (!empty($_GET['next'])) {
        header("Location: " . $_GET['next']);
    } else {
        if (isrole()) {
            header("Location: /My_Shop/role/add_product.php");
        } else {
            header("Location: /My_Shop/pages/home.php");
        }
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $con->prepare("SELECT id, name, password, role FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        $dbPass = trim($user['password']);

        if (password_verify($pass, $dbPass) || $pass === $dbPass) {

            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'] ?: 'user';

            if (!empty($_POST['next'])) {
                header("Location: " . $_POST['next']);
            } elseif (!empty($_GET['next'])) {
                header("Location: " . $_GET['next']);
            } else {
                if ($_SESSION['role'] === 'role') {
                    header("Location: /My_Shop/role/add_product.php");
                } else {
                    header("Location: /My_Shop/pages/home.php");
                }
            }
            exit;
        }
    }

    $error = "Invalid credentials.";
}

include __DIR__ . '/../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="form">
<h2>Login</h2>
<?php if(isset($error)) echo "<p style='color:red'>".esc($error)."</p>"; ?>

<form method="POST">
    <input class="input" type="email" name="email" placeholder="Email" required> <br>
    <input class="input" type="password" name="password" placeholder="Password" required><br>

    <?php
    if (!empty($_GET['next'])) {
        echo '<input type="hidden" name="next" value="'.esc($_GET['next']).'">';
    }
    ?>

    <button class="btn" type="submit">Login</button>
</form>

</div>
</body>
</html>


<?php include __DIR__ . '/../includes/footer.php'; ?>
