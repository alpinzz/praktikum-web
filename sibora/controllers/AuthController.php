<?php
require_once __DIR__ . '/../config/database.php';

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $_SESSION['error'] = 'Email dan password harus diisi';
                header('Location: /sibora/login.php');
                exit;
            }

            global $conn;
            $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM admin WHERE email = ?");
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if ($user) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_email'] = $email;
                header('Location: /sibora/admin/dashboard.php');
                exit;
            } else {
                $_SESSION['error'] = 'Email atau password salah';
                header('Location: /sibora/login.php');
                exit;
            }
        } else {
            require_once __DIR__ . '/../views/auth/login.php';
        }
    }

    public function logout() {
        session_destroy();
        header('Location: /sibora/login.php');
        exit;
    }
}
?>

