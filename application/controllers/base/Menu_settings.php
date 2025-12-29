<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menu_settings extends Authenticated_Controller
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
        Menu_hit_model::HIT("VmXJtEEX");

        $data = [
            'page_id' => generateRandomString(6),
            'getTreeUrl' => site_url('base/menu_settings/tree'),
            'viewUrl' => site_url('base/menu_settings/view')
        ];
    
        $check_permission = check_user_permission('system.menu_settings');
        if ($check_permission){
            $main_content = $this->twig('base/menu_settings/index', $data, true);
            $main_content .= $this->twig('base/menu_settings/index.js', $data, true);
        }else
            $main_content = $this->load->view('no_permission', $data, true);
    
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------
   
    public function tree()
    {
        $check_permission = check_user_permission('system.menu_settings');
        if (!$check_permission){
            throw new Exception("Access denied", 1);
            return;
        }

        $tree = Menu_model::GET_TREE();

        $data['tree'] = $tree;

        echo json_encode($data);
    }

    //----------------------------------------------------------------------------

    public function view()
    {
        $check_permission = check_user_permission('system.menu_settings');
        if (!$check_permission){
            throw new Exception("Access denied", 1);
            return;
        }

        $id = input_post_int('id');
        $menu = new Menu_model($id);

        $permission = new Permission_model($menu->id_permission);

        $permissionPath = Permission_model::GET_NODE_TITLE_PATH($permission->guid);

        $data = [
            'page_id' => generateRandomString(8),
            'menu' => $menu,
            'permissionPath' => $permissionPath,
            'permissionCode' => $permission->code,
        ];

        $main_content = $this->twig('base/menu_settings/view', $data, true);
        $main_content .= $this->twig('base/menu_settings/view.js', $data, true);
        $this->template->set_content($main_content);
        $this->template->set_layout("dialog");
        $this->template->render();
    }


    //----------------------------------------------------------------------------
}
