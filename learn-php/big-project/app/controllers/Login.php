<?php

class Login extends Controller
{
    public function index()
    {
        $this->view('includes/header');
        $this->view('auth/login');
        $this->view('includes/footer');
    }

    public function login()
    {
        if (isset($_POST['login'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // var_dump($username, $password);

            $data['login'] = $this->model('LoginModel')->getLogin($username, $password);
            // var_dump($data['login']);
            session_start();
            if ($data['login'] == NULL) {
                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit;
            } else {
                foreach ($data['login'] as $row) {
                    $_SESSION['login'] = $row['username'];
                    header('Location:' . BASEURL . '/dashboard');
                }
            }
        }
    }
}
