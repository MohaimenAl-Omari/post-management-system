<?php
namespace app\Controller;
use app\Model\AuthModel;
use includes\Helper;
use app\Controller\Controller;
use app\Model\Model;

class AuthController extends Controller
{
    private $authmodel;
    private $helper;

    public function __construct()
    {
        $this->authmodel = new AuthModel();
        $this->helper = new Helper();
    }

    // this function to get the view of the SginUp
    public function getSignup()
    {
        $this->view('register');
    }

    // this function to make the functionllaity of the SginUp
    public function postSignup()
    {
        $data = array_merge($_POST, $_FILES);
        $validationErrors = $this->helper->signupValidation($data);
        if (!empty($validationErrors)) {
            $this->view('register', $validationErrors);
            return;
        }
        $res = $this->authmodel->sginUp($data);
        if ($res){
            $this->view('login');
        }
    }

    // this function to get the view of the Login
    public function getLogin(): void
    {
        $model = new Model();
        if (isset($_SESSION['user_data'])) {
            var_dump('asd');
            $role = ($_SESSION['user_data']['Role'] === 'user') ? 'home' : 'admin_dashbored';
            $this->redirect( $role);
        }
        if (isset($_COOKIE['remember_token'])) {
            $user = $model->getUserByToken($_COOKIE['remember_token']);
            if ($user) {
                $_SESSION['user_data'] = $user;
                $role = ($_SESSION['user_data']['Role'] === 'user') ? 'home' : 'admin_dashbored';
                $this->redirect( $role);
            }
        }
        $this->view( 'login');
    }

    // this function to make the functionllaity of the Login
    public function postLogin()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember_token']);
        $validationErrors = $this->helper->validateLogin($email, $password);
        if (!empty($validationErrors)) {
            $_SESSION['errors'] = $validationErrors;
            return $this->view('login');
        }
        $success = $this->authmodel->login($email, $password, $remember);
        if ($success) {
            $user = $this->authmodel->getCurrentUser();
            $_SESSION['user_data'] = $user;
            $role =  $user['Role'];
            $redirectPath = ($role === "admin") ? 'admin_dashbored' : 'home';
            return $this->redirect($redirectPath);
        }
        return $this->view('login');
    }

    // his function to make the functionllaity of the Logout
    public function logout()
    {
        setcookie('remember_token', '', time() - 3600, path: '/');
        session_destroy();
        return $this->redirect('login');
    }
}