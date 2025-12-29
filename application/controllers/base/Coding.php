<?php
defined('BASEPATH') or exit('No direct script access allowed');
ob_start();

class Coding extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("base/Coding_template_model");
        $this->load->model("base/Coding_model");
        $this->load->model("base/Permission_model");
    }

    // ------------------------------------------------------------------------
   
    public function edit_object_coding()
    {
        $data = [];
        $data['page_id'] = generateRandomString(6);
        $data['save_callback'] = input_post_string('save_callback' , '');
        $data['object_class'] = input_post_string("object_class","");
        $data['object_id'] = input_post_int('object_id' , -1);
        $data['save_status'] = input_post_string("save_status", "TEMP_RESERVED");
        $data['save_status'] = strtoupper($data['save_status']);

        $user_has_permission = false;
        $permission_codes = [
            'manabee_ensani.personel.modiriate_personel.add',
            'manabee_ensani.personel.modiriate_personel.edit',
        ];
        foreach($permission_codes as $permission_code){
            if(Permission_model::USER_HAS_PERMISSION($permission_code)){
                $user_has_permission = true;
                break;
            }
        }
        if(!$user_has_permission){
            $main_content = $this->load->view('no_permission', [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }
        

        $new_coding = null;
        $coding_template = null;
        $saved_coding = Coding_model::FIND([
            'page_size'=>1,
            'page_index'=>0,
            'object_class'=>ucfirst($data['object_class']),
            'object_id'=>$data['object_id'],
            'status'=>'SAVED'
        ]);
        if($saved_coding){
            $_coding_template = json_decode($saved_coding->coding_template);
            $coding_template = new Coding_template_model();
            $coding_template->populate($_coding_template);

            if($coding_template->allocation_method === "MANUAL"){
                $new_coding = Coding_model::NEXT(   
                                                    $coding_template, 
                                                    $data['object_class'],
                                                    $data['object_id']
                                                );

            } else if(in_array($coding_template->allocation_method, ['AUTOMATIC','AUTOMATIC_MANUAL'])){
                $new_coding = Coding_model::NEXT(   
                                                    $coding_template, 
                                                    $data['object_class'],
                                                    $data['object_id']
                                                );

            } else {
                throw new Exception("Error Processing Request #1038", 1);
            }
        } else {
            $coding_template = Coding_template_model::FIND([
                'page_size'=>1,
                'model'=>ucfirst($data['object_class'])
            ]);
            if($coding_template){
                $new_coding = Coding_model::NEXT(   
                                                    $coding_template, 
                                                    $data['object_class'],
                                                    $data['object_id']
                                                );
            } else {
                throw new Exception("Error Processing Request #140009291521", 1);
            }
        }

        $new_coding->pk = $new_coding->PK();
        $new_coding->template = $coding_template;
        $data['coding'] = $new_coding;
        // ---------------------------------------------------------------------

        $main_content = $this->load->view('base/coding/edit_object_coding', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }
   
    //--------------------------------------------------------------------------
   
    public function save_edit_object_coding()
    {
        $user_has_permission = false;
        $permission_codes = [
            'manabee_ensani.personel.modiriate_personel.add',
            'manabee_ensani.personel.modiriate_personel.edit',
        ];
        foreach($permission_codes as $permission_code){
            if(Permission_model::USER_HAS_PERMISSION($permission_code)){
                $user_has_permission = true;
                break;
            }
        }
        if(!$user_has_permission){
            echo json_encode([ "code"=>-1 , "message"=>"شما دسترسی لازم برای انجام این عملیات را ندارید."]);
            return;
        }

        $coding = $this->input->post('coding');

        if($coding['status'] === "TEMP_RESERVED"){
            $temp_reserved_coding = new Coding_model($coding['pk']);
        } else if($coding['status'] === "SAVED") {
            $temp_reserved_coding = new Coding_model();
            
        } else {
            throw new Exception("Error Processing Request #140009291844", 1);
        }
        
        $temp_reserved_coding->id_coding_template       = $coding['id_coding_template'];
        $temp_reserved_coding->code                     = $coding['code'];
        $temp_reserved_coding->serial                   = $coding['serial'];
        $temp_reserved_coding->object_class             = $coding['object_class'];
        $temp_reserved_coding->object_id                = $coding['object_id'];
        $temp_reserved_coding_datetime                  = $coding['datetime'];
        $temp_reserved_coding->datetime                 
            = new Datetime($temp_reserved_coding_datetime['date'], 
                new DateTimeZone($temp_reserved_coding_datetime['timezone']));
        $temp_reserved_coding->dynamic_prefix           = $coding['dynamic_prefix'];
        $temp_reserved_coding->static_prefix            = $coding['static_prefix'];
        $temp_reserved_coding->coding_template          = $coding['coding_template'];
        $temp_reserved_coding->status                   = "TEMP_RESERVED";

        $temp_reserved_coding->coding_template = $coding['coding_template'];

        $v = $temp_reserved_coding->validate();
        if($v['code'] < 1){
            echo json_encode($v);
            return;
        }

        $temp_reserved_coding->save();
        $temp_reserved_coding->pk = $temp_reserved_coding->PK();


        echo json_encode(["code"=>1 , "message"=>"OK" , "coding"=>$temp_reserved_coding]);
    }

    //----------------------------------------------------------------------------
}
