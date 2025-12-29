<?php

class Phone_book_model extends X_Model
{

        const DB_TABLE = 'phone_book';
        const DB_TABLE_PK = 'id';


        /**
         * نام
         * @var string
         */
        public string $first_name;

        /**
         * نام خانوادگی 
         * @var string
         */
        public string $last_name;

        /**
         * موبایل
         * @var string
         */
        public string $mobile;

        /**
         * عمومی بودن
         * @var int (0|1)
         */
        public int $is_public;

        // ------------------------------------------------------------------------

        public function __construct($id = -1)
        {
                $this->first_name = "";
                $this->last_name = "";
                $this->mobile = "";
                $this->is_public = 1;

                parent::__construct($id);
        }

        // -------------------------------------------------------------------------

        public function validate()
        {
                if (!$this->first_name) {
                        return ['code' => -1, 'message' => ' نام وارد نشده است'];
                }
                if (!$this->last_name) {
                        return ['code' => -1, 'message' => ' نام خانوادگی وارد نشده است'];
                }

                if (!$this->mobile) {
                        return ['code' => -1, 'message' => 'شماره موبایل وارد نشده است'];
                }

                return ['code' => 1, 'message' => 'OK'];
        }

        // -------------------------------------------------------------------------

        /**
         * @param [] $params
         * @param int $num_rows
         * @return bool|Phone_book_model|Phone_book_model[]
         */
        public static function FIND($params = [], &$num_rows = null)
        {

                $c = &get_instance();

                if (!isset($params['id_user_owner'])) $params['id_user_owner'] = null;

                // first_name
                if (!isset($params["first_name"]))
                        $params["first_name"] = null;

                if (!is_null($params["first_name"])) {
                        $c->db->like("first_name", $params["first_name"]);
                }

                // last_name
                if (!isset($params["last_name"]))
                        $params["last_name"] = null;

                if (!is_null($params["last_name"])) {
                        $c->db->like("last_name", $params["last_name"]);
                }

                //mobile 
                if (isset($params["mobile"]) && !is_null($params["mobile"])) {
                        $c->db->like("mobile", $params["mobile"]);
                }

                if (!is_null($params['id_user_owner'])) {
                        $c->db->group_start()
                                ->where('id_user', $params['id_user_owner'])
                                ->or_where('is_public', 1)
                        ->group_end();
                }

                // is_public
                // if (isset($params["is_public"]) && $params["is_public"] !== null) {
                //         $c->db->where("is_public", $params["is_public"]);
                // }

                
                $query = $c->db->get_compiled_select();
                $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));

                
                return parent::FIND($params, $num_rows);
        }

        // ------------------------------------------------------------------------

}
