<?php
namespace app\Controller;
use app\Model\PostModel;
use app\Model\GroupModel;
use app\Model\AuthModel;
use app\Controller\Controller;
use app\Model\Model;
class AdminDashboredController extends Controller
{
    private $postModel;
    private $groupModel;
    private $authModel;
    private $model;

    public function __construct()
    {
        $this->model = new Model();
        $this->postModel = new PostModel();
        $this->groupModel = new GroupModel();
        $this->authModel = new AuthModel();
    }

    // this function to load all data of the dash_bored page. (groups , users , posts , comment) -> for the admin
    public function index()
    {
        $user = $this->authModel->getCurrentUser();
        if (!$user || $user['Role'] !== 'admin') {
            header("Location: /NewLoginProject22/auth/login");
            exit;
        }
        $users = $this->model->getAllUsers();
        $posts = $this->postModel->getAllPost() ?? [];
        $groups = $this->groupModel->getAllGroups() ?? [];
        $this->view('admin_dashbored', [
            'user' => $user,
            'users' => $users,
            'posts' => $posts,
            'groups' => $groups
        ]);
    }
}