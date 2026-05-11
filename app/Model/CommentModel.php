<?php
namespace app\Model;
use PDO;
use Exception;
use PDOException;
class CommentModel extends Model
{

    public function __construct()
    {
        parent::__construct();
    }

    // this function is used to mkae the validation for the comment
    public function commentValidation($data)
    {
        $errors = [];
        $content = trim($data['content'] ?? '');
        if ($content === '') {
            $errors[] = "Comment content cannot be empty.";
        }

        if (strlen($content) > 1000) {
            $errors[] = "Comment is too long (max 1000 characters).";
        }
        return ['errors' => $errors, 'data' => $data];
    }

    // this function to do the functionlity of the adding the comment by the user
    public function addComment($data)
    {
        $errors = $this->commentValidation($data)['errors'];
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        $created_at = date('Y-m-d H:i:s');
        try {
            $sql = "INSERT INTO `comment`(`Post_ID`, `User_ID`, `content`, `created_at`) 
                    VALUES (:PostID, :UserID, :content, :created_at)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':PostID', $data['post_id']);
            $stmt->bindParam(':UserID', $data['user_id']);
            $stmt->bindParam(':content', $data['content']);
            $stmt->bindParam(':created_at', $created_at);
            $stmt->execute();
            $commentId = $this->db->lastInsertId();
            $stmt2 = $this->db->prepare("SELECT `Username`,`Photo` FROM `Users` WHERE `ID`=:userID");
            $stmt2->bindParam(':userID', $data['user_id']);
            $stmt2->execute();
            $user = $stmt2->fetch(PDO::FETCH_ASSOC);
            return [
                'success' => true,
                'comment_id' => $commentId,
                'content' => htmlspecialchars($data['content']),
                'username' => htmlspecialchars($user['Username'] ?? 'Unknown'),
                'photo' => htmlspecialchars($user['Photo'] ?? 'default-avatar.png'),
                'created_at' => $created_at,
                'post_id' => $data['post_id']
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // this function to do the functionlity of the editing the comment by the user.
    public function editComment($data)
    {
        $commentId = $data['comment_id'];
        $content = $data['content'];
        $userId = $data['user_id']; 
        $validation = $this->commentValidation($data);
        if (!empty($validation['errors'])) {
            return ['success' => false, 'errors' => $validation['errors']];
        }
        $updated_at = date('Y-m-d H:i:s');
        try {
            $stmt = $this->db->prepare(
                "UPDATE `comment` SET `content` = :content, `updated_at` = :updated_at
                 WHERE `comment_ID` = :commentID AND `User_ID` = :userID"
            );
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':updated_at', $updated_at);
            $stmt->bindParam(':commentID', $commentId);
            $stmt->bindParam(':userID', $userId);
            $stmt->execute();
            if ($stmt->rowCount() === 0) {
                return ['success' => false, 'error' => 'Failed to update comment.'];
            }
            return [
                'success' => true,
                'comment_id' => $commentId,
                'content' => $content,
                'updated_at' => $updated_at
            ];
        } catch (PDOException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // this function to do the functionlity of the deleteing the comment by the user.
    public function deleteComment($commentId)
    {
        try {
            $sql = "DELETE FROM `comment` WHERE `comment_ID` = :commentID";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':commentID', $commentId);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'comment_id' => $commentId];
            } else {
                return ['success' => false, 'error' => 'Not allowed to delete this comment'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // this function to get the comment for each post.
    public function getCommentsByPost($post_id)
    {
        $sql = "SELECT c.comment_ID, c.User_ID AS CommentUserID, c.Post_ID, c.content, c.created_at, c.updated_at,u.Username, u.Photo
                    FROM `comment` c
                    JOIN `Users` u ON c.User_ID = u.ID 
                    WHERE c.Post_ID = :PostID 
                    ORDER BY c.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":PostID", $post_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
