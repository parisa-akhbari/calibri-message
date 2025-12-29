<?php

class Coding_model extends Y_Model {

    const DB_TABLE = 'coding';
    const DB_TABLE_PK = 'id';

    public $id;
    public $id_coding_template;
    
    /**
     * @var string
     */
    public $code;

    /**
     * @var int
     */
    public $serial;

    /**
     * @var string
     */
    public $object_class;

    /**
     * @var int
     */
    public $object_id;

    /**
     * تاریخ استفاده شده در تولید کد
     * @var \Datetime
     */
    public $datetime;

    /**
     * @var string
     */
    public $dynamic_prefix;

    /**
     * @var string
     */
    public $static_prefix;

    /**
     * 
     * @var string json encoded \Coding_template object
     */
    public $coding_template; 

    /**
     * @var string enum SAVED|TEMP_RESERVED
     */
    public $status;

    // -------------------------------------------------------------------------
    
    public function __construct($id = -1)
    {
        $this->id = -1;
        $this->id_coding_template = -1;
        $this->code = "";
        $this->serial = 0;
        $this->object_class = "";
        $this->object_id = -1;
        $this->datetime = new Datetime();
        $this->static_prefix = "";
        $this->dynamic_prefix = "";
        $this->coding_template = json_encode([]);
        $this->status = "SAVED";
        $this->temp_reserved_datetime = new Datetime();
        $this->temp_reserved_page_id = "";

        if($id > 0){
            parent::__construct($id);
        }
    }

    // -------------------------------------------------------------------------
    /**
    * @return ["code"=>int, "message"=>""]
    */
    public function validate(){

        if(strlen($this->code) < 1){
            return ["code"=>-2216 , "message"=>"کد نامعتبر است. #2216"];
        }

        if($this->id_coding_template < 1){
            return ["code"=>-2217 , "message"=>"#2217"];
        }

        if(!$this->object_class){
            return ["code"=>-2218 , "message"=>"#2218"];
        }

        if($this->object_id < 1){
            return ["code"=>-2219 , "message"=>"#2219"];
        }

        $used_similar_codes = 0;
        Coding_model::FIND([
            'page_size'=>2,
            'code'=>$this->code,
            'lower_case_code'=>true,
            'id_coding_template'=>$this->id_coding_template,
            'status'=>"SAVED",
            'exclude_ids'=>[$this->PK()]
        ], $used_similar_codes);
        if($used_similar_codes > 0){
            return ["code"=>-2143 , "message"=>"کد انتخاب شده، قبلا استفاده یا رزرو شده است."];
        }
        
        
        return ["code"=>1 , "message"=>"OK"];
    }

    // -------------------------------------------------------------------------
    /**
     * @param array $params
     * @return [\Coding_model]|\Coding_model|false
     */
    public static function FIND($params = [] , &$num_rows = 0)
    {
        if(!isset($params["exclude_ids"]))                  $params["exclude_ids"] = null;
        if(!isset($params["code"]))                         $params["code"] = null;
        if(!isset($params["lower_case_code"]))              $params["lower_case_code"] = null;
        if(!isset($params["serial"]))                       $params["serial"] = null;
        if(!isset($params["id_coding_template"]))           $params["id_coding_template"] = null;
        if(!isset($params["object_class"]))                 $params["object_class"] = null;
        if(!isset($params["object_id"]))                    $params["object_id"] = null;
        if(!isset($params["dynamic_prefix"]))               $params["dynamic_prefix"] = null;
        
        if(!isset($params["status"]))                       $params["status"] = "SAVED";

        if(!isset($params["page_index"]))                   $params["page_index"] = 0;
        if(!isset($params["page_size"]))                    $params["page_size"] = 20;


        $c = &get_instance();

        $c->db->start_cache();

        $c->db->select("*")->from(Coding_model::DB_TABLE);

        if(!is_null($params["exclude_ids"])){
            $c->db->where_not_in("id" , $params["exclude_ids"]);
        }

        if(!is_null($params["code"])){
            if(!is_null($params["lower_case_code"]) && $params["lower_case_code"]){
                $c->db->where("LOWER(code)" , strtolower($params["code"]));
            } else {
                $c->db->where("code" , $params["code"]);
            }
        }

        if(!is_null($params["serial"])){
            $c->db->where("serial" , $params["serial"]);
        }

        if(!is_null($params["id_coding_template"])){
            $c->db->where("id_coding_template" , $params["id_coding_template"]);
        }

        if(!is_null($params["object_class"])){
            $c->db->where("object_class" , $params["object_class"]);
        }

        if(!is_null($params["object_id"])){
            $c->db->where("object_id" , $params["object_id"]);
        }

        if(!is_null($params["dynamic_prefix"])){
            $c->db->where("dynamic_prefix" , $params["dynamic_prefix"]);
        }

        if(!is_null($params["status"])){
            $c->db->where("status" , $params["status"]);
        }

        $c->db->stop_cache();

        $num_rows = $c->db->get()->num_rows();

        $c->db->limit($params["page_size"] , $params["page_index"]*$params["page_size"])
                ->order_by("datetime" , "desc");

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
            $s = new Coding_model();
            $s->populate($row);
            $s->pk = $s->PK();
            return $s;
        }

        $return = [];
        $radif = $params["page_index"]*$params["page_size"]+1;
        foreach($result as $row){
            $s = new Coding_model();
            $s->populate($row);
            $s->pk = $s->PK();
            $s->radif = $radif++;
            $return[] = $s;
        }

        return $return;
    }

    // -------------------------------------------------------------------------
    /**
     * 
     * 
     * @param \Coding_model|int|string @codeing_usage
     * @param \Coding_template_model|int|string $codeing_template
     * @return string
     */
    public static function GENERATE_CODE($codeing, $codeing_template = null)
    {
        $id_coding = -1;
        $id_coding_template = -1;

        switch(gettype($codeing)){
            case "string":
            case "integer":
                $id_coding = intval($codeing);
                $codeing = new Coding_model($id_coding);
                break;

            case "object":
                if(get_class($codeing) === "Coding_model"){
                    $id_coding = $codeing->PK();
                }
                break;

            default:
                throw new Exception("Error Processing Request #1722", 1);
        }

        if($codeing_template){
            if($codeing_template->PK() !== $codeing->id_coding_template){
                throw new Exception("Error Processing Request #1738", 1);
            }
        } else {
            switch(gettype($codeing_template)){
                case "string":
                case "integer":
                    $id_coding_template = intval($codeing_template);
                    $codeing_template = new Coding_model($id_coding_template);
                    break;

                case "object":
                    if(get_class($codeing_template) === "Coding_model"){
                        $id_coding_template = $codeing_template->PK();
                    }
                    break;

                default:
                    throw new Exception("Error Processing Request #1736", 1);
            }
        }

        if(!in_array($codeing->object_class, $codeing_template->get_models())){
            throw new Exception("Error Processing Request #1741", 1);
        }


        $code = "";

        if($codeing_template->allocation_method === "MANUAL"){
            return $codeing->code;
        }
        // --------------------------------------------------------------------
        if(in_array($codeing_template->allocation_method , ["AUTOMATIC","AUTOMATIC_MANUAL"])){
            if($codeing_template->allocation_method === "AUTOMATIC_MANUAL"){   
                if($codeing->code){
                    return $codeing->code;
                }
            }

            // ================================================================
            $code = $code . $codeing_template->static_prefix;
            
            if(in_array($codeing_template->dynamic_prefix_format, ["YYYY","YY","MM","YYYYMM","YYMM","YYYYMMDD","YYMMDD","MMDD"])){
                $_formated_datetime =   jdate(  Coding_model::CONVERT_DATATIME_FORMAT_TO_JDATE_FORMAT($codeing_template->datetime_format), 
                                        $codeing->datetime->getTimestamp(), 
                                        "", 
                                        "Asia/Tehran", "en");
                $codeing->dynamic_prefix = $_formated_datetime;
            } else if(in_array($codeing_template->dynamic_prefix_format, ["EMPTY"])){
                $codeing->dynamic_prefix = "";
            }
            $code = $code . $codeing->dynamic_prefix;

            if($codeing_template->static_serial_length){
                $code = $code . substr("0000000000000000000000000000000000000000000000000".strval($codeing->serial), $codeing_template->serial_length * -1);
            } else {
                $code = $code . $codeing->serial;
            }
            // ================================================================
            return $code;
        }
        // --------------------------------------------------------------------
        throw new Exception("Error Processing Request #1807", 1);
    }

    // ------------------------------------------------------------------------
    /**
     * [NEXT description]
     * @param \Coding_template_model $coding_template 
     * @param string $object_class 
     * @param int $object_id 
     * @param mixed $dynamic_prefix  
     * @return \Coding_model
     */
    public static function NEXT($coding_template, $object_class, $object_id, $dynamic_prefix = null)
    {
        $c = &get_instance();
        $c->load->model("base/Coding_template_model");

        switch(gettype($coding_template)){
            case "string":
            case "integer":
                $coding_template = new Coding_template_model($coding_template);
                break;

            case "object":
                break;

            default:
                throw new Exception("Error Processing Request #1050", 1);
                break;
        }

        $next_coding = new Coding_model();
        $next_coding->id_coding_template = $coding_template->PK();
        $next_coding->datetime = new Datetime();
        $next_coding->object_class = $object_class;
        $next_coding->object_id = $object_id;
        $next_coding->coding_template = json_encode($coding_template);

        if($coding_template->allocation_method === "MANUAL"){
            
        }

        else if(in_array($coding_template->allocation_method, ["AUTOMATIC", "AUTOMATIC_MANUAL"])){
            $next_coding->static_prefix = $coding_template->static_prefix;
            $next_coding->dynamic_prefix = "";

            // generate dynamic prefix
            $datetime_dynamic_prefix_formats = ["YYYY","YY","MM","YYYYMM","YYMM","YYYYMMDD","YYMMDD","MMDD"];

            if(in_array($coding_template->dynamic_prefix_format , $datetime_dynamic_prefix_formats)){
                $x = Coding_template_model::CONVERT_DATATIME_FORMAT_TO_JDATE_FORMAT($coding_template->dynamic_prefix_format);
                $next_coding->dynamic_prefix = jdate($x, $next_coding->datetime->getTimestamp(), "", "Asia/Tehran", "en");
            } 

            else if($coding_template->dynamic_prefix_format === "EMPTY"){
                $next_coding->dynamic_prefix = "";
            } 

            else {
                throw new Exception("Error Processing Request #1117", 1);
            }

            // finding next available serial number
            $used_serials = [];
            $query = $c->db->select("serial")
                    ->from(Coding_model::DB_TABLE)
                    // ->where("dynamic_prefix", $next_coding->dynamic_prefix)
                    // ->where("static_prefix", $next_coding->static_prefix)
                    ->where("id_coding_template", $next_coding->id_coding_template)
                    ->where("status", "SAVED")
                    ->get();
            $result = $query->result();
            if(count($result) > 0){
                foreach($result as $row){
                    $used_serials [] = intval($row->serial);
                }
            }

            $serial = intval($coding_template->serial_start);
            $max = pow(10 , $coding_template->serial_length) - 1;
            while(in_array($serial , $used_serials)){
                $serial++;
                if(($serial > $coding_template->serial_end) or ($serial > $max)){
                    throw new Exception("Error Processing Request #1133", 1);
                }
            }
            $next_coding->serial = $serial;


            // // generating code string
            $next_coding->code = "";
            $next_coding->code .= $next_coding->static_prefix;
            $next_coding->code .= $next_coding->dynamic_prefix;
            if($coding_template->static_serial_length){
                $next_coding->code .= substr("0000000000000000000000000000000000000000000000000".strval($next_coding->serial), $coding_template->serial_length * -1);
            } else {
                $next_coding->code .= $next_coding->serial;
            }
        } 

        else {
            throw new Exception("Error Processing Request #1103", 1);
        }

        return $next_coding;
    }

    // ------------------------------------------------------------------------
    /**
     * @param \Coding_model|int|string $coding
     * @param string $object_class
     * @param int $object_id
     * @return void
     */
    public static function COMMIT_CODING($coding, $object_class, $object_id)
    {
        $c = &get_instance();
        
        $id_coding = -1;

        switch(gettype($coding)){
            case "string":
            case "integer":
                $id_coding = intval($coding);
                $coding = new Coding_model($id_coding);
                break;

            case "object":
                if(get_class($coding) === "Coding_model"){
                    $id_coding = $coding->PK();
                }
                break;

            default:
                throw new Exception("Error Processing Request #2216", 1);
        }

        if($coding->status === "TEMP_RESERVED"){
            $c->db->where('status', "SAVED")
                ->where("object_id", $object_id)
                ->where("object_class" , $object_class)
                ->delete(Coding_model::DB_TABLE);

            $coding->status = "SAVED";
            $coding->save();

            $c->db->where('status', "TEMP_RESERVED")
                ->where("object_id", $object_id)
                ->where("object_class" , $object_class)
                ->delete(Coding_model::DB_TABLE);
        }
    }
        
    // ------------------------------------------------------------------------
}
