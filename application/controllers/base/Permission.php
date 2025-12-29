<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Permission extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("base/Permission_model");
        $this->load->model("y/User_group_model");
        $this->load->model("y/Person_model");
    }

    // ------------------------------------------------------------------------
   
    public function index()
    {
        Menu_hit_model::HIT("m1007");
        $data['page_id'] = generateRandomString(6);
    
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.dastrasi');
        if ($check_permission)
            $main_content = $this->load->view('base/permission/index', $data, true);
        else
            $main_content = $this->load->view('no_permission', $data, true);
    
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------
   
    public function tree()
    {
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.dastrasi');
        if (!$check_permission){
            throw new Exception("Access denied", 1);
            return;
        }

        $tree = Permission_model::GET_TREE();

        $data['tree'] = $tree;

        echo json_encode($data);
    }

    //----------------------------------------------------------------------------

    public function node()
    {
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.dastrasi');
        if (!$check_permission){
            throw new Exception("Access denied", 1);
            return;
        }
        $this->load->model("y/Person_model");
        $data = [];
        $data['page_id'] = generateRandomString(6);

        $id = input_post_int("id" , -1);
        $data['callback'] = input_post_string("callback", "");

        $data['user_groups'] = User_group_model::FIND([
            'page_size'=>1000,
            'exclude_super_user_group'=>true,
            'exclude_admin_user_group'=>true,
        ]);

        $data["rules"] = Permission_model::GET_PERMISSION_RULE();
        // $data["accessRangeRules"] = AccessRangeModel::GET_RULE();
        // $data["chartTree"] = Chart_tree_model::GET_TREE(0, [
        //     'flat_mode' => true,
        //     'indent' =>  "- - - -"
        // ]);
        
        $permission = new Permission_model($id);
        $permission->_id_user_groups = $permission->get_id_user_groups();

        // $_userGroupIds = [];
        // $accessRanges = AccessRangeModel::FIND([
        //     'permission' => $permission->code,
        //     'page_size' => 1000,
        // ]);
        // $permission->accessRanges = [];

        // if(count($accessRanges) > 0){
        //     foreach($accessRanges as $accessRange){
        //         $_userGroupIds[] = $accessRange->userGroupId;
        //     }
        // }

        // foreach($data['user_groups'] as $userGroup){
        //     // $key = "userGroup#" . $userGroup->PK();
        //     if(!in_array($userGroup->PK(), $_userGroupIds)){
        //         $access = new AccessRangeModel();
        //         $access->permission = $permission->code;
        //         $access->userGroupId = $userGroup->PK();
        //     } else {
        //         $access = AccessRangeModel::FIND([
        //             'page_size' => 1,
        //             'permission' => $permission->code,
        //             'userGroupId' => $userGroup->PK(),
        //         ]);
        //     }
        //     $access->chartTreeIdts = $access->getChartTreeIdts();
        //     $permission->accessRanges[] = $access;
        // }

        $data["permission"] = $permission;

        $main_content = $this->load->view('base/permission/node', $data, true);
        $this->template->set_content($main_content);
        $this->template->set_layout("dialog");
        $this->template->render();
    }

    //----------------------------------------------------------------------------

    public function save_node()
    {
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.dastrasi');
        if (!$check_permission){
            throw new Exception("Access denied", 1);
            return;
        }

        $id = input_post_int("id" , -1);
        $rule = input_post_string("rule" , "");
        $id_user_groups = $this->input->post("id_user_groups");
        if(!is_array($id_user_groups)) $id_user_groups = [];

        $permission = new Permission_model($id);
        $permission->rule = $rule;
        $permission->set_id_user_groups($id_user_groups);
        
        $v = $permission->validate();
        if($v['code'] < 1){
            echo json_encode($v);
            return;
        }

        $permission->save();

        // $_permission = $this->input->post("permission");

        // $accessRangeRules = [
        //     AccessRangeModel::RULE_ALL,
        //     AccessRangeModel::RULE_SELECTION
        // ];

        // $this->db->where("permission", $permission->code)->delete(AccessRangeModel::DB_TABLE);

        // foreach($_permission['accessRanges'] as $_access){
        //     if(in_array($_access['rule'], $accessRangeRules)){
        //         $access = new AccessRangeModel();
        //         $access->permission = $permission->code;
        //         $access->setChartTreeIdts(isset($_access['chartTreeIdts']) ? $_access['chartTreeIdts'] : []);
        //         $access->userGroupId = intval($_access['userGroupId']);
        //         $access->rule = $_access['rule'];
        //         $access->save();
        //     }
        // }

        echo json_encode(["code"=>1 , "message"=>"OK"]);
    }

    //----------------------------------------------------------------------------

    private function populate_permission_tree_users(&$permission, &$users_cache = []){
        $id_users = $permission->get_id_users();
        $permission->users = [];
        if(count($id_users) > 0){
            foreach($id_users as $id_user){
                if(!array_key_exists($id_user, $users_cache)){
                    $user = new U_model($id_user);
                    if($user->idp > 0){
                        $user->person = new Person_model($user->idp);
                    }
                    $users_cache[$user->PK()] = $user;
                }
                $user = $users_cache[$id_user];
                $permission->users[] = [
                    "pk" => $user->PK(),
                    "username" => $user->get_username(),
                    "full_name" => ($user->idp > 0) ? Person_model::GET_FULL_NAME($user->person) : ""
                ];
            }
        }

        if(isset($permission->childs) && (count($permission->childs) > 0)){
            foreach($permission->childs as $child_permission){
                $this->populate_permission_tree_users($child_permission, $users_cache);
            }
        }
    }

    //----------------------------------------------------------------------------
   
    public function save()
    {
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.dastrasi.edit');
        if (!$check_permission){
            echo json_encode(['code'=>-1 , 'message'=>"شما دسترسی لازم برای انجام این عملیات را ندارید."]);
            return;
        }

        $permissions = $this->input->post("permissions");

        $this->db->trans_start();

        foreach($permissions as $permission_PK => $raw_permission){
            $permission = new Permission_model($permission_PK);
            $permission->rule = $raw_permission['rule'];
            
            if(array_key_exists("id_user_groups" , $raw_permission)){
                $permission->set_id_user_groups($raw_permission['id_user_groups']);
            } else {
                $permission->set_id_user_groups([]);
            }

            if(array_key_exists("id_users" , $raw_permission)){
                $permission->set_id_users($raw_permission['id_users']);
            } else {
                $permission->set_id_users([]);
            }

            $v = $permission->validate();
            if($v['code'] < 1){
                throw new Exception("Error Processing Request #800", 800);
            }
            $permission->save();
        }

        $this->db->trans_complete();
        
        echo json_encode(['code'=>1 , 'message'=>"جدول دسترسی با موفقیت ذخیره شد."]);
    }

    //----------------------------------------------------------------------------

    public function search_users()
    {
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.dastrasi');
        if (!$check_permission){
            throw new Exception("Access denied", 1);
            return;
        }

        $search_term = input_post_string("search_term","");

        if(!$search_term){
            throw new Exception("Error Processing Request", 1);
        }

        $this->load->model("y/Person_model");

        $U = U_model::DB_TABLE;
        $PERSON = Person_model::DB_TABLE;

        $select = " $U.*, 
                    CONCAT_WS(' ', $PERSON.fname, $PERSON.lname) as fnamelname";

        $this->db->select($select)->from($U);
        $this->db->join($PERSON,"$U.idp = $PERSON.idp","left");
        $this->db->like("$U.username" , $search_term);
        // $this->db->like("CONCAT_WS(' ', $PERSON.fname, $PERSON.lname)" , $params['fnamelname']);
        $this->db->or_like("CONCAT_WS(' ', $PERSON.fname, $PERSON.lname)" , $search_term);
        $this->db->limit(20);
        $query = $this->db->get();
        $result = $query->result();

        $users = [];
        if(count($result) > 0){
            foreach($result as $row){
                $users[] = [
                    'pk'=>$row->idu,
                    'username'=>$row->username,
                    'fullName'=>$row->fnamelname
                ];
            }
        }

        echo json_encode($users);
    }

    //----------------------------------------------------------------------------
}
