<?php
defined('BASEPATH') or exit('No direct script access allowed');

class File extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("base/File_model");
        $this->load->model("base/File_attachment_model");
    }

    // ------------------------------------------------------------------------

    protected function has_permission($object_class)
    {
        $this->load->model("base/Permission_model");

        $check_permission = false;
        if($object_class === "Employ_model"){
            $permissions = [
                Permissions_model::MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_NEW,
                Permissions_model::MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_EDIT,
            ];
            $check_permission = (count(Permission_model::FILTER_USER_PERMISSIONS($permissions, $this->current_user)) > 0) ? true : false;
        }
        
        if (!$check_permission){
            $main_content = $this->load->view('no_permission', [], true);
            $this->template->set_content($main_content);
            $this->template->render();
        }
        return $check_permission;
    }

    // ------------------------------------------------------------------------
   
    public function index($object_class, $object_guid)
    {
        $data['page_id'] = generateRandomString(8);
        $data["object_class"] = $object_class;
        $data['object_guid'] = $object_guid;
        
        if(!$this->has_permission($object_class)){
            return;
        }
            
        $main_content = $this->load->view('base/file/index', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------

    public function search()
    {
        $object_class = input_post_string("objectClass","");
        $object_guid = input_post_string("objectGuid" , "");

        if(!$this->has_permission($object_class)){
            return;
        }

        $data = [
            'page_index'=>input_post_int("pageIndex" , 0),
            'page_size'=>input_post_int("pageSize", 20),
            'numRows'=>0,
            'object_class'=>$object_class,
            'object_guid'=>$object_guid,
        ];

        $data['attachments'] = File_attachment_model::FIND($data , $data['numRows']);

        foreach($data['attachments'] as $attachment){
            $attachment->file = File_model::FIND_ONE_BY_GUID($attachment->guid_file);
            $attachment->file->is_image = $attachment->file->is_image();
            $attachment->file->url = $attachment->file->get_url();
            $attachment->datetime_persian = jdate("Y/m/d" , $attachment->datetime->getTimestamp());
        }

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    public function upload($config = [], $user_file_input_name = "file")
    {
        $object_class = input_post_string("objectClass","");
        $object_guid = input_post_string("objectGuid" , "");

        if(!$this->has_permission($object_class)){
            echo json_encode([
                'code'=>-1,
                'message'=>'مجاز به اپلود فایل نیستید.'
            ]);
            return;
        }


        $today = new DateTime();

        $inner_path = $today->format("Y/m/d") . '/';
        $upload_path = FCPATH . "/uploads/attachments/" . $inner_path;
        if (!is_dir($upload_path)) {
            @mkdir($upload_path, 0775, true);
            $fh = fopen($upload_path . "index.html", "w+") or die("Couldn't open file");
            fwrite($fh, "<html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>");
            fclose($fh);
        }

        $config['upload_path'] = $upload_path;
        if(!isset($config['allowed_types']))        $config['allowed_types'] = 'gif|jpg|png';
        if(!isset($config['max_size']))             $config['max_size'] = 1024*2;
        if(!isset($config['max_width']))            $config['max_width'] = 1024;
        if(!isset($config['max_height']))           $config['max_height'] = 1024;
        if(!isset($config['file_ext_tolower']))     $config['file_ext_tolower'] = true;
        if(!isset($config['encrypt_name']))         $config['encrypt_name'] = true;

        $this->load->library('upload', $config);

        if(!$this->upload->do_upload($user_file_input_name)){
            echo json_encode([
                'code'=>-1,
                'message'=>$this->upload->display_errors('<p>', '</p>')
            ]);
            return;
        }

        $upload_data = $this->upload->data();

        $file = new File_model();
        $file->id_user = $this->current_user->PK();
        $file->name = str_replace($upload_data['file_ext'], '', $upload_data['orig_name']);
        $file->raw_name = $upload_data['raw_name'];
        $file->type = $upload_data['file_ext'];
        $file->path = $inner_path;
        $file->save();

        $attachment = false;
        if($object_guid){
            $attachment = new File_attachment_model();
            $attachment->guid_file = $file->guid;
            $attachment->object_class = $object_class;
            $attachment->object_guid = $object_guid;
            $attachment->save();
        }

        echo json_encode([
            'code'=>1,
            'message'=>'OK',
            // 'upload_data'=>$upload_data,
            'file'=>$file,
            'attachment'=>$attachment
        ]);
    }

    // ------------------------------------------------------------------------

    public function upload_image()
    {
        $config = [
            'allowed_types'=>'gif|jpg|png',
        ];
        return $this->upload($config);
    }

    // ------------------------------------------------------------------------

    public function upload_pdf()
    {
        $config = [
            'allowed_types'=>'pdf',
        ];
        return $this->upload($config);
    }

    // ------------------------------------------------------------------------

    public function upload_zip()
    {
        $config = [
            'allowed_types'=>'zip',
        ];
        return $this->upload($config);
    }

    // ------------------------------------------------------------------------

    public function delete()
    {
        $object_class = input_post_string("objectClass","");
        $object_guid = input_post_string("objectGuid" , "");

        if(!$this->has_permission($object_class)){
            echo json_encode([
                'code'=>-1,
                'message'=>'مجاز به حذف فایل ضمیمه شده نیستید.'
            ]);
            return;
        }

        $attachment_guid = input_post_string("guid");
        $attachment = File_attachment_model::FIND_ONE_BY_GUID($attachment_guid);
        $attachment->deleted = true;

        $attachment->save_history();

        $attachment->id_user_modify = $this->current_user->PK();
        $attachment->datetime_modify = new Datetime();
        $attachment->save();

        echo json_encode([
            'code'=>1,
            'message'=>"OK"
        ]);
    }

    // ------------------------------------------------------------------------

    public function update()
    {
        $object_class = input_post_string("objectClass","");
        $object_guid = input_post_string("objectGuid" , "");

        if(!$this->has_permission($object_class)){
            echo json_encode([
                'code'=>-1,
                'message'=>'مجاز به اپلود فایل نیستید.'
            ]);
            return;
        }

        $file_guid = input_post_string("guid");
        $file = File_model::FIND_ONE_BY_GUID($file_guid);
        $file->name = input_post_string("name", '');
        $file->desc = input_post_string("desc", '');

        $v = $file->validate();
        if($v['code'] < 1){
            echo json_encode($v);
            return;
        }

        $file->save_history();

        $file->id_user_modify = $this->current_user->PK();
        $file->datetime_modify = new Datetime();
        $file->save();

        echo json_encode([
            'code'=>1,
            'message'=>"OK"
        ]);
    }

    // ------------------------------------------------------------------------
}
