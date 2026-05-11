<?php
namespace app\Controller;
use app\Model\AdminUsers;
use app\Controller\Controller;
use includes\Helper;

class AdminUserController extends Controller
{
    private $adminUser, $helper;
    public function __construct()
    {
        $this->adminUser = new AdminUsers();
        $this->helper = new Helper();
    }

    // this function to make the admin controller the adding of the user
    public function addUser()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'POST request required']);
            return;
        }

        $validationErrors = $this->helper->CreateUserValidation(array_merge($_POST, $_FILES));
        if (!empty($validationErrors)) {
            echo json_encode(['success' => false, 'error' => implode(", ", $validationErrors)]);
            return;
        }

        $result = $this->adminUser->createUser($_POST, $_FILES);
        echo json_encode($result);
    }

    // this function to make the admin controller the editing of the user
    public function editUser()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view('admin_dashbored', ['The request must be POST method']);
            return false;
        }
        if ($this->adminUser->editUser($_POST, $_FILES)) {
            $this->redirect('admin_dashbored');
        }
        exit;
    }

    // this function to make the admin controller the deleteing of the user
    public function deleteUser()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'error' => 'POST request required']);
            return false;
        }
        if (!isset($_POST['user_id']) || !is_numeric($_POST['user_id'])) {
            echo json_encode(['success' => false, 'error' => 'Invalid or missing user_id']);
            exit;
        }
        $this->adminUser->deleteUser($_POST['user_id']);
        exit;
    }

    // this function to make the admin controller the view of the users (can view only users with out admin)
    public function viewUsers()
    {
        $res = $this->adminUser->viewUser();
        if ($res) {
            $this->view('admin_dashbored', [
                'admin' => $_SESSION['user_data'],
                'users' => $res
            ]);
        }
        $this->view('admin_dashbored', [
            'error' => $_SESSION['errors'],
        ]);
    }
}
