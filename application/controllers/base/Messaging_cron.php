<?php
class Messaging_cron extends CI_Controller {

    public function send_sms_messages($guid_cron)
    {
        $this->load->model("base/Cron_model");
        $this->load->model("y/Sms_model");
        $this->load->model("y/Dictionary_model");

        date_default_timezone_set('Asia/Tehran');

        $current_running_cron = Cron_model::FIND([
            'page_size'=>1,
            'guid'=>$guid_cron
        ]);

        try {
            $now = new Datetime();
            $messages = Sms_model::FIND([
                'page_size'=>100,
                'status'=>8000,
            ]);
            echo "<br/>messages:<br/>";
            print_r($messages);
            echo "<hr/>";
            if(count($messages) > 0){
                Sms_model::SEND_MESSAGES($messages);
            }
        } catch (Exception $e) {
            echo "<br/>Exception:";
            print_r($e);
            echo "<hr/>";
            throw $e;
        } finally {
            echo "<br/>done!<br/>";
        }
    }

    // ------------------------------------------------------------------------
}