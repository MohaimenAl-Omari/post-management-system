<?php
namespace app\Controller;
use app\Model\PostModel;
use app\Controller\Controller;

class PostController extends Controller
{
    private $postModel;

    public function __construct()
    {
        $this->postModel = new PostModel();
    }

    // this function to controller the adding the post by the user
    public function addPost()
    {
        header('Content-Type: application/json');
        $userId = $_POST['user_id'] ?? null;
        $content = trim($_POST['content']);
        if (!$userId) {
            echo json_encode(['success' => false, 'message' => 'User ID required']);
            return;
        }
        if (empty($content)) {
            echo json_encode(['success' => false, 'message' => 'Post content required']);
            return;
        }
        $data = [
            'user_id' => $userId,
            'content' => $content
        ];
        $result = $this->postModel->addPost($data);
        echo json_encode($result);
        exit;
    }

    // this function to controller the editing the post by the user or the admin
    public function editPost()
    {
        header('Content-Type: application/json');
        $postId = $_POST['post_id'];
        $content = trim($_POST['content']);
        if (!$content) {
            echo json_encode(['success' => false, 'message' => 'Post content required']);
            return;
        }
        if (!$postId) {
            echo json_encode(['success' => false, 'message' => 'Post ID required']);
            return;
        }
        $data = [
            'post_id' => $postId,
            'content' => $content
        ];
        $result = $this->postModel->editPost($data);
        echo json_encode($result);
        exit;
    }

    // this function to controller the deleteing the post by the user or the admin
    public function deletePost()
    {
        header('Content-Type: application/json');
        $postId = $_POST['post_id'];
        if (empty($postId)) {
            echo json_encode(['success' => false, 'message' => 'Post ID required']);
            return;
        }
        $result = $this->postModel->deletePost($postId);
        echo json_encode($result);
        exit;
    }

    // this function to controlling the get of all post for the user 
    public function getUserPost()
    {
        $userID = $_POST['user_id'] ?? null;
        if (empty($userID)) {
            echo json_encode(['success' => false, 'message' => 'User ID required']);
            return;
        }
        $userStmt = $this->postModel->getUserById($userID);
        if (!$userStmt) {
            echo json_encode(['success' => false, 'message' => 'User not found']);
            return;
        }
        $res = $this->postModel->getUsersPost($userID);
        $this->view('MyPost', ['posts' => $res, 'user' => $userStmt]);
        exit;
    }
}