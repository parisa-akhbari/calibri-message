<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_group extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("y/User_group_model");
    }

    // ------------------------------------------------------------------------
   
    public function index()
    {
        Menu_hit_model::HIT("m1006");

        $data = [
            'page_id' => generateRandomString(6),
            'search_url' => site_url('base/user_group/search/'),
            'edit_url' => site_url('base/user_group/edit/'),
            'save_url' => site_url('base/user_group/save'),
            'user_id' => $this->current_user->PK(),
            'deleteUrl' => site_url('base/user_group/delete')
        ];
        $data['page_id'] = generateRandomString(6);

//        ------------------------------------------------------
        $chartTreeRules = User_group_model::GET_RULE();
        $data['chartTreeRules'][] = [
            'label' => 'انتخاب',
            'value' => ''
        ];
        foreach ($chartTreeRules as $key => $chartTreeRule){
            $data['chartTreeRules'][] = [
                'label' => $chartTreeRule,
                'value' => $key
            ];
        }
//        -------------------------------------------------------
    
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.guruhhaye_karbar');
        if ($check_permission) {
            $main_content = $this->twig('base/user_group/index', $data, true);
            $main_content .= $this->twig('base/user_group/index.js', $data, true);
        }else {
            $main_content = $this->load->view('no_permission', $data, true);
        }
    
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------
   
    public function search()
    {
        $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.guruhhaye_karbar');
        if (!$check_permission){
            throw new Exception("Access denied", 1);
            return;
        }

        $data = [
            'page_index'=>input_post_int("pageIndex" , 0),
            'page_size'=>input_post_int("pageSize", 20),
            'is_base_group'=>false,
            'numRows'=>0,
            'data'=>[]
        ];

        $search_fields = $this->input->post("searchFields");
        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $search_fields);

        $data['data'] = User_group_model::FIND($data , $data['numRows']);

        $radif = 1;
        foreach($data['data'] as $user_group){
            $user_group->pk = $user_group->PK();
            $user_group->radif = $radif++;
        }


        echo json_encode($data);
    }

   //----------------------------------------------------------------------------

    public function edit($id = -1, $save_callback = "")
    {
        $check_permission = true;
        $id = intval($id);
        $data = [
            'page_id' => generateRandomString(6),
            'save_url' => site_url('base/user_group/save'),
            'save_callback' => $save_callback
        ];


        if ($id <= 0) {
            $data['page_title'] = 'افزودن گروه کاربری جدید';
            $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.guruhhaye_karbar.new');
        } else {
            $data['page_title'] = 'ویرایش گروه کاربری';
            $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.guruhhaye_karbar.edit');
        }

        if(!$check_permission){
            $main_content = $this->load->view('no_permission', $data, true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $user_group = new User_group_model();

        if($id > 0){
            $user_group->load($id);
        }

        $user_group->pk = $user_group->PK();
        $user_group->default_chart_tree_idts = $user_group->get_default_chart_tree_idts();
        $data['user_group'] = $user_group;

        $data['chart_tree_rules'] = User_group_model::GET_RULE();
        $data["chart_tree"] = Chart_tree_model::GET_TREE(0, [
            'flat_mode' => true,
            'indent' =>  "- - - -"
        ]);

        $main_content = $this->twig('base/user_group/edit', $data, true);
        $main_content .= $this->twig('base/user_group/edit.js', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }
   
    //----------------------------------------------------------------------------
   
    public function save()
    {
        $check_permission = true;

        $_userGroup = $this->input->post("user_group");
        $addedUsers = $this->input->post("addedUsers");
        $removedUsers = $this->input->post("removedUsers");

        $id = intval($_userGroup['idg']);

        $user_group = new User_group_model();
        if($id > 0){
            $user_group->load($id);
        }
        
        if ($id <= 0) {
            $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.guruhhaye_karbar.new');
        } else {
            $check_permission = check_user_permission('modiriate_sazman.modiriate_karbaran.guruhhaye_karbar.edit');
        }

        if(!$check_permission){
            echo json_encode([ "code"=>-1 , "message"=>"شما دسترسی لازم برای انجام این عملیات را ندارید."]);
            return;
        }

        $user_group->title = trim($_userGroup['title']);
        $user_group->des = trim($_userGroup['des']);
        $user_group->chart_tree_rule = $_userGroup['chart_tree_rule'];
        $_default_chart_tree_idts = [];
        if($user_group->chart_tree_rule == User_group_model::CHART_TREE_RULE_DEFAULT){
            if(isset($_userGroup['default_chart_tree_idts'])){
                $_default_chart_tree_idts = $_userGroup['default_chart_tree_idts'];
            }
        }
        $user_group->set_default_chart_tree_idts($_default_chart_tree_idts);

        $v = $user_group->validate();
        if($v["code"] < 1){
            echo json_encode($v);
            return;
        }

        $user_group->save();

        if ($addedUsers){
            foreach ($addedUsers as $addedUser){
                $user = new U_model($addedUser);
                $user->set_id_user_groups($user->add_id_user_group($user_group->PK()));
                $user->save();
            }
        }
        if ($removedUsers){
            foreach ($removedUsers as $removedUser){
                $user = new U_model($removedUser);
                $user->set_id_user_groups($user->remove_id_user_group($user_group->PK()));
                $user->save();
            }

        }

        echo json_encode(["code"=>1 , "message"=>"گروه کاربری با موفقیت ذخیره شد." , "user_group"=>$user_group]);
    }

    //----------------------------------------------------------------------------

    public function users()
    {
        if(!Permission_model::USER_HAS_PERMISSION(Permissions_model::MODIRIATE_SAZMAN_MODIRIATE_KARBARAN_GURUHHAYE_KARBAR_edit)){
            echo json_encode([
                'code' => -1,
                'message' => 'دسترسی لازم برای مشاهده این صفحه را ندارید.'
            ]);
            return;
        }

        $data = [
            'numRows' => 0,
            'page_size' => input_post_int('pageSize', 20),
            'page_index' => input_post_int('pageIndex' , 0),
            'id_user_groups' => input_post_int('id_user_groups', 0),
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'data' => [],
            'join_person' => true,
        ];
        $search_fields = $this->input->post("searchFields");
        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $search_fields);

        $data['data'] = U_model::FIND($data, $data['numRows']);

        $addedUsers = $this->input->post('addedUsers');
        if($addedUsers && (count($addedUsers) > 0)){
            foreach($addedUsers as $userId){
                $user = new U_model($userId);
                $data['data'][] = $user;
            }
        }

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

    public function delete()
    {
        $ids = $this->input->post('items');

        foreach ($ids as $id){
            $userGroup = new User_group_model($id);
            if (!$userGroup) {
                echo json_encode([
                    'code' => -1,
                    'message' => 'رکوردی یافت نشد.'
                ]);
                return;
            }
            $sql = "SELECT * from user where JSON_CONTAINS(`id_user_groups`,'$id','$') > 0;";
            $res = $this->db->query($sql)->num_rows();
            if ($res > 0){
                echo json_encode([
                    'code' => -1,
                    'message' => 'امکان حذف گروه کاربری استفاده شده وجود ندارد.'
                ]);
                return;
            }
            $userGroup->delete();
        }

        echo json_encode([
            'code' => 1,
            'message' => 'عملیات با موفقیت انجام شد.'
        ]);
    }
}
