<?php

class History_model extends Y_Model {

    const DB_TABLE = 'history';
    const DB_TABLE_PK = 'id';

    const EVENT_ADD             = "ADD";
    const EVENT_EDIT            = "EDIT";
    const EVENT_CHANGE_STATE    = "CHANGE_STATE";
    const EVENT_REMOVE          = "REMOVE";
    const EVENT_VIEW            = "VIEW";
    const EVENT_PRINT           = "PRINT";

    /**
     * رخداد ذخیره یک مصاحبه کمیته جذب برای رکورد های درخواست همکاری
     */
    const EVENT_DARKHASTE_HAMKARI_SAVE_MOSAHEBE_KOMITE_JAZB = "DH_SAVE_MOSAHEBE_KOMITE_JAZB";

    // ------------------------------------------------------------------------

    public $id;
    
    /**
     * شناسه کاربر
     * @var int
     */
    public $id_user;
    
    /**
     * @var \Datetime
     */
    public $datetime;

    /**
     * @var string
     */
    public $object_class;

    /**
     * @var int
     */
    public $object_id;

    
    /**
     * @var string json object|array
     */
    public $before;

    /**
     * @var string json object|array
     */
    public $after;

    /**
     * ADD|EDIT|CHANGE_STATE|REMOVE|VIEW|PRINT
     * @var string enum
     */
    public $event;

    /**
     * @var string json
     */
    public $metadate;

    // -------------------------------------------------------------------------
    
    public function __construct($id = -1)
    {
        $this->id = -1;
        $this->id_user = -1;
        $this->datetime = new Datetime();
        $this->object_class = "";
        $this->object_id = -1;
        $this->before = json_encode([]);
        $this->after = json_encode([]);
        $this->event = "ADD";
        $this->metadate = $this->set_metadata();

        if($id > 0){
            parent::__construct($id);
        }
    }

    // -------------------------------------------------------------------------
    /**
    * @return ["code"=>int, "message"=>""]
    */
    public function validate()
    {
        return ["code"=>1 , "message"=>"OK"];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @return [\History_model]|\History_model|false
     */
    public static function FIND($params = [] , &$num_rows = 0)
    {
        if(!isset($params["exclude_ids"]))                  $params["exclude_ids"] = null;
        if(!isset($params["exclude_events"]))               $params["exclude_events"] = null;
        if(!isset($params["object_class"]))                 $params["object_class"] = null;
        if(!isset($params["object_id"]))                    $params["object_id"] = null;
        if(!isset($params["id_user"]))                      $params["id_user"] = null;
        if(!isset($params["event"]))                        $params["event"] = null;
        
        if(!isset($params["page_index"]))                   $params["page_index"] = 0;
        if(!isset($params["page_size"]))                    $params["page_size"] = 20;


        $c = &get_instance();

        $c->db->start_cache();

        $c->db->select("*")->from(History_model::DB_TABLE);

        if(!is_null($params["exclude_ids"])){
            if(gettype($params["exclude_ids"]) !== "array"){
                $params["exclude_ids"] = [$params["exclude_ids"]];
            }
            $c->db->where_not_in("id" , $params["exclude_ids"]);
        }

        
        if(!is_null($params["exclude_events"])){
            if(gettype($params["exclude_events"]) !== "array"){
                $params["exclude_events"] = [$params["exclude_events"]];
            }
            $c->db->where_not_in("event" , $params["exclude_events"]);
        }

        if(!is_null($params["object_class"])){
            $c->db->where("object_class" , $params["object_class"]);
        }

        if(!is_null($params["object_id"])){
            $c->db->where("object_id" , $params["object_id"]);
        }

        if(!is_null($params["id_user"])){
            $c->db->where("id_user" , $params["id_user"]);
        }

        if(!is_null($params["event"])){
            $c->db->where("event" , $params["event"]);
        }

        $c->db->stop_cache();

        $num_rows = $c->db->get()->num_rows();

        $c->db->limit($params["page_size"] , $params["page_index"]*$params["page_size"])
                ->order_by("datetime" , "asc");

        $query = $c->db->get();
        $result = $query->result();

        $c->db->flush_cache();

        if(count($result) < 1){
            if($params['page_size'] === 1){
                return false;
            } else {
                return [];
            }
        }

        if($params['page_size'] === 1){
            $row = $query->row();
            $s = new History_model();
            $s->populate($row);
            $s->pk = $s->PK();
            return $s;
        }

        $return = [];
        $radif = $params["page_index"]*$params["page_size"]+1;
        foreach($result as $row){
            $s = new History_model();
            $s->populate($row);
            $s->pk = $s->PK();
            $s->radif = $radif++;
            $return[] = $s;
        }

        return $return;
    }

    // -------------------------------------------------------------------------

    public function get_metadata($key = "" , $default = false)
    {
        $metadata = json_decode($this->metadata , true);

        if(!$key){
            return $metadata;
        }

        if(array_key_exists($key, $metadata)){
            return $metadata[$key];
        }

        return $default;
    }

    // -------------------------------------------------------------------------

    public function set_metadata($metadata = [])
    {
        $this->metadata = json_encode($metadata);
    }

    // -------------------------------------------------------------------------
    /**
    * @param string $key
    * @param mixed $value
    * @return void
    */
    public function update_metadata($key , $value)
    {
        $metadata = $this->get_metadata();
        $metadata[$key] = $value;
        $this->set_metadata($metadata);
    }
    // -------------------------------------------------------------------------

    public static function GET_EVENTS($key = null, $default = "")
    {
        $a = [
            History_model::EVENT_ADD => "جدید",
            History_model::EVENT_EDIT => "ویرایش",
            History_model::EVENT_CHANGE_STATE => "تغییر وضعیت",
            History_model::EVENT_REMOVE => "حذف",
            History_model::EVENT_VIEW => "مشاهده",
            History_model::EVENT_PRINT => "چاپ",
            History_model::EVENT_DARKHASTE_HAMKARI_SAVE_MOSAHEBE_KOMITE_JAZB => "ثبت نظر مصاحبه کمیته جذب",
        ];

        if(is_null($key)){
            return $a;
        }

        if(!array_key_exists($key , $a)){
            return $default;
        }

        return $a[$key];
    }

    // -------------------------------------------------------------------------

}
