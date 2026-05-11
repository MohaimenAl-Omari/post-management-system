<?php
namespace app\Controller;
use app\Model\GroupModel;
use app\Controller\Controller;

class GroupController extends Controller
{
    private $groupModel;

    public function __construct()
    {
        $this->groupModel = new GroupModel();
    }

    // this function to controller the adding of the group by the admin
    public function addGroup()
    {
        header('Content-Type: application/json');
        $group_name = trim($_POST['group_name']);
        if (empty($group_name)) {
            echo json_encode(['error' => 'Group name is required']);
            return;
        }
        $data = [
            'group_name' => $group_name
        ];
        $result = $this->groupModel->addGroup($data);
        echo json_encode($result);
        exit;
    }

    // this function to controller the edit of the group by the admin
    public function editGroup()
    {
        header('Content-Type: application/json');
        $group_name = trim($_POST['group_name']);
        $groupID = $_POST['Group_ID'];
        if (empty($groupID) || empty($group_name)) {
            echo json_encode(['error' => 'Group information missing or invaild']);
            return;
        }
        $res =  $this->groupModel->editGroup($group_name, $groupID);
        echo json_encode($res);
        exit;
    }
    
    // this function to controller the delete of the group by the admin
    public function deleteGroup()
    {
        header('Content-Type: application/json');
        $groupID = $_POST['group_id'];
        if (empty($groupID)) {
            echo json_encode(['error' => 'Group ID is required']);
            return;
        }
        $res  = $this->groupModel->deleteGroup($groupID);
        echo json_encode($res);
        exit;
    }

    // this function to controller the joining the group by the user
    public function UserJoinGroup()
    {
        header('Content-Type: application/json');
        $user_id = $_POST['user_id'];
        $group_id = $_POST['group_id'];
        if (empty($user_id) || empty($group_id)) {
            echo json_encode(['error' => 'Missing group_id or user_id']);
            return;
        }
        $response = $this->groupModel->joinGroup($user_id, $group_id);
        echo json_encode($response);
        exit;
    }

    // this function to get the all group that user joined
    public function getUserGroups()
    {
        $groups = $this->groupModel->getUserGroups();
        $this->view('usergroups', $groups);
    }

    // this function to get all users in the groups that i have joined
    public function getUsersInGroup()
    {
        $this->groupModel->getUsersOfGroups();
        exit;
    }
}