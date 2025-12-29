<?php

class Personal_note_model extends X_Model {

    const DB_TABLE = 'personal_note';
    const DB_TABLE_PK = 'id';

    /**
     * @var string
     */
    public string $title;

    /**
     * @var string
     */
    public string $description;

    public $datetime;

    public $id_user;

    // ------------------------------------------------------------------------

    public function __construct($id = -1, $id_user = -1)
    {
        $this->title = "";
        $this->description = "";
        $this->datetime = "";
        $this->id_user = $id_user;

        parent::__construct($id);
    }

    // -------------------------------------------------------------------------

    public function validate()
    {
        if (!$this->title){
            return ['code'=>-1, 'message'=>'عنوان ضروری است'];
        }
        return ['code'=>1 , 'message'=>'OK'];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @param int $num_rows
     * @return bool|\Personal_note_model|[\Personal_note_model]
     */
    public static function FIND($params = [] , &$num_rows = null )
    {
        $c = &get_instance();


        if(!isset($params["title"]))                     $params["title"] = null;
        if(!isset($params["description"]))                     $params["description"] = null;
        if(!isset($params["id_user"]))                      $params["id_user"] = null;

        if(!is_null($params["title"])){
            $c->db->like("title" , $params["title"]);
            $c->db->or_like("description", $params["title"]);
        }

        if(!is_null($params["id_user"])){
            $c->db->where("id_user" , $params["id_user"]);
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
        return parent::FIND($params, $num_rows);
    }

    public static function SOFT_DELETE($obj,$restore = false)
    {
        if ($obj->id_user != U_model::GET_CURRENT_USER()->PK()) {
            return false;
        }
        return parent::SOFT_DELETE($obj,$restore = false);
    }

    // ------------------------------------------------------------------------
}