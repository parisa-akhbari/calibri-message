<?php
defined('BASEPATH') or exit('No direct script access allowed');
ob_start();

class Welcome extends Authenticated_Controller
{
   //----------------------------------------------------------------------------
   public function index()
   {
      $this->load->library("App_info");
      $this->load->model("base/Menu_model");
      check_user_permission();
      //--------
      $data['show_change_password_notification'] = $this->_show_password_change_notification();
      $data['change_password_url'] = site_url('base/profile/change_password');
      $data['expire_password_time'] = Dictionary_model::GET_DICTIONARY('system','change-password-notification')->value ?? 30;
      $main_content = $this->load->view('home', $data, true);
      $this->template->set_layout("index");
      $this->template->set_content($main_content);
      $this->template->set_content(App_info::GET_VERSION(), "app_version");
      $this->template->render();
   }
   //----------------------------------------------------------------------------
   public function error404()
   {
      $data[] = '';
      $main_content = $this->load->view('404', $data, true);
      
      $this->template->set_content($main_content);
      $this->template->render();
   }
   //--------------------------------------------------------------------------

   public function save_acvive_employ($guid)
   {
      $employ = Employ_model::FIND_ONE_BY_GUID($guid);
      if(!$employ){
         echo json_encode([
            'code'=>1,
            'message'=>"#1357"
         ]);
         return;
      }

      $active_employs = Employ_model::GET_USER_ACTIVE_EMPLOYS($this->current_user);

      if(count($active_employs) < 1){
         echo json_encode([
            'code'=>1,
            'message'=>"#1400"
         ]);
         return;
      }

      $found = false;
      foreach($active_employs as $emp){
         if($emp->guid === $employ->guid){
            $found = true;
            break;
         }
      }

      if(!$found){
         echo json_encode([
            'code'=>1,
            'message'=>"#1401"
         ]);
         return;
      }

      $this->current_user->update_metadata("selected-id-employ" , $employ->PK());
      $this->current_user->save();
      
      echo json_encode(["code"=>1 , "message"=>"OK"]);
   }

   //--------------------------------------------------------------------------

    public function save_user_sale_tahsili($guid)
    {
        $this->current_user->update_metadata("guid_sale_tahsili", $guid);
        $this->current_user->save();

        echo json_encode(["code"=>1 , "message"=>"OK"]);
    }

    //--------------------------------------------------------------------------

    protected function _show_password_change_notification()
    {
        $last_change_password = $this->current_user->get_metadata('password_change_date',false);
        if ($last_change_password){
            $expire_password_time = Dictionary_model::GET_DICTIONARY('system','change-password-notification');
            $current_date = date('Y-m-d');
            return strtotime($current_date) - strtotime($last_change_password) > (intval($expire_password_time->value)*24*60*60);
        }else{
            return true;
        }
    }

   // -------------------------------------------------------------------------

    public function get_unread_letters()
    {
        $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode([
                'show_letter_url' => site_url('correspondence/letter_referral/index/inbox'),
                'count' => $this->getUnreadedLettersCount(),
            ]))
            ->_display();
        exit();
    }
   // -------------------------------------------------------------------------
}
