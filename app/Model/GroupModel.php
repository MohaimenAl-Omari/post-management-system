<?php
namespace app\Model;
use PDO;
use PDOException;
use Exception;
class GroupModel extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // this function to do the functioloity of the adding the group bu the admin 
    public function addGroup($data)
    {
        $group_name = $data['group_name'];
        $created_at = date('Y-m-d H:i:s');
        try {
            $this->db->beginTransaction();
            $sql = "INSERT INTO `Groups`(`Group_Name`, `Created_at`) VALUES (:groupname, :createdat)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':groupname', $group_name);
            $stmt->bindParam(':createdat', $created_at);
            $stmt->execute();
            $response['group_id'] = $this->db->lastInsertId();
            $this->db->commit();
            $response['success'] = true;
            $response['group_name'] = $group_name;
        } catch (PDOException $e) {
            $response['error'] = $e->getMessage();
            $response['success'] = false;
        }
        return $response;
    }

    // this function to do the functioloity of the editing the group bu the admin 
    public function editGroup($group_name, $groupID)
    {
        try {
            $sql = "UPDATE `Groups` SET `Group_Name` = :groupname WHERE Group_ID = :groupID";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':groupname', $group_name);
            $stmt->bindParam(':groupID', $groupID);
            $stmt->execute();
            $response['success'] = true;
            $response['group_name'] = $group_name;
        } catch (PDOException $e) {
            $response['error'] = $e->getMessage();
            $response['success'] = false;
        }
        return $response;
    }

    // this function to do the functioloity of the delelting the group bu the admin 
    public function deleteGroup($groupID)
    {
        try {
            $sql = "DELETE FROM `Groups` WHERE Group_ID = :groupID";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':groupID', $groupID);
            $stmt->execute();
            $response['success'] = true;
        } catch (PDOException $e) {
            $response['error'] = $e->getMessage();
            $response = ['success' => false];
        }
        return $response;
    }

    // this function to get all the groups that added by the admin
    public function getAllGroups()
    {
        $sql = "SELECT `Group_ID`, `Group_Name`, `Created_at` FROM `Groups`";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // this function to do the functionlity of joining the group bu the user.
    public function joinGroup($user_id, $group_id)
    {
        $joinat = date('Y-m-d H:i:s');
        try {
            $sql = "INSERT INTO `user_group`(`user_id` ,`group_id`, `join_at`) 
                                    VALUES (:userID, :groupID, :joinat)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':userID', $user_id);
            $stmt->bindParam(':groupID', $group_id);
            $stmt->bindParam(':joinat', $joinat);
            $stmt->execute();
            $response['success'] = true;
            $response['group_id'] = $group_id;
        } catch (PDOException $e) {
            $response['error'] = $e->getMessage();
            $response['success'] = false;
        }
        return $response;
    }

    // this function to get all the groups that user have been joined
    public function getAllGroupsforUsers($userId)
    {
        $sql = "SELECT `Group_ID`, `Group_Name`, `Created_at` FROM `Groups`
                WHERE `Group_ID` NOT IN (SELECT `group_id` FROM `user_group` WHERE `user_id` = :userId )";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':userId', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // this function to get all groups that the user join in it for the logged in user and all users that joined in that groups
    public function getUserGroups()
    {
        $userId = $_POST['user_id'] ?? null;
        if (empty($userId)) {
            return ['message' => 'User ID required'];
        }
        try {
            $sql = "SELECT g.Group_ID, g.Group_Name, g.Created_at FROM Groups g
                INNER JOIN user_group ug ON g.Group_ID = ug.group_id
                WHERE ug.user_id = :userId
                ORDER BY g.Group_ID";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':userId', $userId);
            $stmt->execute();
            $groups = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $groups;
        } catch (Exception $e) {
            return ['message' => 'Error retrieving user groups: ' . $e->getMessage()];
        }
    }

    // this function to get all users of the group
    public function getUsersOfGroups()
    {
        $groupId = $_POST['group_id'];
        if (empty($groupId)) {
            echo json_encode(['message' => 'Group ID required']);
            return;
        }
        try {
            $sql = "SELECT u.ID AS user_id, u.Username, u.Email, u.Photo AS photo_url FROM user_group ug
                    JOIN Users u ON u.ID = ug.user_id
                    WHERE ug.group_id = :groupId
                    ORDER BY ug.join_at";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':groupId', $groupId);
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($users);
        } catch (Exception $e) {
            return ['message' => 'Error fetching users: ' . $e->getMessage()];
        }
    }
}