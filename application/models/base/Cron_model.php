<?php

class Cron_model extends Y_Model {

    const DB_TABLE = 'cron';
    const DB_TABLE_PK = 'id';


    public $id;
    public $guid;

    public $datetime_add;
    public $datetime_schedule;

    /**
     * @var string
     */
    public $command;
    
    /**
     * json encoded data
     * @var string
     */
    public $metadata;

    /**
     * @var string dateInterval, ex. 0 no-repeat , PT2M : every 2 minutes
     */
    public $repeat;

    // ------------------------------------------------------------------------

    public function __construct($id = -1) 
    {
        $this->id = -1;
        $this->guid = generateRandomString(16);
        $this->datetime_add = new Datetime();
        $this->datetime_schedule = DateTime::createFromFormat('Y-m-d H:i:s', '1000-01-01 00:00:00');
        $this->command = "";
        $this->metadata = json_encode([]);
        $this->repeat = "0";

        if($id > 0) {
            parent::__construct($id);
        }
    }

    // -------------------------------------------------------------------------
    /**
    * @return \N2_function_result
    */
    public function validate()
    {
        $errors = [];
        if($this->has_errors($errors)){
            return [
                'code'=>-1,
                'message'=>"object has errors",
                "errors"=>$errors
            ];
        }
        return [
            'code'=>1,
            'message'=>"OK"
        ];
    }

    // ------------------------------------------------------------------------

    public function has_errors(&$errors = [] , $params = [])
    {
        $errors = [];

        if(!$this->guid){
            $errors[] = [
                'code'=>-1,
                'message'=>"GUID of object not set!"
            ];
        }
        
        if(count($errors) > 0){
            return true;
        } else {
            return false;
        }
    }

    // -------------------------------------------------------------------------

    public static function FIND($params = [] , &$num_rows = 0)
    {
        if(!isset($params["guid"]))                         $params["guid"] = "";
        if(!isset($params["datetime_schedule_az"]))         $params["datetime_schedule_az"] = false;
        if(!isset($params["datetime_schedule_ta"]))         $params["datetime_schedule_ta"] = false;
        if(!isset($params["page_index"]))                   $params["page_index"] = 0;
        if(!isset($params["page_size"]))                    $params["page_size"] = 20;

        $c = &get_instance();

        $c->db->start_cache();

        $c->db->select("*")->from(Cron_model::DB_TABLE);

        if($params["guid"]){
            $c->db->where("guid" , $params["guid"]);
        }
        if($params["datetime_schedule_az"]){
            $c->db->where("datetime_schedule >=" , $params["datetime_schedule_az"]->format("Y-m-d H:i:s"));
        }
        if($params["datetime_schedule_ta"]){
            $c->db->where("datetime_schedule <=" , $params["datetime_schedule_ta"]->format("Y-m-d H:i:s"));
        }
        
        $c->db->stop_cache();

        $num_rows = $c->db->get()->num_rows();

        $query = $c->db->order_by("datetime_schedule ASC")
            ->limit($params["page_size"] , $params["page_size"]*$params["page_index"])->get();

        $c->db->flush_cache();

        $result = $query->result();

        if(count($result) < 1){
            if($params["page_size"] === 1){
                return false;
            } else {
                return [];
            }
        }

        if($params["page_size"] === 1){
            $row = $query->row();
            $v = new Cron_model();
            $v->populate($row);
            $v->pk = $v->PK();
            return $v;
        }

        $items = [];
        foreach($result as $row){
            $v = new Cron_model();
            $v->populate($row);
            $v->pk = $v->PK();
            $items[] = $v;
        }
        return $items;
    }

    // -------------------------------------------------------------------------

    public function set_next_datetime_schedule()
    {
        $i = new DateInterval($this->repeat);
        $this->datetime_schedule->add($i);
        $_now = new Datetime();
        if($this->datetime_schedule < $_now){
            $_now->add($i);
            $this->datetime_schedule = $_now;
        }
    }

    // -------------------------------------------------------------------------
}
