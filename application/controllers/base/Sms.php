<?php defined('BASEPATH') or exit('No direct script access allowed');

class Sms extends Authenticated_Controller
{
    public function __construct()
    {

        parent::__construct();
        $this->load->model("base/Permission_model");
    }

    // ------------------------------------------------------------------------

    public function edit()
    {
        if(!Permission_model::USER_HAS_PERMISSION( $this->input->post('permission_code')) ){
            $main_content = $this->load->view("no_permission", [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $receptors = $this->input->post('receptors');

        $result = [];
        foreach ($receptors as $receptor) {
            if($receptor['receptor_class'] == Registration_model::DB_TABLE){
                $registration = Registration_model::FIND_ONE_BY_GUID($receptor['receptor_id']);
                $mobile = null;
                if ($registration->mobile != ""){
                    $mobile = $registration->mobile;
                }elseif ($registration->mobile_zaruri){
                    $mobile = $registration->mobile_zaruri;
                }elseif ($registration->student_mobile){
                    $mobile = $registration->student_mobile;
                }elseif ($registration->pedar_mobile){
                    $mobile = $registration->pedar_mobile;
                }elseif ($registration->madar_mobile){
                    $mobile = $registration->madar_mobile;
                }
                if ($mobile){
                    $result[] = [
                        'class' => $receptor['receptor_class'],
                        'id' => $receptor['receptor_id'],
                        'mobile' => $mobile,
                        'name' => $registration->student_name.' '.$registration->student_lastname,
                    ];
                }
            }
        }

        $data = [
            'page_id' => generateRandomString(6),
            'page_title' => 'ارسال پیامک',
            'save_url' => base_url('base/sms/save'),
            'receptors' => $result,
            'receptor_count' => count($receptors),
        ];

        $main_content = $this->twig("base/sms/send_sms", $data, true);
        $main_content .= $this->twig("base/sms/send_sms.js", $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function save()
    {
        if(!Permission_model::USER_HAS_PERMISSION( $this->input->post('permission_code') )){
            echo json_encode([
                'code'=> -1,
                'message'=>"دسترسی لازم برای انجام این کار را ندارید."
            ]);
            return;
        }

        $receptors = $this->input->post('receptors');
        $message = $this->input->post('message');

        $smss = [];
        foreach ($receptors as $receptor) {
            $smss[] = Sms_model::CREATE(
                $receptor['mobile'],
                $message,
                Sms_model::PRIORITY_LOW,
                $receptor['class'],
                $receptor['id']
            );
        }

        Sms_model::SAVE_MESSAGES($smss);
        Sms_model::SEND_MESSAGES($smss);

        echo json_encode([
            'code'=>1,
            'message'=>"پیامک با موفقیت ارسال شد",
        ]);
    }

    // ------------------------------------------------------------------------

}

