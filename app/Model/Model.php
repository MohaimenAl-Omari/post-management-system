<?php

namespace App\Model;

use includes\DataBase\Database;
use PDO;
use PDOException;

class Model
{
    public $db;
    public function __construct()
    {
        $this->db = Database::getDatabase();
    }

    // this function in base model to get all users
    public function getAllUsers()
    {
        $sql = "SELECT `ID`, `Email`, `Username`, `Phoenumber`, `Photo`, `Bio`, `Role` FROM `Users` WHERE `Role` != 'admin'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // this function in base model to check if this email have been regiestred or not
    public function emailExists($email): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM `Users` WHERE `Email` = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    // this function base model to store the {remember_me} token if the user press the {remember_me} button in hte login process
    public function storeRememberToken($userId, $token): bool
    {
        $sql = "UPDATE Users SET remember_token = :token WHERE ID = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id", $userId);
        $stmt->bindParam(":token", $token);
        return $stmt->execute();
    }

    // this function in the base model to get the user by his token that store in the database
    public function getUserByToken($cookieToken)
    {
        $sql = "SELECT * FROM Users WHERE remember_token = :token";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':token', $cookieToken);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

     // this function in the base model to get the user by his ID
     public function getUserById($userID)
     {
         try {
             $sql = "SELECT `ID`, `Username`, `Photo` FROM `Users` WHERE `ID` = :id";
             $stmt = $this->db->prepare($sql);
             $stmt->bindParam(':id', $userID);
             $stmt->execute();
             return $stmt->fetch(PDO::FETCH_ASSOC); // returns array with user info
         } catch (PDOException $e) {
             return $e;
         }
     }
}
