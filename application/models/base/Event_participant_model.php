<?php

class Event_participant_model extends X_Model {

    const DB_TABLE = 'event_participant';
    const DB_TABLE_PK = 'id';

    const ROLE_PARTICIPANT = "PARTICIPANT";
    
    const ROLE_MOSAHEBE_KONANDE_DAR_MOSAHEBEYE_AVALIYE_SABTE_NAM    = "MOSAHEBE_KONANDE_DAR_MOSAHEBEYE_AVALIYE_SABTE_NAM";
    const ROLE_DANESH_AMOUZ_DAR_MOSAHEBE_AVALIYE_SABTE_NAM          = "DANESH_AMOUZ_DAR_MOSAHEBE_AVALIYE_SABTE_NAM";

    const ROLE_MOSHAVERE_KONANDE_DAR_MOSHAVERE_TAKMILI_SABTE_NAM    = "MOSHAVERE_KONANDE_DAR_MOSHAVERE_TAKMILI_SABTE_NAM";
    const ROLE_DANESH_AMOUZ_DAR_MOSHAVERE_TAKMILI_SABTE_NAM         = "DANESH_AMOUZ_DAR_MOSHAVERE_TAKMILI_SABTE_NAM";

    /**
     * رخدادی در زمان حذف شرکت کننده از رخداد فراخوانی می شود
     */
    const EVENT_DELETE_PARTICIPANT = "DELETE_PARTICIPANT";

    /**
     * @var string
     */
    public $guid_event;

    /**
     * @var string
     */
    public $guid_participant;

    /**
     * نام کلاس یا مدلی است که فیلد guid_participant نمایش می دهد
     * @var string
     */
    public $participant_class;

    /**
     * @var string
     */
    public $role;

    /**
     * شماره بخش یا بخش هایی از رخداد که شرکت کننده در آن شرکت می کند
     * اگر این مقدار به صورت یک رشته عددی با مقدار صفر باشه به معنی تمام طول رخداد است
     * اگز این مقدار به ضورت یک رشته عددی با مقدار بزرگتر از صفر باشد به معنی همان بخش از رخداد است
     * @var int
     */
    public $part;

    // ------------------------------------------------------------------------

    public function __construct($id = -1) 
    {
        $this->guid_event = "";
        $this->guid_participant = "";
        $this->participant_class = "";
        $this->role = Event_participant_model::ROLE_PARTICIPANT;
        $this->part = 0;

        parent::__construct($id);
    }

    // -------------------------------------------------------------------------

    public function validate()
    {
        if(!$this->guid_event){
            return ['code'=>-1031 , 'message'=>'رخداد انتخاب نشده است.'];    
        }
        if(!$this->guid_participant){
            return ['code'=>-1032 , 'message'=>'شناسه شرکت کننده در رخداد تعیین نشده است.'];    
        }
        return ['code'=>1 , 'message'=>'OK'];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @param int $num_rows
     * @return bool|\Event_participant_model|[\Event_participant_model]
     */
    public static function FIND($params = [] , &$num_rows = null )
    {
        $c = &get_instance();
        
        if(!isset($params["guid_event"]))                       $params["guid_event"] = null;
        if(!isset($params["guid_participant"]))                 $params["guid_participant"] = null;
        if(!isset($params["participant_class"]))                $params["participant_class"] = null;
        if(!isset($params["role"]))                             $params["role"] = null;
        if(!isset($params["last_record"]))                      $params["last_record"] = false;

        if(!is_null($params["guid_event"])){
            $c->db->where("guid_event" , $params["guid_event"]);
        }
        if(!is_null($params["guid_participant"])){
            $c->db->where("guid_participant" , $params["guid_participant"]);
        }
        if(!is_null($params["participant_class"])){
            $c->db->where("participant_class" , $params["participant_class"]);
        }
        if(!is_null($params["role"])){
            $c->db->where("role" , $params["role"]);
        }

        if($params["last_record"]){
            $_q = "(select max(id) from event_participant e2 where `event_participant`.`guid_participant` = e2.`guid_participant`)";
            $c->db->where("id" , $_q, false);
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));

        return parent::FIND($params, $num_rows);
    }

    // ------------------------------------------------------------------------

    public static function GET_ROLE ($key = false, $default = "")
    {
        $a = [
            Event_participant_model::ROLE_PARTICIPANT => "شرکت کننده",
            Event_participant_model::ROLE_MOSAHEBE_KONANDE_DAR_MOSAHEBEYE_AVALIYE_SABTE_NAM => "مصاحبه کننده کننده در مشاوره اولیه ثبت نام دانش آموز",
            Event_participant_model::ROLE_DANESH_AMOUZ_DAR_MOSAHEBE_AVALIYE_SABTE_NAM => "دانش آموز در مشاوره اولیه ثبت نام دانش آموز",
            Event_participant_model::ROLE_MOSHAVERE_KONANDE_DAR_MOSHAVERE_TAKMILI_SABTE_NAM => "مشاور کننده در مشاوره تکمیلی ثبت نام دانش آموز",
            Event_participant_model::ROLE_DANESH_AMOUZ_DAR_MOSHAVERE_TAKMILI_SABTE_NAM => "دانش آموز در مشاوره تکمیلی ثبت نام دانش آموز",
        ];

        if(!$key){
            return $a;
        }

        if(array_key_exists($key, $a)){
            return $a[$key];
        }

        return $default;
    }

    // ------------------------------------------------------------------------

    public function save() {
        parent::save();
        $this->hooks("event_participant_model_saved");
    }

    // ------------------------------------------------------------------------

    // public static function FIND_PARTICIPANTS()
    // {

    // }

    // ------------------------------------------------------------------------
}