<?php
defined('BASEPATH') or exit('No direct script access allowed');
ob_start();

class User extends CI_Controller
{
   //----------------------------------------------------------------------------
   public function index()
   {
      $this->load->model('User_model');
      $data['select'] = $this->User_model->get_list();
      $data['page_id'] = generateRandomString(20);
      //--------
      $check_permission = check_user_permission('user.user.list');
      if ($check_permission)
         $main_content = $this->load->view('user/items', $data, true);
      else
         $main_content = $this->load->view('no_permission', $data, true);
      $template = new Template();
      $template->set_content($main_content);
      $template->set_layout("dialog");
      $template->render();
   }
   //----------------------------------------------------------------------------
   public function list()
   {
      $page_id = input_post_string('page_id');
      $mylist = array();
      //-------
      $check_permission = check_user_permission('ekip.ekip.list');
      if ($check_permission) {
         $this->load->model('User_model');
         $select = $this->User_model->get_list();
         //-------
         $i = 0;
         foreach ($select->result_array() as $row) {
            $str = '<button type="button" class="btn btn-success btn-outline-success btn-icon" title="ویرایش" onclick="edit_item_' . $page_id . '(' . $row['idu'] . ');"><span class="iconify" data-icon="fluent:data-usage-edit-20-regular"></span></button>';
            $str .= '<button type="button" class="btn btn-danger btn-outline-danger btn-icon" title="حذف" onclick="delete_item_' . $page_id . '(' . $row['idu'] . ');"><span class="iconify" data-icon="fluent:delete-28-regular"></span></button>';
            $mylist[$i]['idu'] = $str;
            $mylist[$i]['fname'] = $row['fname'];
            $mylist[$i]['lname'] = $row['lname'];
            $mylist[$i]['title'] = $row['title'];
            $mylist[$i]['u_des'] = $row['u_des'];
            $mylist[$i]['username'] = $row['username'];
            if ($row['block'] == 1)
               $mylist[$i]['block'] = '<span class="iconify" data-icon="simple-icons:adblock"></span>';
            else
               $mylist[$i]['block'] = '';
            $mylist[$i]['short'] = mb_substr(strip_tags($row['u_des']), 0, 32, "utf-8");
            $mylist[$i]['u_date_time'] = '<div class="ltr">' . jdate("Y/m/d H:i:s", $row['u_date_time'], "", "", "fa") . ' ;; ' . date('m/d/Y H:i:s', $row['u_date_time']) . '</div>';
            $i++;
         }
         //--------
         echo json_encode([
            'mylist' => $mylist,
            'code' => 1,
            'message' => ''
         ]);
      } else
         echo json_encode([
            'mylist' => $mylist,
            'code' => -1,
            'message' => 'شما دسترسی لازم برای انجام این کار را ندارید'
         ]);
   }
   //----------------------------------------------------------------------------
   public function item($idu = -1)
   {
      $check_permission = true;
      $idu = intval($idu);
      $data['page_id'] = generateRandomString(20);
      //--------
      $this->load->model('User_model');
      if ($idu <= 0) {
         $check_permission = check_user_permission('user.user.new');
         $data['select'] = $this->User_model->new_item();
      } else {
         $check_permission = check_user_permission('user.user.edit');
         $data['select'] = $this->User_model->get_one_item($idu);
      }
      //--------
      if (!$data['select']) {
         $check_permission = check_user_permission('user.user.new');
         $data['select'] = $this->User_model->new_item();
      }
      //--------
      if ($check_permission)
         $main_content = $this->load->view('user/item', $data, true);
      else
         $main_content = $this->load->view('no_permission', $data, true);
      $template = new Template();
      $template->set_content($main_content);
      $template->set_layout("dialog");
      $template->render();
   }
   //----------------------------------------------------------------------------
   public function update_save_data()
   {
      $data['idu'] = input_post_int('idu', -1);
      $data['idg'] = input_post_int('idg', -1);
      $data['idp'] = input_post_int('idp', -1);
      $data['block'] = input_post_int('block', 0);
      $data['username'] = input_post_string('username');
      $data['password'] = input_post_string('password');
      $data['des'] = input_post_string('des');
      $data['date_time'] = time();
      //--------
      $check_permission = true;
      if ($data['idu'] > 0)
         $check_permission = check_user_permission('user.user.edit');
      else
         $check_permission = check_user_permission('user.user.new');
      //--------
      if ($check_permission) {
         $this->load->model('User_model');
         $check_username = $this->User_model->check_username_gablan_estefade_shode($data);
         if ($check_username)
            echo json_encode(['code' => -1, 'message' => 'این نام کاربری قبلا استفاده شده است']);
         else {
            $result = $this->User_model->update_save_data($data);
            if ($result) {
               if ($data['idu'] > 0)
                  echo json_encode(['code' => 2, 'message' => 'اطلاعات با موفقیت ویرایش شد']);
               else {
                  $this->load->model('Person_model');
                  $real_name = $this->Person_model->get_real_name($data['username']);
                  $idu = $this->User_model->get_idu_by_username($data['username']);
                  send_message(1, 0, 0, $idu, 4, $real_name, $data['username'], $data['password']);
                  echo json_encode(['code' => 1, 'message' => 'اطلاعات با موفقیت ثبت شد']);
               }
            } else
               echo json_encode(['code' => -1, 'message' => 'مشکلی در ثبت اطلاعات به وجود آمده است']);
         }
      } else
         echo json_encode(['code' => -2, 'message' => 'شما دسترسی لازم برای انجام این کار را ندارید']);
   }
   //---------------------------------------------------------------------------- 
   public function delete_data()
   {
      $idu = input_post_int('idu', -1);
      //--------
      $check_permission = check_user_permission('user.user.delete');
      if ($check_permission) {
         $this->load->model('User_model');
         $result = $this->User_model->check_delete_data($idu);
         if ($result) {
            $result = $this->User_model->delete_data($idu);
            if ($result)
               echo json_encode(['code' => 1, 'message' => 'با موفقیت حذف شد']);
            else
               echo json_encode(['code' => -1, 'message' => 'خطایی در حذف رخ داده است']);
         } else
            echo json_encode(['code' => -2, 'message' => 'امکان حذف این گزینه وجود ندارد']);
      } else
         echo json_encode(['code' => -3, 'message' => 'شما دسترسی لازم برای انجام این کار را ندارید']);
   }
   //----------------------------------------------------------------------------
   public function profile()
   {
      $check_permission = true;
      $idu = get_session_idu();
      $data['page_id'] = generateRandomString(20);
      $check_permission = check_user_permission('user.user.profile');
      //--------
      $this->load->model('User_model');
      $data['select'] = $this->User_model->get_one_item($idu);
      //--------
      if ($check_permission)
         $main_content = $this->load->view('user/item', $data, true);
      else
         $main_content = $this->load->view('no_permission', $data, true);
      $template = new Template();
      $template->set_content($main_content);
      $template->set_layout("dialog");
      $template->render();
   }
   //----------------------------------------------------------------------------
   public function load_user()
   {
      $check_permission = check_user_permission('user.group.load');
      if ($check_permission) {
         $this->load->model('User_model');
         $select = $this->User_model->get_list();
         echo '<option value="0">-----</option>';
         foreach ($select->result_array() as $row) {
            echo '<option value="' . $row['idu'] . '">' . $row['fname'] . ' ' . $row['lname'] . '</option>';
         }
      } else
         echo '<option value="0">عدم دسترسی</option>';
   }
   //----------------------------------------------------------------------------
   public function load_user_edit()
   {
      $idu = input_post_int('idu', -1);
      //--------
      $check_permission = check_user_permission('user.user.load');
      if ($check_permission) {
         $this->load->model('User_model');
         $select = $this->User_model->get_list();
         echo '<option value="0">-----</option>';
         foreach ($select->result_array() as $row) {
            if ($row['idu'] == $idu)
               $selected = 'selected';
            else
               $selected = '';
            echo '<option value="' . $row['idu'] . '"' . $selected . '>' . $row['fname'] . ' ' . $row['lname'] . '</option>';
         }
      } else
         echo '<option value="0">عدم دسترسی</option>';
   }
   //============================================================================
   public function items_group()
   {
      $this->load->model('User_model');
      $data['select'] = $this->User_model->get_list_group();
      $data['page_id'] = generateRandomString(20);
      //--------
      $check_permission = check_user_permission('user.group.list');
      if ($check_permission)
         $main_content = $this->load->view('user/items_group', $data, true);
      else
         $main_content = $this->load->view('no_permission', $data, true);
      $template = new Template();
      $template->set_content($main_content);
      $template->set_layout("dialog");
      $template->render();
   }
   //----------------------------------------------------------------------------
   public function list_group()
   {
      $page_id = input_post_string('page_id');
      $mylist = array();
      //-------
      $check_permission = check_user_permission('ekip.group.list');
      if ($check_permission) {
         $this->load->model('User_model');
         $select = $this->User_model->get_list_group();
         //-------
         $i = 0;
         foreach ($select->result_array() as $row) {
            $str = '<button type="button" class="btn btn-success btn-outline-success btn-icon" title="ویرایش" onclick="edit_item_' . $page_id . '(' . $row['idg'] . ');"><span class="iconify" data-icon="fluent:data-usage-edit-20-regular"></span></button>';
            $str .= '<button type="button" class="btn btn-danger btn-outline-danger btn-icon" title="حذف" onclick="delete_item_' . $page_id . '(' . $row['idg'] . ');"><span class="iconify" data-icon="fluent:delete-28-regular"></span></button>';
            $str .= '<button type="button" class="btn btn-primary btn-outline-primary btn-icon" title="کپی" onclick="copy_item_' . $page_id . '(' . $row['idg'] . ');"><span class="iconify" data-icon="fluent:document-copy-48-regular"></span></button>';
            $mylist[$i]['idg'] = $str;
            $mylist[$i]['des'] = $row['des'];
            $mylist[$i]['title'] = $row['title'];
            $mylist[$i]['date_time'] = jdate("Y/m/d H:i:s", $row['date_time'], "", "", "fa") . ' ;; ' . date('m/d/Y H:i:s', $row['date_time']);
            if ($row['img'] == '')
               $mylist[$i]['img'] = '<img class="img-40" src="' . base_url('images/no-image.png') . '">';
            else
               $mylist[$i]['img'] = '<img class="img-40" src="' . base_url('uploads/') . $row['img'] . '">';
            if ($row['marker'] == '')
               $mylist[$i]['marker'] = '<img class="img-40" src="' . base_url('images/no-marker.png') . '">';
            else
               $mylist[$i]['marker'] = '<img class="img-40" src="' . base_url('uploads/') . $row['marker'] . '">';
            $mylist[$i]['short'] = mb_substr(strip_tags($row['des']), 0, 32, "utf-8");
            $mylist[$i]['date_time'] = '<div class="ltr">' . jdate("Y/m/d H:i:s", $row['date_time'], "", "", "fa") . ' ;; ' . date('m/d/Y H:i:s', $row['date_time']) . '</div>';
            $i++;
         }
         //--------
         echo json_encode([
            'mylist' => $mylist,
            'code' => 1,
            'message' => ''
         ]);
      } else
         echo json_encode([
            'mylist' => $mylist,
            'code' => -1,
            'message' => 'شما دسترسی لازم برای انجام این کار را ندارید'
         ]);
   }
   //----------------------------------------------------------------------------
   public function item_group($idg = -1)
   {
      $check_permission = true;
      $idg = intval($idg);
      $data['page_id'] = generateRandomString(20);
      //--------
      $this->load->model('User_model');
      if ($idg <= 0) {
         $check_permission = check_user_permission('user.group.new');
         $data['select'] = $this->User_model->new_item_group();
         $data['users'] = $this->User_model->get_list(-2);
      } else {
         $check_permission = check_user_permission('user.group.edit');
         $data['select'] = $this->User_model->get_one_item_group($idg);
         $data['users'] = $this->User_model->get_list($idg);
      }
      //--------
      if (!$data['select']) {
         $check_permission = check_user_permission('user.group.new');
         $data['select'] = $this->User_model->new_item_group();
         $data['users'] = $this->User_model->get_list(-2);
      }
      //--------
      if ($check_permission)
         $main_content = $this->load->view('user/item_group', $data, true);
      else
         $main_content = $this->load->view('no_permission', $data, true);
      $template = new Template();
      $template->set_content($main_content);
      $template->set_layout("dialog");
      $template->render();
   }
   //----------------------------------------------------------------------------
   public function update_save_data_group()
   {
      $data['idg'] = input_post_int('idg', -1);
      $data['des'] = input_post_string('des');
      $data['title'] = input_post_string('title');
      $data['img'] = input_post_file('img', 'user');
      $data['marker'] = input_post_file('marker', 'user');
      $data['lang'] = input_post_int('lang', 0);
      $data['date_time'] = time();
      //--------
      $check_permission = true;
      if ($data['idg'] > 0)
         $check_permission = check_user_permission('user.group.edit');
      else
         $check_permission = check_user_permission('user.group.new');
      //--------
      if ($check_permission) {
         $this->load->model('User_model');
         $result = $this->User_model->update_save_data_group($data);
         if ($result) {
            if ($data['idg'] > 0)
               echo json_encode(['code' => 2, 'message' => 'اطلاعات با موفقیت ویرایش شد']);
            else
               echo json_encode(['code' => 1, 'message' => 'اطلاعات با موفقیت ثبت شد']);
         } else
            echo json_encode(['code' => -1, 'message' => 'مشکلی در ثبت اطلاعات به وجود آمده است']);
      } else
         echo json_encode(['code' => -2, 'message' => 'شما دسترسی لازم برای انجام این کار را ندارید']);
   }
   //----------------------------------------------------------------------------
   public function delete_data_group()
   {
      $idg = input_post_int('idg', -1);
      //--------
      $check_permission = check_user_permission('user.group.delete');
      if ($check_permission) {
         $this->load->model('User_model');
         $result = $this->User_model->check_delete_data_group($idg);
         if ($result) {
            $result = $this->User_model->delete_data_group($idg);
            if ($result)
               echo json_encode(['code' => 1, 'message' => 'با موفقیت حذف شد']);
            else
               echo json_encode(['code' => -1, 'message' => 'خطایی در حذف رخ داده است']);
         } else
            echo json_encode(['code' => -2, 'message' => 'امکان حذف این گزینه وجود ندارد']);
      } else
         echo json_encode(['code' => -3, 'message' => 'شما دسترسی لازم برای انجام این کار را ندارید']);
   }
   //----------------------------------------------------------------------------
   public function delete_file_group()
   {
      $idg = input_post_int('idg', -1);
      $myfile = input_post_int('myfile', -1);
      //--------
      $check_permission = check_user_permission('user.group.edit');
      if ($check_permission) {
         $this->load->model('User_model');
         $result = $this->User_model->delete_file_group($idg, $myfile);
         if ($result)
            echo json_encode(['code' => 1, 'message' => 'فایل با موفقیت حذف شد']);
         else
            echo json_encode(['code' => -1, 'message' => '  خطایی در حذف فایل رخ داده است']);
      } else
         echo json_encode(['code' => -2, 'message' => 'شما دسترسی لازم برای انجام این کار را ندارید']);
   }
   //----------------------------------------------------------------------------
   public function copy_data_group()
   {
      $idg = input_post_int('idg', -1);
      //--------
      $check_permission = check_user_permission('user.group.copy');
      if ($check_permission) {
         $this->load->model('User_model');
         $select = $this->User_model->get_one_item_group($idg);
         $data['idg'] = -1;
         $data['marker'] = $select->marker;
         $data['img'] = $select->img;
         $data['title'] = $select->title;
         $data['lang'] = $select->lang;
         $data['des'] = $select->des;
         $data['date_time'] = time();
         $result = $this->User_model->update_save_data_group($data);
         // get last id
         $idg = 0;
         if ($result)
            echo json_encode(['code' => 1, 'message' => 'با موفقیت کپی شد', 'idg' => $idg]);
         else
            echo json_encode(['code' => -1, 'message' => 'خطایی در کپی رخ داده است']);
      } else
         echo json_encode(['code' => -3, 'message' => 'شما دسترسی لازم برای انجام این کار را ندارید']);
   }
   //----------------------------------------------------------------------------
   public function load_group()
   {
      $check_permission = check_user_permission('user.group.load');
      if ($check_permission) {
         $this->load->model('User_model');
         $select = $this->User_model->get_list_group();
         echo '<option value="0">-----</option>';
         foreach ($select->result_array() as $row) {
            echo '<option value="' . $row['idg'] . '">' . $row['title'] . '</option>';
         }
      } else
         echo '<option value="0">عدم دسترسی</option>';
   }
   //----------------------------------------------------------------------------
   public function load_group_edit()
   {
      $idg = input_post_int('idg', -1);
      //--------
      $check_permission = check_user_permission('user.group.load');
      if ($check_permission) {
         $this->load->model('User_model');
         $select = $this->User_model->get_list_group();
         echo '<option value="0">-----</option>';
         foreach ($select->result_array() as $row) {
            if ($row['idg'] == $idg)
               $selected = 'selected';
            else
               $selected = '';
            echo '<option value="' . $row['idg'] . '"' . $selected . '>' . $row['title'] . '</option>';
         }
      } else
         echo '<option value="0">عدم دسترسی</option>';
   }
   //============================================================================
   public function submit_login()
   {
      $this->load->library('session');

      $data = [];
      $data['username'] = input_post_string('username');
      $data['password'] = input_post_string('password');

      if(!$data['username']){
         echo json_encode(['code' => -20, 'message' => 'نام کاربری، وارد نشده است.']);
         return;
      }

      if(!$data['password']){
         echo json_encode(['code' => -21, 'message' => 'کلمه عبور، وارد نشده است.']);
         return;
      }

      $captchText = input_post_string('captcha');

      if(!$captchText){
         echo json_encode(['code' => -23, 'message' => 'تصویر امنیتی، وارد نشده است.']);
         return;
      }

      $expiration = time() - 7200; // Two hour limit
      $this->db->where('captcha_time < ', $expiration)
         ->delete('captcha');

      $sql = 'SELECT COUNT(*) AS count FROM captcha WHERE word = ? AND ip_address = ? AND captcha_time > ?';
      $binds = array(input_post_string('captcha'), $this->input->ip_address(), $expiration);
      $query = $this->db->query($sql, $binds);
      $row = $query->row();

      if($row->count < 1){
         echo json_encode(['code' => -24, 'message' => 'تصویر امنیتی، نادرست است.']);
         return;
      }

      $this->load->model('User_model');
      $result = $this->User_model->check_for_login($data);
      if ($result) {
         $this->session->set_userdata([
            "idu" => $result->idu,
            "username" => $result->username
         ]);
         Microservice::CREATE_USER_TOKEN($result->idu);
         echo json_encode(['code' => 1, 'idu' => $result->idu, 'message' => 'با موفقیت وارد سایت شدید', 'redirect_url' => site_url('')]);
      } else {
         echo json_encode(['code' => -1, 'message' => 'نام کاربری یا رمز عبور اشتباه است']);
      }
   }
   //----------------------------------------------------------------------------
   public function login_otp()
   {
      $this->load->library('session');
      $_data = $this->input->post();
      $mobile = fix_mobile($_data['mobile']);
       if(!validate_mobile($mobile)) {
           echo json_encode([
               'code'=>-1,
               'message' => 'شماره موبایل وارد شده صحیح نیست'
           ]);
           return false;
       }
      $user = U_model::DB_TABLE;
      $person = Person_model::DB_TABLE;
      $user = $this->db->select("$user.idu")
            ->join($user,"$user.idp = $person.idp")
            ->where("$person.mobile",$mobile)
            ->get($person);

      if($user->num_rows() == 0) {
         echo json_encode([
            'code'=>-1,
            'message' => 'شماره موبایل موردنظر یافت نشد'
         ]);
         return false;
      }
      
      $token = One_time_token_model::GET_TOKEN($mobile);

      echo json_encode([
         'code'=>1,
         'mobile' => $mobile,
         'message' => 'کد اعتبار سنجی ارسال شد'
      ]);
   }
   //----------------------------------------------------------------------------
   public function submit_otp()
   {
      $this->load->library('session');
      $_data = $this->input->post();
      $mobile = $_data['mobile'];
      $code = $_data['code'];
      $user_table = U_model::DB_TABLE;
      $person = Person_model::DB_TABLE;

      $is_valid_token = One_time_token_model::FIND([
         'mobile' => $mobile,
         'code' => $code,
         'is_valid' => 1
      ]);

      if($is_valid_token) {
         $user = $this->db->select("$user_table.*")
                     ->join($user_table,"$user_table.idp = $person.idp")
                     ->where("$person.mobile",$mobile)
                     ->get($person)->row_array();

         if ($user) {
            $this->session->set_userdata([
               "idu" => $user['idu'],
               "username" => $user['username']
            ]);
            Microservice::CREATE_USER_TOKEN($user['idu']);
            echo json_encode(['code' => 1, 'idu' => $user['idu'], 'message' => 'با موفقیت وارد سایت شدید', 'redirect_url' => site_url('')]);
         } else {
            echo json_encode(['code' => -1, 'message' => 'نام کاربری یا رمز عبور اشتباه است']);
         }
      }else{
         echo json_encode([
            'code'=>-1,
            'message' => 'ورود ناموفق'
         ]);
      }
   }
   //----------------------------------------------------------------------------
   public function refresh_captcha()
   {
      $this->load->helper('captcha');
      $config = array(
         'pool'        => '0123456789',
         'colors'      => array(
            'background'  => array(255, 255, 255),
            'border'      => array(200, 200, 200),
            'text'        => array(0, 0, 0),
            'grid'        => array(255, 200, 200)
         ),
         'img_path'    => 'captcha_images/',
         'img_url'     => base_url('captcha_images'),
         'img_width'   => '140',
         'img_height'  => 40,
         'word_length' => 4,
      );
      $captcha = create_captcha($config);

      $cdata = array(
         'captcha_time'  => $captcha['time'],
         'ip_address'    => $this->input->ip_address(),
         'word'          => $captcha['word']
      );
      $query = $this->db->insert_string('captcha', $cdata);
      $this->db->query($query);
      
      $this->session->unset_userdata('captchaCode');
      $this->session->set_userdata('captchaCode', $captcha['word']);
      echo $captcha['image'];
   }
   //----------------------------------------------------------------------------
   public function login()
   {
      $this->load->helper('captcha');
      $config = array(
         'pool'        => '0123456789',
         'colors'      => array(
            'background'  => array(255, 255, 255),
            'border'      => array(200, 200, 200),
            'text'        => array(0, 0, 0),
            'grid'        => array(255, 200, 200)
         ),
         'img_path'    => 'captcha_images/',
         'img_url'     => base_url('captcha_images'),
         'img_width'   => '140',
         'img_height'  => 40,
         'word_length' => 4,
      );
      $captcha = create_captcha($config);

      $data['captchaImg'] = $captcha['image'];

      $cdata = array(
         'captcha_time'  => $captcha['time'],
         'ip_address'    => $this->input->ip_address(),
         'word'          => $captcha['word']
      );
      $query = $this->db->insert_string('captcha', $cdata);
      $this->db->query($query);
      //--------
      $this->load->view('user/login', $data);
   }
   //----------------------------------------------------------------------------
   public function logout()
   {
      Microservice::DELETE_USER_TOKEN(intval($this->session->userdata('idu')));
      
      $this->load->library('session');
      $this->session->unset_userdata(['idu','username']);
   
      redirect(site_url(''));
   }
   //----------------------------------------------------------------------------
   public function forget_password()
   {
      $username = input_post_string('username_reset');
      //--------
      $this->load->model('User_model');
      $idu = $this->User_model->check_email_mobile($username);
      if ($idu > 0) {
         $new_pass = generateRandomString(8);
         $this->User_model->create_new_pass($idu, $new_pass);
         $real_name = $this->User_model->get_real_name($idu);
         send_message(1, 0, 0, $idu, 2, $real_name, $new_pass);
         echo json_encode(['code' => 1, 'message' => 'کلمه عبور جدید ارسال شد']);
      } else
         echo json_encode(['code' => -1, 'message' => 'برای اطلاعات فوق موردی وجود ندارد']);
   }
   //----------------------------------------------------------------------------
   public function update_active_employee($employee_id) {
        $idu = get_session_idu();
        $this->load->model('User_model');
        $metadata = [];
        $current_employee = $this->User_model()->get_metadata($idu);

        $metadata['metadata'] = json_encode([
            'selected-id-employ' => $employee_id
        ]);

        $result = $this->User_model()->update_metadata($idu,$metadata);

    }
   
}
