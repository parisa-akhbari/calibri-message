<?php

class LocalSiteModel extends X_Model
{

    const DB_TABLE = 'localSite';
    const DB_TABLE_PK = 'id';


    /**
     * عنوان اتاق
     * @var string
     */
    public string $title;

    /**
     * نوع اتاق
     * @var string
     */
    public string $type;

    /**
     * ظرفیت
     * @var int
     */
    public string $capacity;

    /**
     * شناسه درخت سازمان
     * @var string
     */
    public string $idChartTree;

    /**
     * مقدار یک یعنی محل موردنطر داخلی است و مقدار صفر یعنی خارجی است
     * @var bool
     */
    public $isInternal;

    // ------------------------------------------------------------------------

    public function __construct($id = -1)
    {
        $this->title = "";
        $this->type = "";
        $this->capacity = 0;
        $this->idChartTree = "";
        $this->isInternal = true;

        parent::__construct($id);
    }

    // -------------------------------------------------------------------------

    public function validate()
    {
        if (!$this->title) {
            return ['code' => -1, 'message' => 'عنوان اتاق وارد نشده است'];
        }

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
        if (!isset($params["idChartTree"])) $params["idChartTree"] = null;

        if (!is_null($params["title"])) {
            $c->db->where("title", $params["title"]);
        }
        if (!is_null($params["idChartTree"])) {
            $c->db->where("idChartTree", $params["idChartTree"]);
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
        return parent::FIND($params, $num_rows);
    }

    // ------------------------------------------------------------------------

}
