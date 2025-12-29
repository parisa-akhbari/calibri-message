<?php

class Annotation_model extends X_Model
{

        const DB_TABLE = 'annotation';
        const DB_TABLE_PK = 'id';


        /**
         * عنوان یادداشت
         * @var string
         */
        public string $title;

        /**
         * متن یادداشت
         * @var string
         */
        public string $note;

        // ------------------------------------------------------------------------

        public function __construct($id = -1)
        {
                $this->title = "";
                $this->note = "";

                parent::__construct($id);
        }

        // -------------------------------------------------------------------------

        public function validate()
        {
                if (!$this->title) {
                        return ['code' => -1, 'message' => 'عنوان یادداشت وارد نشده است'];
                }
                if (!$this->note) {
                        return ['code' => -1, 'message' => 'متن یادداشت وارد نشده است'];
                }

                return ['code' => 1, 'message' => 'OK'];
        }

        // -------------------------------------------------------------------------

        /**
         * @param [] $params
         * @param int $num_rows
         * @return bool|\Annotation_model|[\Annotation_model]
         */
        public static function FIND($params = [], &$num_rows = null)
        {

                $c = &get_instance();

                if (!isset($params["title"]))
                        $params["title"] = null;

                if (!is_null($params["title"])) {
                        $c->db->like("title", $params["title"]);
                }

                $query = $c->db->get_compiled_select();
                $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
                return parent::FIND($params, $num_rows);
        }

        // ------------------------------------------------------------------------

}
