<?php

class Coding_template_model extends Y_Model {

    const DB_TABLE = 'coding_template';
    const DB_TABLE_PK = 'id';

    public $id;
    public $title;
    
    /**
     * @var enum string MANUAL|AUTOMATIC|AUTOMATIC_MANUAL
     */
    public $allocation_method;

    /**
     * @var bool
     */
    public $check_uniqueness;

    /**
     * @var int
     */
    public $serial_length;

    /**
     * اگر صحیح باشد سریال همیه طول ثابت خواهد داشت در غیر این صورت طول سریال همراه با افزایش سریال، بیشتر خواهد شد
     * در حالت صحیح، برای ثابت شدند طول سریال از صفر در قسمت چپ عدد سریال استفاده خواهد شد
     * @var bool
     */
    public $static_serial_length;

    /**
     * @var int
     */
    public $serial_start;

    /**
     * @var int
     */
    public $serial_end;

    /**
     * @var enum string YYYY|YY|MM|YYYYMM|YYMM|YYYYMMDD|YYMMDD|MMDD|EMPTY
     */
    public $dynamic_prefix_format;

    /**
     * @var string
     */
    public $static_prefix;

    /**
     * نام مدل ها یا فرمهایی که از این روش شماره گذاری به صورت پیش فرض استفاده خواهند کرد.
     * @var string json([string])
     */
    public $models;

    // -------------------------------------------------------------------------
    
    public function __construct($id = -1)
    {
        $this->id = -1;
        $this->title = "";
        $this->allocation_method = "AUTOMATIC";
        $this->check_uniqueness = true;
        $this->serial_length = 4;
        $this->serial_start = 0;
        $this->serial_end = 9999;
        $this->dynamic_prefix_format = "YYYYMMDD";
        $this->static_prefix = "";
        $this->static_serial_length = true;
        $this->set_models();

        if($id > 0)
        {
            parent::__construct($id);
        }
    }

    // -------------------------------------------------------------------------
    /**
    * @return ["code"=>int, "message"=>""]
    */
    public function validate(){

        if(strlen($this->title) < 1){
            return ["code"=>-1 , "message"=>"عنوان روش نامگذاری وارد نشده است."];
        }

        if(!array_key_exists($this->allocation_method, Coding_template_model::GET_ALLOCATION_METHODS())){
            return ["code"=>-1351 , "message"=>"#1351"];
        }

        if(!array_key_exists($this->dynamic_prefix_format, Coding_template_model::GET_DYNAMIC_PREFIX_FORMATS())){
            return ["code"=>-1352 , "message"=>"#1352"];
        }
        
        return ["code"=>1 , "message"=>"OK"];
    }

    // -------------------------------------------------------------------------
    /**
     * @param array $params
     * @return [\Coding_template_model]|\Coding_template_model|false
     */
    public static function FIND($params = [] , &$num_rows = 0)
    {
        if(!isset($params["title"]))            $params["title"] = "";
        if(!isset($params["page_index"]))       $params["page_index"] = 0;
        if(!isset($params["page_size"]))        $params["page_size"] = 20;
        if(!isset($params["model"]))            $params["model"] = null;

        $c = &get_instance();

        $c->db->start_cache();

        $c->db->select("*")->from(Coding_template_model::DB_TABLE);

        if($params["title"]){
            $c->db->like("title" , $params["title"]);
        }

        if($params['model']){
            $c->db->where("JSON_CONTAINS(`models`,'\"".$params['model']."\"','$') = 1");
        }

        $c->db->stop_cache();

        $num_rows = $c->db->get()->num_rows();

        $c->db->limit($params["page_size"] , $params["page_index"]*$params["page_size"]);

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
            $s = new Coding_template_model();
            $s->populate($row);
            $s->pk = $s->PK();
            return $s;
        }

        $return = [];
        $radif = $params["page_index"]*$params["page_size"]+1;
        foreach($result as $row){
            $s = new Coding_template_model();
            $s->populate($row);
            $s->pk = $s->PK();
            $s->radif = $radif++;
            $return[] = $s;
        }

        return $return;
    }

    // -------------------------------------------------------------------------
    
    public static function GET_ALLOCATION_METHODS($key = null, $default_value = false)
    {
        $a = [
            "MANUAL"=>"دستی",
            "AUTOMATIC"=>"خودکار",
            "AUTOMATIC_MANUAL"=>"خودکار/قابل ویرایش",
        ];

        if(!$key){
            return $a;
        }

        if(array_key_exists($key , $a)){
            return $a[$key];
        }

        return $default_value;
    }

    // -------------------------------------------------------------------------
    
    public static function GET_DYNAMIC_PREFIX_FORMATS($key = null, $default_value = false)
    {
        $a = [
            "EMPTY"=>"خالی",
            "YYYY"=>"سال (چهار رقم مانند 1400)",
            "YY"=>"سال (دو رقم مانند 00)",
            "MM"=>"ماه (دو رقم مانند 09)",
            "YYYYMM"=>"سال و ماه (مانند 140009)",
            "YYMM"=>"سال و ماه (مانند 0009)",
            "YYYYMMDD"=>"سال و ماه و روز (مانند 14000909)",
            "YYMMDD"=>"سال و ماه و روز (مانند 000909)",
            "MMDD"=>"ماه و روز (مانند 0909)",
        ];

        if(!$key){
            return $a;
        }

        if(array_key_exists($key , $a)){
            return $a[$key];
        }

        return $default_value;
    }

    // -------------------------------------------------------------------------

    public static function CONVERT_DATATIME_FORMAT_TO_JDATE_FORMAT($format)
    {
        // if($format === "EMPTY")     return "EMPTY";
        if($format === "YYYY")      return "Y";
        if($format === "YY")        return "y";
        if($format === "MM")        return "m";
        if($format === "YYYYMM")    return "Ym";
        if($format === "YYMM")      return "ym";
        if($format === "YYYYMMDD")  return "Ymd";
        if($format === "YYMMDD")    return "ymd";
        if($format === "MMDD")      return "md";
    }

    // -------------------------------------------------------------------------
    /**
     * @return int
     */
    public static function GET_NEXT_SERIAL($coding_template, $datetime = null , $as_string = false)
    {
        $c = &get_instance();
        $c->load->model("base/Coding_model");

        switch(gettype($coding_template)){
            case "string":
            case "integer":
                $coding_template = new Coding_template_model($coding_template);
                break;

            case "object":
                break;

            default:
                throw new Exception("Error Processing Request", 1);
                break;
        }


        if($coding_template->allocation_method === "MANUAL"){
            return 0;
        }

        if(is_null($datetime)){
            $datetime = new Datetime();
        }

        $last_usage = Coding_model::FIND([
            'page_size'=>1,
            'id_coding_template'=>$coding_template->PK()
        ]);

        // print_r($last_usage);

        $serial = null;

        if(!$last_usage){
            $serial = intval($coding_template->serial_start);
            // return $serial;
        } else {
            $serial = intval($last_usage->serial);

            $looped = false;

            while(true){
                $serial++;

                $max = pow(10 , $coding_template->serial_length) - 1;

                if(($serial > $coding_template->serial_end) or ($serial > $max)){
                    if($looped){
                        return null;
                    }
                    $serial = intval($coding_template->serial_start);
                    $looped = true;
                }

                $code = "";
                $code = $code . $coding_template->static_prefix;
                $code = $code . $datetime->format($coding_template->datetime_format);
                $code = $code . $serial;

                $check = Coding_model::FIND([
                    'page_size'=>1,
                    'serial'=>$serial,
                    'id_coding_template'=>$coding_template->PK()
                ]);

                if(!$check){
                    break;
                }
            }
        }

        if($as_string){
            return substr("0000000000000000000000000000000000000000000000000".strval($serial), $coding_template->serial_length * -1);
        }

        return $serial;
    }

    // -------------------------------------------------------------------------
    /**
     * @return \Coding_model
     */
    public static function GET_NEXT($coding_template, $datetime = null)
    {
        $c = &get_instance();
        $c->load->model("base/Coding_model");

        switch(gettype($coding_template)){
            case "string":
            case "integer":
                $coding_template = new Coding_template_model($coding_template);
                break;

            case "object":
                break;

            default:
                throw new Exception("Error Processing Request", 1);
                break;
        }

        if(is_null($datetime)){
            $datetime = new Datetime();
        }

        if($coding_template->allocation_method === "MANUAL"){
            $n = new Coding_model();
            $n->id_coding_template = $coding_template->PK();
            $n->datetime = $datetime;
            $n->coding_template = json_encode($coding_template);
            return $n;
        }

        $last_usage = Coding_model::FIND([
            'page_size'=>1,
            'id_coding_template'=>$coding_template->PK()
        ]);

        $serial = null;

        if(!$last_usage){
            $serial = intval($coding_template->serial_start);
        } else {
            $serial = intval($last_usage->serial);

            $looped = false;

            while(true){
                $serial++;

                $max = pow(10 , $coding_template->serial_length) - 1;

                if(($serial > $coding_template->serial_end) or ($serial > $max)){
                    if($looped){
                        throw new Exception("Error Processing Request", 1);
                    }
                    $serial = intval($coding_template->serial_start);
                    $looped = true;
                }

                $code = "";
                $code = $code . $coding_template->static_prefix;
                $code = $code . jdate(  Coding_template_model::CONVERT_DATATIME_FORMAT_TO_JDATE_FORMAT($coding_template->dynamic_prefix_format), 
                                    $datetime->getTimestamp(), 
                                    "", 
                                    "Asia/Tehran", "en");
                $code = $code . substr("0000000000000000000000000000000000000000000000000".strval($serial), $coding_template->serial_length * -1);
                // $code = $code . $serial;

                $check = Coding_model::FIND([
                    'page_size'=>1,
                    'serial'=>$serial,
                    'id_coding_template'=>$coding_template->PK()
                ]);

                if(!$check){
                    break;
                }
            }
        }

        $n = new Coding_model();
        $n->id_coding_template = $coding_template->PK();

        $code = "";
        $code = $code . $coding_template->static_prefix;
        $code = $code . jdate(  Coding_template_model::CONVERT_DATATIME_FORMAT_TO_JDATE_FORMAT($coding_template->dynamic_prefix_format), 
                                    $datetime->getTimestamp(), 
                                    "", 
                                    "Asia/Tehran", "en"); //$datetime->format($coding_template->datetime_format);
        $code = $code . substr("0000000000000000000000000000000000000000000000000".strval($serial), $coding_template->serial_length * -1);
        $n->code = $code;
        $n->serial = $serial;
        $n->datetime = $datetime;
        $n->coding_template = json_encode($coding_template);

        return $n;
    }

    // -------------------------------------------------------------------------

    /**
     * [NEXT description]
     * @param \Coding_template_model $coding_template 
     * @param Y_Model Object $object
     * @param mixed $params
     * @return \Coding_model|string
     */
    public static function NEXT($coding_template, $object = null, $params = [])
    {
        if(!isset($params['datetime']))         $params['datetime'] = new Datetime();
        if(!isset($params['return_string']))    $params['return_string'] = false;

        $c = &get_instance();
        $c->load->model("base/Coding_model");

        switch(gettype($coding_template)){
            case "string":
            case "integer":
                $coding_template = new Coding_template_model($coding_template);
                break;

            case "object":
                break;

            default:
                throw new Exception("Error Processing Request #0744", 1);
                break;
        }


        $coding = new Coding_model();
        $coding->id_coding_template = $coding_template->PK();
        if($object){
            $coding->object_class = get_class($object);
            $coding->object_id = $object->PK();
            $coding->datetime = $params['datetime'];
        }


        if($coding_template->allocation_method === "MANUAL"){
            if($params['return_string']){
                return $coding->code;
            }
        }

        // --------------------------------------------------------------------

        if(in_array($coding_template->allocation_method , ["AUTOMATIC","AUTOMATIC_MANUAL"])){
            $last_usage = Coding_model::FIND([
                'page_size'=>1,
                'id_coding_template'=>$coding_template->PK()
            ]);

            $serial = null;

            if(!$last_usage){
                $serial = intval($coding_template->serial_start);
            } else {
                $serial = intval($last_usage->serial);

                $looped = false;

                $used_serials = [];
                $query = $c->db->select("serial")->from(Coding_model::DB_TABLE)
                    ->where("id_coding_template",$coding_template->PK())->get();
                $result = $query->result();
                foreach($result as $row){
                    $used_serials[] = intval($row->serial);
                }

                while(true){

                    $serial++;

                    $max = pow(10 , $coding_template->serial_length) - 1;

                    if(($serial > $coding_template->serial_end) or ($serial > $max)){
                        if($looped){
                            throw new Exception("Could not find new serial #0756", 1);
                        }
                        $serial = intval($coding_template->serial_start);
                        $looped = true;
                    }

                    if(!in_array($serial, $used_serials)){
                        break;
                    }
                }
            }

            $coding->serial = $serial;
            $coding->code = Coding_model::GENERATE_CODE($coding, $coding_template);

            if($params['return_string']){
                return $coding->code;
            } else {
                return $coding;
            }
        }

        throw new Exception("Error Processing Request #0816", 1);
    }

    // -------------------------------------------------------------------------

    public function get_models()
    {
        $models = json_decode($this->models , true);
        return $models;
    }

    // ------------------------------------------------------------------------

    public function set_models($models = [])
    {
        $this->models = json_encode($models);
    }

    // ------------------------------------------------------------------------

    public function add_model($model)
    {
        $models = json_decode($this->models , true);
        if(!in_array($model, $models)){
            $models[] = $model;
        }
        return $models;
    }

    // -------------------------------------------------------------------------

    public static function GET_ALL_MODELS($key = null, $default_value = false)
    {
        $a = [
            "Personel_model"=>"پرسنل",
            "Student_model"=>"دانش آموزان",
            "Employ_model"=>"احکام کارگزینی",
            "Letter_model" => "نامه ها"
        ];

        if(!$key){
            return $a;
        }

        if(array_key_exists($key , $a)){
            return $a[$key];
        }

        return $default_value;
    }

    // -------------------------------------------------------------------------
}
