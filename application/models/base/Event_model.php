<?php

class Event_model extends X_Model {

    const DB_TABLE = 'event';
    const DB_TABLE_PK = 'id';

    const TYPE_DEFAULT = "DEFAULT";
    /**
     * مشاوره اولیه که در ثبت نام دانش آموزان روی درخواست های ثبت نام انجام می شود
     */
    const TYPE_MOSAHEBEYE_AVALIYE_SABTE_NAME = "MOSAHEBEYE_AVALIYE_SABTE_NAME";

    /**
     * مشاوره تکمیلی که در ثبت نام دانش آموزان روی درخواست های ثبت نام انجام می شود
     */
    const TYPE_MOSHAVERE_TAKMILI_SABTE_NAME = "MOSHAVERE_TAKMILI_SABTE_NAME";

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $desc;

    /**
     * @var \Datetime
     */
    public $datetime_start;

    /**
     * @var \Datetime
     */
    public $datetime_end;

    /**
     * @var string enum
     */
    public $type;

    /**
     * شناسه محل برگزاری
     * @var int
     */
    public $idt_chart_tree;

    /**
     * تعداد بخش ها یا قسمت های زمانی رخداد
     * ۱ به معنی رخداد یکپارجه
     * بیش تز از یک برای مثال ۴ به معنی ۴ بازه زمانی که طول هر بخش برابر با طول کل رخداد تقسیم برچهار خواهد بود
     * @var int 
     */
    public $parts;

    // ------------------------------------------------------------------------

    public function __construct($id = -1) 
    {
        $this->title = "";
        $this->desc = "";
        $this->datetime_start = new Datetime();
        $end = new Datetime();
        $end->add(new DateInterval('PT2H'));
        $this->datetime_end = $end;
        $this->type = Event_model::TYPE_DEFAULT;
        $this->idt_chart_tree = -1;
        $this->parts = 1;

        parent::__construct($id);
    }

    // -------------------------------------------------------------------------

    public function validate()
    {
        if(!$this->title){
            return ['code'=>-959 , 'message'=>'عنوان رخداد وارد نشده است.'];    
        }
        if($this->datetime_start >= $this->datetime_end){
            return ['code'=>-1000 , 'message'=>'تاریخ پایان رخداد، باید بعد از تاریخ شروع آن باشد.'];    
        }
        if($this->idt_chart_tree < 0){
            return ['code'=>-1043 , 'message'=>'محل برگزاری رخداد تعیین نشده است.'];  
        }
        if($this->parts < 1){
            return ['code'=>-1001 , 'message'=>'تعداد بخش های رخداد باید یک صحیح بزرگتر یا مساوی ۱ باشد.'];  
        }
        return ['code'=>1 , 'message'=>'OK'];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @param int $num_rows
     * @return bool|\Event_model|[\Event_model]
     */
    public static function FIND($params = [] , &$num_rows = null )
    {
        $c = &get_instance();
        
        if(!isset($params["title"]))                        $params["title"] = null;
        if(!isset($params["idt_chart_tree"]))               $params["idt_chart_tree"] = null;
        if(!isset($params["type"]))                         $params["type"] = null;
        if(!isset($params["guid_participant"]))             $params["guid_participant"] = null;
        if(!isset($params["participant_class"]))            $params["participant_class"] = null;
        if(!isset($params["log"]))                          $params["log"] = null;

        if(!is_null($params["title"])){
            $c->db->like("title" , $params["title"]);
        }
        if(!is_null($params["idt_chart_tree"])){
            $c->db->where("idt_chart_tree" , $params["idt_chart_tree"]);
        }
        if(!is_null($params["type"])){
            $c->db->where("type" , $params["type"]);
        }

        if(!is_null($params["guid_participant"]) || !is_null($params["participant_class"])){
            $participant_table = Event_participant_model::DB_TABLE;
            $params['join'] = [$participant_table, "$participant_table.guid_event = " . Event_model::DB_TABLE . ".guid"];
            if(!is_null($params["guid_participant"])){
                $c->db->where("$participant_table.guid_participant", $params["guid_participant"]);
            }
            if(!is_null($params["participant_class"])){
                $c->db->where("$participant_table.participant_class", $params["participant_class"]);
            }
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));

        return parent::FIND($params, $num_rows);
    }

    // ------------------------------------------------------------------------

    public static function GET_TYPE($key = false, $default = '')
    {
        $a = [
            Event_model::TYPE_DEFAULT => "پیشفرض",
            Event_model::TYPE_MOSAHEBEYE_AVALIYE_SABTE_NAME => "مشاوره اولیه ثبت نام دانش آموز",
            Event_model::TYPE_MOSHAVERE_TAKMILI_SABTE_NAME => "مشاوره تکمیلی ثبت نام دانش آموز",
        ];

        if(!$key){
            return $a;
        }

        if(!array_key_exists($key, $a)){
            return $default;
        }

        return $a[$key];
    }

    // ------------------------------------------------------------------------
}