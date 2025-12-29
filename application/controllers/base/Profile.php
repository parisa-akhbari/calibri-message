<?php defined('BASEPATH') or exit('No direct script access allowed');

class Profile extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("base/Permission_model");
    }

    // ------------------------------------------------------------------------

    public function index()
    {
        Menu_hit_model::HIT('OUjJN4Nb');

        if (!Permission_model::USER_HAS_PERMISSION(Permissions_model::USER_CHANGE_PASSWORD)) {
            $main_content = $this->load->view('no_permission', [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $data = [
            'page_id' => generateRandomString(6),
            'page_title'=>'تغییر کلمه عبور',
            'save_url' => site_url('base/profile/save/'),
        ];

        $main_content = $this->twig("base/profile/edit", $data, true);
        $main_content .= $this->twig("base/profile/edit.js", $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function change_password()
    {
        $permission = Permissions_model::EDUCATION_REGISTRATION_NEW;
        $user = null;
        $grant_admin_permissions = false;
        $idt_chart_tree = 20;
        $access = Permission_model::USER_HAS_PERMISSION($permission, $user, $grant_admin_permissions, $idt_chart_tree);
        log_message("debug", "User " . $this->current_user->get_username() . "has access: " . ($access ? "TRUE" : "FALSE"));

//        if(!Permission_model::USER_HAS_PERMISSION(Permissions_model::USER_CHANGE_PASSWORD)){
//            $main_content = $this->load->view("no_permission", [], true);
//            $this->template->set_content($main_content);
//            $this->template->render();
//            return;
//        }

        $data = [
            'page_id' => generateRandomString(6),
            'page_title'=>'تغییر کلمه عبور',
            'save_url' => site_url('base/profile/save/'),
        ];

        $main_content = $this->twig("base/profile/change_password", $data, true);
        $main_content .= $this->twig("base/profile/change_password.js", $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function save()
    {
        $_data = $this->input->post();

        if(
            (isset($_data['username']) && !Permission_model::USER_HAS_PERMISSION(Permissions_model::USER_CHANGE_USERNAME))
            or (isset($_data['password']) && !Permission_model::USER_HAS_PERMISSION(Permissions_model::USER_CHANGE_PASSWORD))
            ){
            echo json_encode([
                'code'=> -1,
                'message'=>"دسترسی لازم برای انجام این کار را ندارید."
            ]);
            return;
        }

        $user = new U_model($this->current_user->PK());

        if (isset($_data['username'])){

            $is_duplicate = $this->db->select()->from('user')->where('username',$_data['username'])->get()->row();

            if($is_duplicate) {
                echo json_encode([
                    'code' => -1,
                    "message" => "نام کاربری وارد شده تکراری است."
                ]);
                return false;
            }
            $user->set_username($_data['username']);
        }else{
            $password = $_data['password'];
            $passwordConfirmation = $_data['passwordConfirmation'];

            if($password != $passwordConfirmation) {
                echo json_encode([
                    'code' => -1,
                    "message" => "تکرار کلمه عبور مطابقت ندارد"
                ]);
                return false;
            }
            $user->set_password($password);
            $current_date = new DateTime();
            $user->update_metadata('password_change_date', $current_date->format('Y-m-d'));
        }

        $user->id_user_modify = $this->current_user->PK();
        $user->datetime_modify = new DateTime();
        $user->save();

        echo json_encode([
            'code'=>1,
            'message'=>"کلمه عبور با موفقیت بروزرسانی شد.",
        ]);
    }

    // ------------------------------------------------------------------------

    public function change_user_name()
    {
        if(!Permission_model::USER_HAS_PERMISSION(Permissions_model::USER_CHANGE_USERNAME)){
            $main_content = $this->load->view("no_permission", [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $data = [
            'page_id' => generateRandomString(6),
            'page_title'=>'تغییر نام کاربری',
            'save_url' => site_url('base/profile/save/'),
            'username' => $this->current_user->get_username(),
        ];


        $main_content = $this->twig("base/profile/change_username", $data, true);
        $main_content .= $this->twig("base/profile/change_username.js", $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function show_job_description()
    {
        $description = '';

        $active_employ = U_model::GET_CURRENT_USER_ACTIVE_EMPLOY();
        if ($active_employ){

            $hr_tree = HR_tree_model::GET_HR_TREE_BY_PATH($active_employ->id_hr_tree,0);
            $post = new Post_model($hr_tree->idx);

            $description = $post->des;
        }

        $data = [
            'page_id' => generateRandomString(6),
            'page_title'=>'مشاهده شرح شغلی',
            'save_url' => site_url('base/profile/save/'),
            'description' => $description,
        ];


        $main_content = $this->twig("base/profile/show_job_description", $data, true);
//        $main_content .= $this->twig("base/profile/change_username.js", $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    // public function config()
    // {
    //     if(!Permission_model::USER_HAS_PERMISSION(Permissions_model::USER_CHANGE_USERNAME)){
    //         $main_content = $this->load->view("no_permission", [], true);
    //         $this->template->set_content($main_content);
    //         $this->template->render();
    //         return;
    //     }

    //     $data = [
    //         'page_id' => generateRandomString(6),
    //         'page_title'=>'تنظیمات پنل کاربری',
    //         'save_url' => site_url('base/profile/save_config/'),
    //         'username' => $this->current_user->get_username(),
    //         'menuType' => $this->current_user->get_metadata('menuType') ? $this->current_user->get_metadata('menuType') :  'vertical',
    //     ];

    //     $main_content = $this->twig("base/profile/config", $data, true);
    //     $main_content .= $this->twig("base/profile/config.js", $data);
    //     $this->template->set_content($main_content);
    //     $this->template->render();
    // }

    // // ------------------------------------------------------------------------

    // public function save_config()
    // {
    //     $menuType = input_post_string('menuType');
    //     $user = new U_model($this->current_user->PK());

    //     $user->update_metadata('menuType',$menuType);

    //     $user->save();


    //     echo json_encode([
    //         'code'=>1,
    //         'message'=>"تنظیمات پنل با موفقیت ذخیره شد.",
    //     ]);


    // }

}