<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Note extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("base/Note_model");
    }

    // ------------------------------------------------------------------------

    protected function has_permission($object_class)
    {
        return true;
        $this->load->model("base/Permission_model");

        $check_permission = false;
        if($object_class === "Darkhaste_hamkari_model"){
            $permissions = [
                Permissions_model::MANABEE_ENSANI_DARKHASTE_HAMKARI_VIEW,
                Permissions_model::MANABEE_ENSANI_DARKHASTE_HAMKARI_MOSAHEBE_KOMITE_JAZB,
                Permissions_model::MANABEE_ENSANI_DARKHASTE_HAMKARI_BARASI_AVALIE,
                Permissions_model::MANABEE_ENSANI_DARKHASTE_HAMKARI_MOSAHEBE_KOMITE_TAKHASOSI_VA_DEMO,
            ];
            $check_permission = (count(Permission_model::FILTER_USER_PERMISSIONS($permissions, $this->current_user)) > 0) ? true : false;
        }
        if($object_class === "Employ_model"){
            $permissions = [
                Permissions_model::MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_NEW,
                Permissions_model::MANABEE_ENSANI_KARGOZINI_AHKAME_KARGOZINI_EDIT,
            ];
            $check_permission = (count(Permission_model::FILTER_USER_PERMISSIONS($permissions, $this->current_user)) > 0) ? true : false;
        }
        if($object_class === "Person_model"){
            $permissions = [
                Permissions_model::MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_ASHKHAS,
                Permissions_model::MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_ASHKHAS_VIEW,
                Permissions_model::MODIRIATE_SAZMAN_TARAFHAYE_TEJARI_ASHKHAS_NEW,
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
   
    public function index($object_class, $object_id)
    {
        $data = [
            'page_id' => generateRandomString(6),
            'object_class' => $object_class,
            'object_id' => $object_id,
            'search_url' => site_url('base/note/search'),
            'delete_url' => site_url('base/note/delete'),
            'isPrivate' => 0
        ];
        
        if(!$this->has_permission($object_class)){
            return;
        }
            
        $main_content = $this->load->view('base/note/index', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------

    public function search()
    {
        $object_class = input_post_string("object_class","");
        $object_id = input_post_int("object_id" , -1);


        if(!$this->has_permission($object_class)){
            return;
        }

        $data = [
            'page_index'=>input_post_int("page_index" , 0),
            'page_size'=>input_post_int("pageSize", 10),
            'numRows'=>0,
            'object_class'=>$object_class,
            'object_id'=>$object_id,
            'is_private' => input_post_int('isPrivate'),
        ];

        $data['notes'] = Note_model::FIND($data , $data['numRows']);

        $this->load->model("y/Person_model");

        $users = [];
        $persons = [];

        foreach($data['notes'] as $note){
            if($note->id_user > 0){
                $user_key = "user-".$note->id_user;
                if(!array_key_exists($user_key, $users)){
                    $user = new U_model($note->id_user);
                    $users[$user_key] = $user;
                }
                if($users[$user_key]->idp > 0){
                    $person_key = "person-".$user->idp;
                    if(!array_key_exists($person_key, $persons)){
                        $person = new Person_model($users[$user_key]->idp);
                        $person->full_name = Person_model::GET_FULL_NAME($person);
                        $persons[$person_key] = $person;
                    }
                    $note->user_person_full_name = $persons[$person_key]->full_name;
                }
            }

            $note->tarikh = jdate("Y/m/d H:i" , $note->datetime->getTimestamp());
        }

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    public function save()
    {
        $object_class = input_post_string("object_class","");
        $object_id = input_post_int("object_id" , -1);
        $id = input_post_int("id" , -1);
        $is_private = input_post_int('isPrivate');

        if(!$this->has_permission($object_class)){
            return;
        }

        $note = new Note_model($id);

        if($note->PK() < 1){
            $note->id_user = $this->current_user->PK();
            $note->object_class = $object_class;
            $note->object_id = $object_id;
        } else {
            if( ($note->id_user !== $this->current_user->PK()) || 
                ($note->object_class !== $object_class) || 
                ($note->object_id !== $object_id) ){
                throw new Exception("Error Processing Request #1928", 1);
            }
        }
        $note->body = input_post_string("body", "");
        $note->is_private = (int)$is_private;

        $v = $note->validate();
        if($v["code"] < 1){
            echo json_encode($v);
            return;
        }

        $note->save();

        echo json_encode([
            "code"=>1 , "message"=>"یادداشت با موفقیت ذخیره شد.",
            "note" => $note
        ]);
    }

    // ------------------------------------------------------------------------
    public function delete()
    {
        $id = input_post_int("id" , -1);

        $note = new Note_model($id);

        $note->delete();

        echo json_encode([
            "code"=>1 ,
            "message"=>"یادداشت با موفقیت حذف شد.",
        ]);
    }

    // ------------------------------------------------------------------------

    public function modal()
    {
        $_data = $this->input->post();
        $data = [
            'page_id' => generateRandomString(6),
            'page_title' => 'یادداشت ها',
            'object_class' => $_data['object_class'],
            'object_id' => $_data['object_id'],
            'search_url' => site_url('base/note/search'),
            'save_url' => site_url('base/note/save'),
            'current_user_id' => $this->current_user->PK(),
            'delete_url' => site_url('base/note/delete'),
        ];

        if(!$this->has_permission($_data['object_class'])){
            return;
        }

        $main_content = $this->twig('base/note/modal', $data, true);
        $main_content .= $this->twig('base/note/modal.js', $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }
}
