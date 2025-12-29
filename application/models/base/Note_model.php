<?php

class Note_model extends Y_Model {

    const DB_TABLE = 'note';
    const DB_TABLE_PK = 'id';

    /**
     * @var int
     */
    public $id;
    
    /**
     * @var string
     */
    public $guid;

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
     * @var int
     */
    public $id_user;

    /**
     * @var string 
     */
    public $body;

    /**
     * @var integer
     */
    public $is_private;

    // -------------------------------------------------------------------------
    
    public function __construct($id = -1)
    {
        $this->id = -1;
        $this->guid = generateRandomString(16);
        $this->datetime = new Datetime();
        $this->object_class = "";
        $this->object_id = -1;
        $this->id_user = -1;
        $this->body = "";
        $this->is_private = 0;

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
        return ["code"=>1 , "message"=>"OK"];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @return \Note_model[]|\Note_model|false
     */
    public static function FIND($params = [] , &$num_rows = 0)
    {
        if(!isset($params["exclude_ids"]))                  $params["exclude_ids"] = null;
        if(!isset($params["object_class"]))                 $params["object_class"] = null;
        if(!isset($params["object_id"]))                    $params["object_id"] = null;
        if(!isset($params["id_user"]))                      $params["id_user"] = null;
        if(!isset($params["is_private"]))                      $params["is_private"] = null;

        if(!isset($params["page_index"]))                   $params["page_index"] = 0;
        if(!isset($params["page_size"]))                    $params["page_size"] = 20;

        if(!isset($params["order_by_term"]))            $params["order_by_term"] = "id";
        if(!isset($params["order_by_type"]))            $params["order_by_type"] = "desc";


        $c = &get_instance();

        $c->db->start_cache();

        $c->db->select("*")->from(Note_model::DB_TABLE);

        if(!is_null($params["exclude_ids"])){
            $c->db->where_not_in("id" , $params["exclude_ids"]);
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

        if(!is_null($params["is_private"])){
            $c->db->where("is_private" , $params["is_private"]);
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
            $s = new Note_model();
            $s->populate($row);
            $s->pk = $s->PK();
            return $s;
        }

        $return = [];
        $radif = $params["page_index"]*$params["page_size"]+1;
        foreach($result as $row){
            $s = new Note_model();
            $s->populate($row);
            $s->pk = $s->PK();
            $s->radif = $radif++;
            $return[] = $s;
        }

        return $return;
    }

    // -------------------------------------------------------------------------

    public static function CREATE_NOTE($object_class,$object_id,$body)
    {
        $note = new Note_model();
        $note->object_class = $object_class;
        $note->object_id = $object_id;
        $note->body = $body;
        $note->save();

    }
}
