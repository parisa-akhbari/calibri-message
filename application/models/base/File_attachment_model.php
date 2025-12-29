<?php

class File_attachment_model extends X_Model {

    const DB_TABLE = 'file_attachment';
    const DB_TABLE_PK = 'id';

    /**
     * @var string
     */
    public $guid_file;

    /**
     * @var string
     */
    public $object_class;

    /**
     * @var string
     */
    public $object_guid;

    // ------------------------------------------------------------------------

    public function __construct($id = -1) 
    {
        $this->guid_file = "";
        $this->object_class = "";
        $this->object_guid = "";

        parent::__construct($id);
    }

    // -------------------------------------------------------------------------

    public function validate()
    {
        return ['code'=>1 , 'message'=>'OK'];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @param int $num_rows
     * @return bool|\File_attachment_model|[\File_attachment_model]
     */
    public static function FIND($params = [] , &$num_rows = null )
    {
        $c = &get_instance();
        
        if(!isset($params["guid_file"]))                        $params["guid_file"] = null;
        if(!isset($params["object_class"]))                     $params["object_class"] = null;
        if(!isset($params["object_guid"]))                      $params["object_guid"] = null;

        if(!is_null($params["guid_file"])){
            $c->db->where("guid_file" , $params["guid_file"]);
        }
        if(!is_null($params["object_class"])){
            $c->db->where("object_class" , $params["object_class"]);
        }
        if(!is_null($params["object_guid"])){
            $c->db->where("object_guid" , $params["object_guid"]);
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
        return parent::FIND($params, $num_rows);
    }

    // ------------------------------------------------------------------------
}