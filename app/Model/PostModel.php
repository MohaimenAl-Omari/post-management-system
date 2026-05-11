<?php

namespace app\Model;

use app\Model\Model;
use PDO;
use Exception;
use PDOException;

class PostModel extends Model
{
    public function __construct() {
        parent::__construct();
    }

    // this funcion to make the validation for the post.
    public function postValidation($data)
    {
        $errors = [];
        $content = trim($data['content'] ?? '');

        if ($content === '') {
            $errors[] = "Post content cannot be empty.";
        }

        if (strlen($content) > 5000) {
            $errors[] = "Post content is too long (max 5000 characters).";
        }

        return ['errors' => $errors, 'data' => $data];
    }

    // this function to do the functionlity of the adding the post by the user.
    public function addPost(array $data)
    {
        $postValidation = $this->postValidation($data);
        if (!empty($postValidation['errors'])) {
            return ['success' => false, 'errors' => $postValidation['errors']];
        }
        $data = $postValidation['data'];
        $created_at = date('Y-m-d H:i:s');

        try {
            $stmt = $this->db->prepare("INSERT INTO `Post`(`User_ID`, `content`, `Created_at`) VALUES (:userID, :content, :created)");
            $stmt->bindParam(':userID', $data['user_id']);
            $stmt->bindParam(':content', $data['content']);
            $stmt->bindParam(':created', $created_at);
            $stmt->execute();
            $postId = $this->db->lastInsertId();
            $stmt2 = $this->db->prepare("SELECT `Username`,`Photo` FROM `Users` WHERE `ID`=:userID");
            $stmt2->bindParam(':userID', $data['user_id']);
            $stmt2->execute();
            $user = $stmt2->fetch(PDO::FETCH_ASSOC);
            return [
                'success' => true,
                'post_id' => $postId,
                'content' => htmlspecialchars($data['content']),
                'created_at' => $created_at,
                'username' => htmlspecialchars($user['Username'] ?? 'Unknown'),
                'photo' => htmlspecialchars($user['Photo'] ?? 'default-avatar.png')
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }

    // this function to do the functionlity of the editing the post by the user or the admin.
    public function editPost($data)
    {
        $postValidation = $this->postValidation($data);
        if (!empty($postValidation['errors'])) {
            return [
                'success' => false,
                'errors' => $postValidation['errors']
            ];
        }
        $postId = $postValidation['data']['post_id'];
        $content = $postValidation['data']['content'];
        $updated_at = date('Y-m-d H:i:s');
        try {
            $sql = "UPDATE `Post` SET `content`=:content, `updated_at`=:updated_at  WHERE `Post_ID`=:id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $postId);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':updated_at', $updated_at);
            $stmt->execute();
            return [
                'success' => true,
                'message' => 'Post edited successfully',
                'updated_at' => $updated_at,
                'content' => htmlspecialchars($content)
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Internal server error: ' . $e->getMessage()
            ];
        }
    }

    // this function to do the functiionlity of the deleteting the post by the admin or the user.
    public function deletePost($postId)
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM `Post` WHERE `Post_ID` = :id");
            $stmt->bindParam(":id", $postId);
            $stmt->execute();
            return [
                'success' => true,
                'message' => 'Post deleted successfully',
                'post_id' => $postId
            ];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Internal server error'];
        }
    }

    // this function to get the posts for each user (get the user posts).
    public function getUsersPost($UserID)
    {
        try {
            $sql = "SELECT `Post_ID`, `User_ID`, `content`, `Created_at`  FROM `Post` WHERE `User_ID` = :userID 
                    ORDER BY `Created_at` DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(":userID", $UserID);
            $stmt->execute();
            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $posts;
        } catch (PDOException $e) {
            return ['errors' => ['Internal server error. Please try again later.' . $e->getMessage()]];
        }
    }

    // this function to get all posts to view them in the home page.
    public function getAllpost()
    {
        $sql = "SELECT `Post_ID` , `content` , `Created_at` , `Username`, `Photo` ,`User_ID` FROM `Post`
                    JOIN `Users` ON `User_ID` = `ID`
                    ORDER BY `Created_at` DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
