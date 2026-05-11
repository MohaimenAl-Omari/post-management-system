<?php
namespace app\Controller;
use app\Model\CommentModel;
use app\Controller\Controller;
class CommentController extends Controller
{
    private $commentModel;

    public function __construct()
    {
        $this->commentModel = new CommentModel();
    }

    // this function to controller the adding of comment by the user
    public function addComment()
    {
        header('Content-Type: application/json');
        $content = trim($_POST['content']);
        $user_id = $_POST['user_id'] ?? null;
        $postID = $_POST['post_id'] ?? null;
        if (empty($content)) {
            echo json_encode(['error' => 'comment content is required']);
            return;
        }
        if (empty($postID) || empty($user_id)) {
            echo json_encode(['error' => 'Post ID or User ID is required']);
            return;
        }
        $data = [
            'user_id' => $user_id,
            'post_id' => $postID,
            'content' => $content
        ];
        $result = $this->commentModel->addComment($data);
        echo json_encode($result);
        exit;
    }

    // this function to controller the editing of comment by the user
    public function editComment()
    {
        header('Content-Type: application/json');
        $content = trim($_POST['content']);
        $commentID = $_POST['comment_id'];
        if (empty($content)) {
            echo json_encode(['error' => 'comment content is required']);
        }
        if (empty($commentID)) {
            echo json_encode(['error' => 'comment ID is required']);
        }
        $data = [
            'comment_id' => $commentID,
            'content' => $content,
            'user_id' => $_POST['user_id'] 
        ];
        $result = $this->commentModel->editComment($data);
        echo json_encode($result);
        exit;
    }

    // this function to controller the deleteing of comment by the user
    public function deleteComment()
    {
        header('Content-Type: application/json');
        $commentId = $_POST['comment_id'];
        if (!$commentId) {
            return ['success' => false, 'error' => 'Missing comment_id'];
        }
        $result = $this->commentModel->deleteComment($commentId);
        echo json_encode($result);
        exit;
    }

    // this function to get the comment for each post in home page
    public function getCommentsByPost()
    {
        $postID = $_POST['post_id'];
        if (empty($postID)) {
            echo json_encode(['error' => 'Post ID required']);
        }
        $this->commentModel->getCommentsByPost($_POST['post_id']);
        exit;
    }
}
