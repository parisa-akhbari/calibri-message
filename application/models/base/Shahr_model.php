<?php

class Shahr_model extends Y_Model {

    const DB_TABLE = 'shahr';
    const DB_TABLE_PK = 'id';

    /**
     * @var int
     */
    public $id;

    /**
     * @var int
     */
    public $id_ostan;
    
    /**
     * @var string
     */
    public $title;

    // -------------------------------------------------------------------------
    
    public function __construct($id = -1)
    {
        $this->id = -1;
        $this->id_ostan = -1;
        $this->title = "";

        if($id > 0){
            parent::__construct($id);
        }
    }

    // -------------------------------------------------------------------------
    /**
    * @return mixed
    *   ```
    *   ["code"=>int, "message"=>""]
    *   ```
    */
    public function validate()
    {
        if(!$this->title){
            return ["code"=> -1 , "message"=>"نام شهر وارد نشده است."];    
        }
        if($this->id_ostan < 1){
            return ["code"=> -2 , "message"=>"استان شهر انتخاب نشده است."];    
        }
        return ["code"=>1 , "message"=>"OK"];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @return \Shahr_model[]|\Shahr_model|false
     */
    public static function FIND($params = [] , &$num_rows = 0)
    {
        if(!isset($params["title"]))                        $params["title"] = null;
        if(!isset($params["id_ostan"]))                     $params["id_ostan"] = null;
        if(!isset($params["page_index"]))                   $params["page_index"] = 0;
        if(!isset($params["page_size"]))                    $params["page_size"] = 20;

        if(!isset($params["order_by_term"]))                $params["order_by_term"] = "id";
        if(!isset($params["order_by_type"]))                $params["order_by_type"] = "desc";


        $c = &get_instance();

        $c->db->start_cache();

        $c->db->select("*")->from(Shahr_model::DB_TABLE);

        if(!is_null($params["title"])){
            $c->db->like("title" , $params["title"]);
        }

        if(!is_null($params["id_ostan"])){
            $c->db->where("id_ostan" , $params["id_ostan"]);
        }

        $c->db->stop_cache();

        $num_rows = $c->db->get()->num_rows();

        $c->db->limit($params["page_size"] , $params["page_index"]*$params["page_size"])
                ->order_by($params["order_by_term"] , $params["order_by_type"]);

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
            $s = new Shahr_model();
            $s->populate($row);
            $s->pk = $s->PK();
            return $s;
        }

        $return = [];
        $radif = $params["page_index"]*$params["page_size"]+1;
        foreach($result as $row){
            $s = new Shahr_model();
            $s->populate($row);
            $s->pk = $s->PK();
            $s->radif = $radif++;
            $return[] = $s;
        }

        return $return;
    }

    // -------------------------------------------------------------------------
}
