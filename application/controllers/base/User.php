<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("y/User_group_model");
        $this->load->model("y/U_model");
        $this->load->model("y/Person_model");
    }

    // ------------------------------------------------------------------------
   
    public function index()
    {
        Menu_hit_model::HIT("m1005");
        $data['page_id'] = generateRandomString(6);
        $data['page_title'] = "لیست کاربرها ";
    
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.karbaran');
        if (!$check_permission){
            $main_content = $this->load->view('no_permission', $data, true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }
    
        $user_groups = User_group_model::FIND([
            "page_size" => 1000,
        ]);
        $data["user_group_options"] = [
            [
                "label"=>"همه",
                "value"=>-1
            ]
        ];
        foreach($user_groups as $user_group){
            $data["user_group_options"][] = [
                "label"=>$user_group->title,
                "value"=>$user_group->PK()
            ];
        }
        $main_content = $this->load->view('base/user/index', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------
   
    public function search()
    {
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.karbaran');
        if (!$check_permission){
            throw new Exception("Access denied", 1);
            return;
        }

        $data = [
            'page_index'=>input_post_int("pageIndex" , 0),
            'page_size'=>input_post_int("pageSize", 20),
            'numRows'=>0,
            'order_by_term'=>input_post_string("orderByField",null),
            'order_by_type'=>input_post_string("orderType","desc"),
            'data'=>[],
        ];

        $search_fields = $this->input->post("searchFields");
        if($search_fields && (count($search_fields) > 0)){
            foreach($search_fields as $search_field){
                if((strlen($search_field['value']) > 0) && ($search_field['isActive'] == "true")){
                    $data[$search_field['dataField']] = $search_field['value'];
                }
            }
        }
        $data['join_person'] = true;

        $data['data'] = U_model::FIND($data , $data['numRows']);

        $radif = 1;
        foreach($data['data'] as $user){
            $user->pk = $user->PK();
            $user->radif = $radif++;
            $user->_username = $user->get_username();
            
            $user->user_group_title = "";
            $user->user_groups = [];
            $user_group_titles = [];
            $id_user_groups = $user->get_id_user_groups();
            if(count($id_user_groups) > 0){
                foreach($id_user_groups as $id_user_group){
                    $user_group = new User_group_model($id_user_group);
                    $user->user_groups[] = $user_group;
                    $user_group_titles[] = $user_group->title;
                }
                $user->user_group_title = implode(' , ', $user_group_titles);
            }
        }
        
        echo json_encode($data);
    }

   //----------------------------------------------------------------------------

    public function edit($id = -1, $save_callback = "")
    {
        $check_permission = true;
        $id = intval($id);
        $data['page_id'] = generateRandomString(6);
        $data['save_callback'] = $save_callback;


        if ($id <= 0) {
            $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.karbaran.new');
        } else {
            $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.karbaran.edit');
        }

        if(!$check_permission){
            $main_content = $this->load->view('no_permission', $data, true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $user = new U_model();

        if($id > 0){
            $user->load($id);
        }

        if($user->PK() > 0){
            $data['page_title'] = 'ویرایش حساب کاربری';
        } else {
            $data['page_title'] = 'ایجاد کاربر جدید';
        }

        $user->user_groups = [];
        if(count($user->get_id_user_groups()) > 0){
            foreach($user->get_id_user_groups() as $id_user_group){
                $user_group = new User_group_model($id_user_group);
                $user->user_groups[] = $user_group;
            }
        }

        $user->person = false;
        if($user->idp > 0){
            $user->person = new Person_model($user->idp);
            $user->person->full_name = Person_model::GET_FULL_NAME($user->person);
        }

        $user->pk = $user->PK();
        $user->_username = $user->get_username();
        $user->clear_password = "";
        $user->id_user_groups = $user->get_id_user_groups();
        $user->accessRanges = [];
        $data['user'] = $user;

        $search_params = [
            'page_size'=>40,
            'exclude_super_user_group'=>true,
            'exclude_admin_user_group'=>true,
        ];
        
        $super_user_group_id = User_group_model::GET_SUPER_USER_GROUP_ID();
        $admin_user_group_id = User_group_model::GET_ADMIN_USER_GROUP_ID();

        if(U_model::USER_IS_IN_USER_GROUPS($this->current_user, [$super_user_group_id])){
            $search_params['exclude_super_user_group'] = false;
            $search_params['exclude_admin_user_group'] = false;
        } else if(U_model::USER_IS_IN_USER_GROUPS($this->current_user, [$admin_user_group_id])){
            $search_params['exclude_admin_user_group'] = false;
        }

        $data['user_groups'] = User_group_model::FIND($search_params);

        foreach($data['user_groups'] as $user_group){
            $user_group->pk = $user_group->PK();

            if($user_group->chart_tree_rule === User_group_model::CHART_TREE_RULE_DEFAULT){
                $idts = $user_group->get_default_chart_tree_idts();
                $user_group->defaultChartTreeIds = [];
                if(count($idts) > 0){
                    foreach($idts as $idt){
                        $user_group->defaultChartTreeIds[] = Chart_tree_model::GET_NODE_TITLE($idt);
                    }
                }
            } 
            if($user_group->chart_tree_rule == User_group_model::CHART_TREE_RULE_ALL){
                $accessRange = AccessRangeModel::FIND([
                    'page_size' => 1,
                    'userId' => $user->PK(),
                    'userGroupId' => $user_group->PK(),
                ]);
                if(!$accessRange){
                    $accessRange = new AccessRangeModel();
                    $accessRange->userId = $user->PK();
                    $accessRange->userGroupId = $user_group->PK();
                }
                $accessRange->chartTreeIdts = $accessRange->getChartTreeIdts();
                $user->accessRanges[] = $accessRange;
            }
            if($user_group->chart_tree_rule == User_group_model::CHART_TREE_RULE_EMPLOY) {
            }
        }

        $data['accessRangeRules'] = AccessRangeModel::GET_RULE();
        $data["chartTree"] = Chart_tree_model::GET_TREE(0, [
            'flat_mode' => true,
            'indent' =>  "- - - -"
        ]);

        $main_content = $this->twig('base/user/edit', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }
   
    //----------------------------------------------------------------------------
   
    public function save()
    {
        $_user = $this->input->post("user");
        $check_permission = true;
        $id = intval($_user["idu"]);
        if ($id <= 0) {
            $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.karbaran.new');
        } else {
            $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.karbaran.edit');
        }

        if(!$check_permission){
            echo json_encode([ "code"=>-1 , "message"=>"شما دسترسی لازم برای انجام این عملیات را ندارید."]);
            return;
        }

        $user = new U_model();
        if($id > 0){
            $user->load($id);
        }

        $user->set_username($_user['_username']);
        $new_password = isset($_user['clear_password']) ? $_user['clear_password'] : false;
        if($new_password){
            $user->set_password($new_password);
            $current_date = new DateTime();
            $user->update_metadata('password_change_date', $current_date->format('Y-m-d'));
        }
        $user->idp = intval($_user['idp']);
        if(isset($_user['id_user_groups'])){
            $user->set_id_user_groups($_user['id_user_groups']);
        } else {
            $user->set_id_user_groups();
        }

        $v = $user->validate();
        if($v["code"] < 1){
            echo json_encode($v);
            return;
        }

        $user->save();

        $this->db->where("userId" , $user->PK())->delete(AccessRangeModel::DB_TABLE);

        $accessRanges = isset($_user['accessRanges']) ? $_user['accessRanges'] : [];

        $rules = [
            AccessRangeModel::RULE_ALL,
            AccessRangeModel::RULE_SELECTION,
            AccessRangeModel::RULE_EMPLOY,
        ];
        foreach($accessRanges as $_accessRange){
            if(in_array($_accessRange['rule'], $rules)){
                $accessRange = new AccessRangeModel();
                $accessRange->userId = $user->PK();
                $accessRange->userGroupId = intval($_accessRange['userGroupId']);
                $accessRange->rule = $_accessRange['rule'];
                $accessRange->setChartTreeIdts();
                if($accessRange->rule == AccessRangeModel::RULE_SELECTION){
                    if(isset($_accessRange['chartTreeIdts'])){
                        $accessRange->setChartTreeIdts($_accessRange['chartTreeIdts']);
                    }
                }
                $accessRange->save();
            }
        }

        echo json_encode(["code"=>1 , 
            "message" => "اطلاعات کاربر با موفقیت ذخیره شد." , 
            "reload" => site_url('base/user/edit/') . $user->PK(),
        ]);
    }

    //----------------------------------------------------------------------------

    public function get_persons()
    {
        $term = $this->input->get("term");
        $included_person = $this->input->get("included_person");

        $page_size = 20;

        $exclude_idps = U_model::GET_ATTACHED_PERSONS_IDS();
        if (($key = array_search($included_person, $exclude_idps)) !== false) {
            unset($exclude_idps[$key]);
        }
        if (($key = array_search($included_person, $exclude_idps)) !== false) {
            unset($exclude_idps[$key]);
        }

        $persons = Person_model::FIND([
            'page_size'=>$page_size,
            'fnamelname'=>$term,
            'exclude_idps'=>$exclude_idps
        ]);

        $result = [];
        foreach($persons as $person){
            $result[] = [
                "id"=>$person->PK(),
                "text"=>$person->full_name
            ];
        }

        echo json_encode(["results"=>$result]);
    }

    //----------------------------------------------------------------------------

    public function select_user_modal()
    {
        $data['page_id'] = generateRandomString(6);
        $data['page_title'] = "انتخاب کاربر ";
        $data['callback'] = input_post_string('callback', '');
    
       
        $main_content = $this->twig('base/user/select_user_modal', $data, true);
        $main_content .= $this->twig('base/user/select_user_modal.js', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------

    public function search_user_modal()
    {
        $data = [
            'numRows' => 0,
            'page_size' => input_post_int('pageSize', 10),
            'page_index' => input_post_int('pageIndex' , 0),
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'data' => [],
            'join_person' => true,
        ];

        $search_fields = $this->input->post("searchFields");
        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $search_fields);

        $data['data'] = U_model::FIND($data, $data['numRows']);

        $radif = $data['page_size'] * $data['page_index'] + 1;
        if(count($data['data']) > 0){
            foreach($data['data'] as $user){
                $person = new Person_model($user->idp);
                
                $user->radif = $radif++;
                $user->fname = $person->fname;
                $user->lname = $person->lname;
                $user->_username = $user->get_username();
                $user->mobile = $person->mobile;
            }
        }

        echo json_encode($data);
    }

    //----------------------------------------------------------------------------

    public function user($userId)
    {
        $user = new U_model($userId);
        $user->person = new Person_model($user->idp);
        $user->_username = $user->get_username();
        
        echo json_encode($user);
    }

    //----------------------------------------------------------------------------
}
