<?php
namespace includes;
use Exception;
use app\Model\Model;
class Helper
{
    private $model;
    public function __construct()
    {
        $this->model = new Model();
    }

    public function signupValidation(array $data): array
    {
        $errors = [];
        $requiredFields = [
            'email' => "Email is required.",
            'username' => "Username is required.",
            'phone' => "Phone is required.",
            'bio' => "Bio is required.",
            'password' => "Password is required.",
            'confirm_password' => "Confirm Password is required."
        ];
        foreach ($requiredFields as $field => $message) {
            if (empty(trim($data[$field] ?? ''))) {
                $errors[] = $message;
            }
        }
        if (!empty($errors)) {
            return $errors;
        }
        $phonenumber = '/^(?:\+962|0)?7[45789]\d{7}$/';
        $password = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_])[A-Za-z\d\W_]{8,}$/';

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        }

        if ($this->model->emailExists($data['email'])) {
            $errors[] = "Email is already registered.";
        }

        if (!preg_match($phonenumber, $data['phone'])) {
            $errors[] = "Invalid phone number.";
        }

        if (!preg_match($password, $data['password'])) {
            $errors[] = "Password is not strong enough. 
                             It must be at least 8 characters, include 
                             1 uppercase, 1 lowercase, 1 digit, and 1 special character.";
        }

        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = "Password and Confirm Password do not match.";
        }

        return $errors;
    }

    public function validateLogin($email, $password)
    {
        $errors = [];
        if (empty($email) || empty($password)) {
            $errors[] = 'Email and Password are required.';
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format.';
        }

        if (!empty($email) && !$this->model->emailExists($email)) {
            $errors[] = 'No user found with this email.';
        }
        return $errors;
    }

    public function Uploade(array $file): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('File upload error: ' . $file['error']);
        }
        $strToArray = explode(".", $file['name']);
        $ext = strtolower(end($strToArray));
        $allowExt = ["jpeg", "jpg", "png", "gif"];
        if (!in_array($ext, $allowExt)) {
            throw new Exception('Only JPG/JPEG/PNG/GIF images are allowed');
        }
        $imageTmp = $file['tmp_name'];
        $imageSize = $file['size'];
        $maxSize = 2 * 1024 * 1024;
        if ($imageSize > $maxSize) {
            throw new Exception('File size exceeds 2MB limit');
        }
        $imageName = "profile_" . "_" . date('Ymd_His') . "_" . uniqid() . "." . $ext;
        $targetDir = __DIR__ . '/../uploads/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $targetPath = $targetDir . $imageName;
        if (!move_uploaded_file($imageTmp, $targetPath)) {
            throw new Exception('Failed to move uploaded file');
        }
        return $imageName;
    }

    public function CreateUserValidation($data): array
    {
        $errors = [];
        $required = [
            'email' => "Email is required.",
            'username' => "UserName is required.",
            'phone' => "Phone is required.",
            'bio' => "Bio is required.",
            'password' => "Password is required."
        ];
        foreach ($required as $field => $message) {
            if (empty($data[$field])) {
                $errors[] = $message;
            }
        }
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "The email format is not valid.";
        }

        if (!empty($data['email']) && $this->model->emailExists($data['email'])) {
            $errors[] = "Email is already registered.";
        }
        if (!empty($data['password'])) {
            $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_])[A-Za-z\d\W_]{8,}$/';
            if (strlen($data['password']) < 8 || !preg_match($passwordPattern, $data['password'])) {
                $errors[] = "Password is not strong enough. It must be at least 8 characters and include 
                            one uppercase letter, one lowercase letter, one digit, and one special character.";
            }
        }
        if (!empty($data['phone'])) {
            $phonePattern = '/^(?:\+962|0)?7[45789]\d{7}$/';
            if (!preg_match($phonePattern, $data['phone'])) {
                $errors[] = "Invalid phone number.";
            }
        }
        return $errors;
    }
}