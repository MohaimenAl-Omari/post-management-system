<?php
namespace app\Model;
use PDO;
use Exception;
use includes\Helper;
use app\Model\Model;

class AuthModel extends Model
{
    private $helper;

    public function __construct()
    {
        parent::__construct(); 
        $this->helper = new Helper();
    }

    // this function to make the functionlity of the Sginup process by the user
    public function sginUp($data)
    {
        try {
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $profilePicture = $this->helper->Uploade($_FILES['profile_picture']);
            $sql = "INSERT INTO `Users`(`Email`, `Username`, `Phoenumber`, `Photo`, `Bio`, `Password`, `Role`) VALUES (:email,:username,:phonenumber,:image,:bio,:password,:role)";
            $stmt = $this->db->prepare($sql);
            $params = [
                ':email' => $data['email'],
                ':username' => $data['username'],
                ':phonenumber' => $data['phone'],
                ':bio' => $data['bio'],
                ':password' => $password,
                ':role' => $data['role'],
                ':image' => $profilePicture
            ];
            foreach ($params as $param => $value) {
                $stmt->bindValue($param, $value);
            }
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            error_log(message: "ERROR: " . $e->getMessage());
            return false;
        }
    }

    // this function to make the functionlity of the login process by the user
    public function login($email, $password, $remember)
    {
        try {
            $sql = "SELECT * FROM `Users` WHERE `Email` = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(":email", $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$user || !password_verify($password, $user['Password'])) {
                $_SESSION['errors'] = ['Invalid email or password.'];
                return false;
            }
            $_SESSION['user_id'] = $user['ID'];
            if ($remember) {
                $rawToken = bin2hex(random_bytes(16));
                $tokenToStore = hash('sha256', $rawToken . $_SERVER['REMOTE_ADDR']);
                $this->storeRememberToken($user['ID'], $tokenToStore);
                setcookie('remember_token', $tokenToStore, time() + 86400 * 30, "/", "", false, true);
            }
            return true;
        } catch (Exception $e) {
            $_SESSION['errors'] = ['Internal server error.' . $e->getMessage()];
            return false;
        }
    }

    // this function to get the data of the current logged in user (this function mainly used in the remember_me token)
    public function getCurrentUser(): ?array
    {
        if (!isset($_SESSION['user_id'])) {
            if (isset($_COOKIE['remember_token'])) {
                $user = $this->getUserByToken($_COOKIE['remember_token']);
                if ($user) {
                    $_SESSION['user_id'] = $user['ID'];
                    return $user;
                }
            }
            return null;
        }
        $userId = $_SESSION['user_id'];
        $stmt = $this->db->prepare("SELECT * FROM Users WHERE ID = :id");
        $stmt->bindValue(":id", $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
