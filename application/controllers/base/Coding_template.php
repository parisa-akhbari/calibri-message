<?php
defined('BASEPATH') or exit('No direct script access allowed');
ob_start();

class Coding_template extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("base/Coding_template_model");
    }

    // ------------------------------------------------------------------------
   
    public function index()
    {
        Menu_hit_model::HIT("m1009");
        $data = [
            'page_id' => generateRandomString(6),
            'page_title' => 'روش های شماره گذاری',
            'search_url' => site_url('base/coding_template/search'),
            'edit_url' => site_url('base/coding_template/edit/'),
            'action_url' => site_url('base/coding_template/delete'),
        ];

        $check_permission = check_user_permission('modiriate_sazman.ettelaate_paye.shomaye_gozari');
        if ($check_permission){
            $main_content = $this->twig('base/coding_template/index', $data, true);
            $main_content .= $this->twig('base/coding_template/index.js', $data);
        }
        else
            $main_content = $this->load->view('no_permission', $data, true);
    
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------
   
    public function search()
    {
        $check_permission = check_user_permission('modiriate_sazman.ettelaate_paye.shomaye_gozari');
        if (!$check_permission){
            throw new Exception("Access denied", 1);
            return;
        }

        $data = [
            'page_index' => input_post_int("pageIndex", 0),
            'page_size' => input_post_int("pageSize", 20),
            'numRows' => 0,
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'data' => [],
        ];

        $search_fields = $this->input->post("searchFields");
        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $search_fields);

        $data['data'] = Coding_template_model::FIND($data , $data['num_rows']);


        foreach($data['data'] as $coding_template){
            $coding_template->_allocation_method = Coding_template_model::GET_ALLOCATION_METHODS($coding_template->allocation_method);
            $coding_template->_dynamic_prefix_format = Coding_template_model::GET_DYNAMIC_PREFIX_FORMATS($coding_template->dynamic_prefix_format);
            $coding_template->_check_uniqueness = $coding_template->check_uniqueness ? "بله":"خیر";
            $coding_template->_static_serial_length = ($coding_template->static_serial_length) ? "ثابت" : "متغیر";

            $coding_template->_models = [];
            foreach($coding_template->get_models() as $model){
                $coding_template->_models[] = Coding_template_model::GET_ALL_MODELS($model);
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
            $check_permission = check_user_permission('modiriate_sazman.ettelaate_paye.shomaye_gozari.new');
        } else {
            $check_permission = check_user_permission('modiriate_sazman.ettelaate_paye.shomaye_gozari.edit');
        }

        if(!$check_permission){
            $main_content = $this->load->view('no_permission', $data, true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }


        $coding_template = new Coding_template_model();

        if($id > 0){
            $coding_template->load($id);
        }

        $data['coding_template'] = $coding_template;
        $data['allocation_methods'] = Coding_template_model::GET_ALLOCATION_METHODS();
        $data['dynamic_prefix_formats'] = Coding_template_model::GET_DYNAMIC_PREFIX_FORMATS();
        $data['models'] = Coding_template_model::GET_ALL_MODELS();

        $main_content = $this->load->view('base/coding_template/edit', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }
   
    //----------------------------------------------------------------------------
   
    public function save()
    {
        $check_permission = true;
        $id = input_post_int("id" , -1);
        if ($id <= 0) {
            $check_permission = check_user_permission('modiriate_sazman.ettelaate_paye.shomaye_gozari.new');
        } else {
            $check_permission = check_user_permission('modiriate_sazman.ettelaate_paye.shomaye_gozari.edit');
        }

        if(!$check_permission){
            echo json_encode([ "code"=>-1 , "message"=>"شما دسترسی لازم برای انجام این عملیات را ندارید."]);
            return;
        }

        $coding_template = new Coding_template_model();
        if($id > 0){
            $coding_template->load($id);
        }

        $coding_template->title = input_post_string("title" , "");
        $coding_template->allocation_method = input_post_string("allocation_method" , "MANUAL");
        $coding_template->check_uniqueness = input_post_bool("check_uniqueness" , false);
        $coding_template->serial_length = input_post_int("serial_length" , 4);
        $coding_template->serial_start = input_post_int("serial_start" , 0);
        $coding_template->serial_end = input_post_int("serial_end" , 9999);
        $coding_template->dynamic_prefix_format = input_post_string("dynamic_prefix_format" , "YYYYMMDD");
        $coding_template->static_prefix = input_post_string("static_prefix" , "");

        $coding_template->static_serial_length = input_post_bool('static_serial_length', false);
        $models = $this->input->post("models");
        if(!$models){
            $models = [];
        }
        $coding_template->set_models($models);

        $v = $coding_template->validate();
        if($v["code"] < 1){
            echo json_encode($v);
            return;
        }

        $coding_template->save();

        echo json_encode(["code"=>1 , "message"=>"نوع شماره گذاری با موفقیت ذخیره شد." , "id"=>$coding_template->PK()]);
    }

    //----------------------------------------------------------------------------
}
