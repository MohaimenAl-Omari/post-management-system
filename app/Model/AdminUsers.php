<?php
namespace app\Model;
use PDO;
use Exception;
use PDOException;
use includes\Helper;
class AdminUsers extends Model
{
    private $helper;

    public function __construct()
    {
        parent::__construct();
        $this->helper = new Helper();
    }

    // this function to do the functionality of the adding the user by the admin
    public function createUser(array $data, array $files)
    {
        try {
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $profilePicture = isset($files['profile_picture']) && !empty($files['profile_picture']['name'])
                ? $this->helper->Uploade($files['profile_picture'])
                : 'default.jpeg';

            $sql = "INSERT INTO `Users`(`Email`, `Username`, `Phoenumber`, `Photo`, `Bio`, `Password`, `Role`)
                VALUES (:email, :username, :phonenumber, :image, :bio, :password, :role)";
            $stmt = $this->db->prepare($sql);
            $res = [
                ':email' => $data['email'],
                ':username' => $data['username'],
                ':phonenumber' => $data['phone'] ?? '',
                ':bio' => $data['bio'] ?? '',
                ':password' => $password,
                ':role' => $data['role'],
                ':image' => $profilePicture
            ];
            $stmt->execute($res);
            $userId = $this->db->lastInsertId();

            return [
                'success' => true,
                'user_id' => $userId,
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? '',
                'bio' => $data['bio'] ?? '',
                'role' => $data['role'],
                'photo' => $profilePicture
            ];
        } catch (Exception $e) {
            error_log("GENERAL ERROR: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Failed to create user: ' . $e->getMessage()
            ];
        }
    }

    // this function to do the functionality of the editing the user by the admin
    public function editUser(array $data, array $files)
    {
        try {
            $userId = $data['user_id'];
            $stmt = $this->db->prepare("SELECT `Photo` FROM `Users` WHERE `ID` = :id");
            $stmt->bindParam(':id', $userId);
            $stmt->execute();
            $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
            $profilePicture = $currentUser['Photo'] ?? 'default.jpeg';
            if (isset($files['profile_picture']) && !empty($files['profile_picture']['name'])) {
                if ($profilePicture !== 'default.jpeg' && file_exists(__DIR__ . '/../uploads/' . $profilePicture)) {
                    unlink(__DIR__ . '/../uploads/' . $profilePicture);
                }
                $profilePicture = $this->helper->Uploade($files['profile_picture']);
            }
            $sql = "UPDATE `Users` SET `Username` = :username,`Phoenumber` = :phone, `Photo` = :image, `Bio` = :bio,`Role` = :role
                    WHERE `ID` = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':username', $data['username']);
            $stmt->bindParam(':phone', $data['phone']);
            $stmt->bindParam(':image', $profilePicture);
            $stmt->bindParam(':bio', $data['bio']);
            $stmt->bindParam(':role', $data['role']);
            $stmt->bindParam(':id', $userId);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            error_log("PDO ERROR: " . $e->getMessage());
            return false;
        } catch (Exception $e) {
            error_log("GENERAL ERROR: " . $e->getMessage());
            return false;
        }
    }

    // this function to do the functionality of the deleteing the user by the admin
    public function deleteUser(int $id)
    {
        header('Content-Type: application/json');
        try {
            $sql = "DELETE FROM `Users` WHERE `ID` = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(":id", $id);
            $stmt->execute();
            echo json_encode(['success' => true]);
            return;
        } catch (PDOException $e) {
            error_log('Delete error: ' . $e->getMessage());
            echo json_encode(['success' => false, 'error' => 'Internal server error.' . $e->getMessage()]);
            return;
        }
    }

    // this function to get all the users for the admin --> just users without the admin
    public function viewUser()
    {
        try {
            $sql = "SELECT `ID`, `Email`, `Username`, `Phoenumber`, `Photo`, `Bio`, `Role` FROM `Users` WHERE `Role`='user'";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $users;
        } catch (PDOException $e) {
            error_log('Database error: ' . $e->getMessage());
            $_SESSION['errors'] = ["Internal server error."];
        }
    }
}
