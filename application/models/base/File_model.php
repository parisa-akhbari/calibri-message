<?php

class File_model extends X_Model {

    const DB_TABLE = 'file';
    const DB_TABLE_PK = 'id';

    /**
     * نام یا عنوان وارد شده توسط کاربر. به صورت پیش فرض همان نام فایل انتخاب شده است
     * @var string
     */
    public $name;

    /**
     * یک متن توضیحی و اختیاری در رابطه با فایل که قابل ویرایش توسط کاربر است
     * @var string
     */
    public $desc;

    /**
     * نام فایل پس از اپلود و اینکریپت شدن روی سرور بدون پسوند
     * @var string
     */
    public $raw_name;

    /**
     * پسوند فایل به همراه نقطه با حروف کوچک
     * @var string
     */
    public $type;

    /**
     * مسیر فایل داخل پوشه uploads
     * @var string
     */
    public $path;

    // ------------------------------------------------------------------------

    public function __construct($id = -1) 
    {
        $this->name = "";
        $this->desc = "";
        $this->raw_name = "";
        $this->type = "";
        $this->path = "";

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
     * @return bool|\File_model|[\File_model]
     */
    public static function FIND($params = [] , &$num_rows = null )
    {
        $c = &get_instance();
        
        if(!isset($params["raw_name"]))                     $params["raw_name"] = null;
        if(!isset($params["type"]))                         $params["type"] = null;

        if(!is_null($params["raw_name"])){
            $c->db->where("raw_name" , $params["raw_name"]);
        }
        if(!is_null($params["type"])){
            if(is_array($params["type"])){
                $c->db->where_in("type" , $params["type"]);
            } else {
                $c->db->where("type" , $params["type"]);
            }
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
        return parent::FIND($params, $num_rows);
    }

    // ------------------------------------------------------------------------

    public function is_image()
    {
        $image_extentions = ['.png','.gif','.jpg'];
        return in_array(strtolower($this->type), $image_extentions);
    }

    // ------------------------------------------------------------------------

    public function get_url()
    {
        return site_url("/uploads/attachments/" . $this->path . $this->raw_name . $this->type);
    }

    // ------------------------------------------------------------------------
}