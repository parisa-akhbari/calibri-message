<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
   //----------------------------------------------------------------------------
   public function new_item_group()
   {
      $data = (object) array(
         'idg' => -1,
         'title' => '',
         'img' => '',
         'marker' => '',
         'des' => '',
         'date_time' => 0
      );
      return $data;
   }
   //----------------------------------------------------------------------------
   public function get_list_group()
   {
      $sql = " select * from user_group order by idg DESC";
      $query = $this->db->query($sql);
      return $query;
   }
   //----------------------------------------------------------------------------
   public function get_one_item_group($idg = -1)
   {
      $sql = " select * from user_group where idg = " . $idg;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0)
         return $query->row();
      else
         return null;
   }
   //----------------------------------------------------------------------------
   public function update_save_data_group($data)
   {
      if ($data['idg'] <= 0) {
         $sql = " insert into user_group (marker, img, title, date_time, des) VALUES ( "
            . addquote($data['marker']) . " , "
            . addquote($data['img']) . " , "
            . addquote($data['title']) . " , "
            . $data['date_time'] . " , "
            . addquote($data['des']) . " ) ";
         $result = $this->db->query($sql);
         return $result;
      } else {
         $sql = " update user_group set "
            . " date_time = " . $data['date_time'] . " , "
            . " title = " . addquote($data['title']) . " , "
            . " des = " . addquote($data['des'])
            . " where idg = " . $data['idg'];
         $result = $this->db->query($sql);
         //------------
         $sql = " select * from user_group where idg = " . $data['idg'];
         $query = $this->db->query($sql);
         $row = $query->row();
         //------------
         if (($data['img'] != $row->img) && ($data['img'] != '')) {
            $file = base_url('/uploads/' . $row->img);
            $path = parse_url($file, PHP_URL_PATH);
            $file = $_SERVER['DOCUMENT_ROOT'] . $path;
            if (@getimagesize($file)) unlink($file);
            $sql = " update user_group set img = " . addquote($data['img']) . " where idg = " . $data['idg'];
            $result = $this->db->query($sql);
         }
         //------------
         if (($data['marker'] != $row->marker) && ($data['marker'] != '')) {
            $file = base_url('/uploads/' . $row->marker);
            $path = parse_url($file, PHP_URL_PATH);
            $file = $_SERVER['DOCUMENT_ROOT'] . $path;
            if (@getimagesize($file)) unlink($file);
            $sql = " update user_group set marker = " . addquote($data['marker']) . " where idg = " . $data['idg'];
            $result = $this->db->query($sql);
         }
         //------------
         return $result;
      }
   }
   //----------------------------------------------------------------------------
   public function delete_data_group($idg = -1)
   {
      $sql = " select * from user_group where idg = " . $idg;
      $query = $this->db->query($sql);
      $row = $query->row();
      //-----------
      $file = base_url('/uploads/' . $row->img);
      $path = parse_url($file, PHP_URL_PATH);
      $file = $_SERVER['DOCUMENT_ROOT'] . $path;
      if (@getimagesize($file))  unlink($file);
      //-----------
      $file = base_url('/uploads/' . $row->marker);
      $path = parse_url($file, PHP_URL_PATH);
      $file = $_SERVER['DOCUMENT_ROOT'] . $path;
      if (@getimagesize($file))  unlink($file);
      //-----------
      $sql = " delete from user_group where idg = " . $idg;
      $result = $this->db->query($sql);
      return $result;
   }
   //----------------------------------------------------------------------------
   public function check_delete_data_group($idg = -1)
   {
      $sql = " select * from user where idg = " . $idg;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0)
         return false;
      else
         return true;
   }
   //----------------------------------------------------------------------------
   public function delete_file_group($idg = -1, $myfile = 0)
   {
      $sql = " select * from user_group where idg = " . $idg;
      $query = $this->db->query($sql);
      $row = $query->row();
      //-----------
      if ($myfile == 1)  // marker
         $file = base_url('/uploads/' . $row->marker);
      else  // img
         $file = base_url('/uploads/' . $row->img);
      //-----------
      $path = parse_url($file, PHP_URL_PATH);
      $file = $_SERVER['DOCUMENT_ROOT'] . $path;
      if (@getimagesize($file)) unlink($file);
      //-----------
      $sql = " update user_group set img = " . addquote('') . " where idg = " . $idg;
      $result = $this->db->query($sql);
      return $result;
   }
   //----------------------------------------------------------------------------
   public function get_count_group()
   {
      $sql = " select count(*) as my_count from user_group ";
      $query = $this->db->query($sql);
      $row = $query->row();
      return $row->my_count;
   }
   //============================================================================
   public function new_item()
   {
      $data = (object) array(
         'idu' => -1,
         'idg' => -1,
         'idp' => -1,
         'username' => '',
         'password' => '',
         'des' => '',
         'date_time' => 0,
         'block' => 0
      );
      return $data;
   }
   //----------------------------------------------------------------------------
   public function get_one_item($idu = -1)
   {
      $sql = " select *,user.idg as idg2, user.idp as idp2 from user "
         . " left join user_group on user.idg = user_group.idg "
         . " left join person on user.idp = person.idp "
         . " where user.idu = " . $idu;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0)
         return $query->row();
      else
         return null;
   }
   //----------------------------------------------------------------------------
   public function get_list($idg = -1)
   {
      $str = '';
      if ($idg != -1)
         $str = " where user.idg = " . $idg;
      //--------
      $sql = " select *, user.date_time as u_date_time, user.des as u_des from user "
         . " left join user_group on user.idg = user_group.idg "
         . " left join person on user.idp = person.idp " . $str
         . " order by user.idu DESC ";
      $query = $this->db->query($sql);
      return $query;
   }
   //----------------------------------------------------------------------------
   public function update_save_data($data)
   {
      if ($data['idu'] <= 0) {
         $sql = " insert into user (idp, idg, block, date_time, username, password, des) VALUES ( "
            . $data['idp'] . " , "
            . $data['idg'] . " , "
            . $data['block'] . " , "
            . $data['date_time'] . " , "
            . addquote($data['username']) . " , "
            . addquote($data['password']) . " , "
            . addquote($data['des']) . " ) ";
      } else {
         $sql = " update user set "
            . " idp = " . $data['idp'] . " , "
            . " idg = " . $data['idg'] . " , "
            . " block = " . $data['block'] . " , "
            . " date_time = " . $data['date_time'] . " , "
            . " username = " . addquote($data['username']) . " , "
            . " password = " . addquote($data['password']) . " , "
            . " des = " . addquote($data['des'])
            . " where idu = " . $data['idu'];
      }
      $result = $this->db->query($sql);
      return $result;
   }
   //----------------------------------------------------------------------------
   public function get_count()
   {
      $sql = " select count(*) as my_count from user order by idu DESC ";
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         return $row->my_count;
      } else
         return 0;
   }
   //----------------------------------------------------------------------------
   public function delete_data($idu = -1)
   {
      $sql = " delete from user where idu = " . $idu;
      $result = $this->db->query($sql);
      return $result;
   }
   //----------------------------------------------------------------------------
   public function check_delete_data($idu = -1)
   {
      $result = true;
      //-----------
      $sql = " select * from p_like where idu = " . $idu;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0)
         $result = false;
      //-----------
      if ($result) {
         $sql = " select * from comments where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from basket where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from myorder where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from favorites where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from comparison where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from message where idu_ferestande = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from message where idu_girande = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from suggestions where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from ticket where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from notebook where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from notebook where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      if ($result) {
         $sql = " select * from faq where idu = " . $idu;
         $query = $this->db->query($sql);
         if ($query->num_rows() > 0)
            $result = false;
      }
      //-----------
      return $result;
   }
   //----------------------------------------------------------------------------
   public function check_for_login($data)
   {
      $sql = " select * from user where block = 0 and username = " . addquote($data['username']);
      $query = $this->db->query($sql);
      $user = $query->row();
      if ($query->num_rows() > 0 && password_verify($data['password'],$user->password))
         return $query->row();
      else
         return null;
   }
   //----------------------------------------------------------------------------
   public function check_username_gablan_estefade_shode($data)
   {
      if ($data['idu'] <= 0)
         $sql = " select * from user where username = " . addquote($data['username']);
      else
         $sql = " select * from user where username = " . addquote($data['username']) . ' And idu <> ' . $data['idu'];
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0)
         return true;
      else
         return false;
   }
   //----------------------------------------------------------------------------
   public function create_new_pass($idu = -1, $password = '')
   {
      $sql = " update user set "
         . " password = " . addquote($password)
         . " where idu = " . $idu;
      $result = $this->db->query($sql);
      return $result;
   }
   //----------------------------------------------------------------------------
   public function get_username($idu = -1)
   {
      $sql = " select * from user where idu = " . $idu;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         return $row->username;
      } else
         return '';
   }
   //----------------------------------------------------------------------------
   public function get_group_from_idu($idu = -1)
   {
      $sql = " select * from user where idu = " . $idu;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         return $row->idg;
      } else
         return 0;
   }
   //----------------------------------------------------------------------------
   public function get_block_from_idu($idu = -1)
   {
      $sql = " select * from user where idu = " . $idu;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         return $row->block;
      } else
         return -1;
   }
   //----------------------------------------------------------------------------
   public function get_idu_by_username($username = '')
   {
      $sql = " select * from user where username = " . addquote($username);
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         return $row->idu;
      } else
         return -1;
   }
   //----------------------------------------------------------------------------
   public function save_sms_data($smscode, $username)
   {
      $sql = " insert into user_sms (smd_time, smscode, username) VALUES ( "
         . time() . " , "
         . addquote($smscode) . " , "
         . addquote($username);
      $result = $this->db->query($sql);
      return $result;
   }
   //----------------------------------------------------------------------------
   public function get_last_smscode($username)
   {
      $sql = " select * from user_sms where username = " . addquote($username);
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         if (($row->smscode + 120) >= time())
            return $row->smscode;
         else
            return '';
      } else
         return '';
   }
   //----------------------------------------------------------------------------
   public function get_real_name($idu = -1)
   {
      $sql = " select * from user left join person on user.idp = person.idp where idu = " . $idu;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         return $row->fname . ' ' . $row->lname;
      } else
         return '';
   }
   //----------------------------------------------------------------------------
   public function get_mobile($idu = -1)
   {
      $sql = " select * from user left join person on user.idp = person.idp where idu = " . $idu;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         return $row->mobile1;
      } else
         return '';
   }
   //----------------------------------------------------------------------------
   public function get_email($idu = -1)
   {
      $sql = " select * from user left join person on user.idp = person.idp where idu = " . $idu;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         return $row->email;
      } else
         return '';
   }
   //----------------------------------------------------------------------------
   public function get_avatar($idu = -1)
   {
      $sql = " select * from user left join person on user.idp = person.idp where idu = " . $idu;
      $query = $this->db->query($sql);
      if ($query->num_rows() > 0) {
         $row = $query->row();
         return $row->img;
      } else
         return '';
   }
   //----------------------------------------------------------------------------

    public function update_metadata($idu, $metadata)
    {
        $sql = " update `user` set `metadata` = $metadata where idu = " . $idu;
        $result = $this->db->query($sql);
        return $result;
    }
    //----------------------------------------------------------------------------

    public function get_user_selected_employ($idu = -1)
    {
        $sql = "SELECT metadata FROM `user` WHERE `idu` = ".$idu;
        $result = $this->db->query($sql)->row();
        $metadata = (array)json_decode($result->metadata);
        return $metadata['selected-id-employ'];
    }
}
