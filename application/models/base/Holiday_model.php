<?php

class Holiday_model extends X_Model
{

    const DB_TABLE = 'holiday';
    const DB_TABLE_PK = 'id';


    /**
     * عنوان/علت تعطیلی
     * @var string
     */
    public $title;

    /**
     * تاریخ تعطیلی
     * @var datetime
     */
    public $date;


    // ------------------------------------------------------------------------

    public function __construct($id = -1)
    {
        $this->title = "";
        $this->date = new DateTime("1800-01-01 00:00:00");

        parent::__construct($id);
    }

    // -------------------------------------------------------------------------

    public function validate()
    {
        return ['code' => 1, 'message' => 'OK'];
    }

    // -------------------------------------------------------------------------

    /**
     * @param [] $params
     * @param int $num_rows
     * @return bool|\Sample_x_model|[\Sample_x_model]
     */
    public static function FIND($params = [], &$num_rows = null)
    {

        $c = &get_instance();

        if (!isset($params["title"])) $params["title"] = null;

        if (!is_null($params["title"])) {
            $c->db->like("title", $params["title"]);
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
        return parent::FIND($params, $num_rows);
    }

    // ------------------------------------------------------------------------
}
