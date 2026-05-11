<?php
namespace app\Controller;
use app\Model\PostModel;
use app\Model\CommentModel;
use app\Model\GroupModel;
use app\Model\AuthModel;
use app\Controller\Controller;

class HomeController extends Controller
{
    private $postModel,$commentModel,$groupModel,$authModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->commentModel = new CommentModel();
        $this->groupModel = new GroupModel();
        $this->authModel = new AuthModel();
    }

    // this function to load all data of the home page. (groups , posts , comment) -> for the user
    public function index()
    {
        $user = $this->authModel->getCurrentUser();
        if (!$user) {
            $this->redirect('login');
            exit;
        }
        $posts = $this->postModel->getAllPost();
        $allGroups = $this->groupModel->getAllGroupsforUsers($user['ID']);
        foreach ($posts as &$post) {
            $post['comments'] = $this->commentModel->getCommentsByPost($post['Post_ID']);
        }
        $this->view('home', [
            'user' => $user,
            'posts' => $posts,
            'allGroups' => $allGroups
        ]);
    }
}