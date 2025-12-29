<?php
class Cron extends CI_Controller {

    public function run()
    {
        $this->load->model("base/Cron_model");

        date_default_timezone_set('Asia/Tehran');

        $now = new Datetime();

        $next_cron = Cron_model::FIND([
        	'page_size'=>1,
        	'datetime_schedule_ta'=>$now
        ]);

        if($next_cron){
        	echo "Getting content of ".$next_cron->command.'/'.$next_cron->guid."\n\n";
        	// echo file_get_contents(site_url($next_cron->command.'/'.$next_cron->guid));
        	echo curl_get_file_contents(site_url($next_cron->command.'/'.$next_cron->guid));
        	echo "\n\n";
			$next_cron->set_next_datetime_schedule();
			$next_cron->save();
        } else {
        	echo "There is not any cron. returning.\n";
        }
    }
}