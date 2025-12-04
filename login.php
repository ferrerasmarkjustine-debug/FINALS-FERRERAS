<?php
session_start();
include 'functions/login.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = findUser($username, $password);
    if ($user) {
        $_SESSION['id'] = $user['user_id'];
        $_SESSION['user'] = $user['username'];

        header("Location: index.php");
        exit();
    } else {
        echo "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php
    include 'components/head.php'
?>
<body>
    <div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
        <form method="post" class="p-4 rounded bg-white shadow-sm" style="width: 100%; max-width: 380px;">
            <h4 class="text-center mb-4 fw-semibold">Login</h4>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="showPass" onclick="togglePassword()">
                <label class="form-check-label" for="showPass">Show password</label>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="login">
                Login
            </button>
        </form>
    </div>

    <script>
    function togglePassword() {
        let passField = document.getElementById("password");

        if (passField.type === "password") {
            passField.type = "text";
        } else {
            passField.type = "password";
        }
    }
    </script>
</body>
</html>