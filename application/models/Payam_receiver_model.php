<?php

class Payam_receiver_model extends X_Model
{
        const DB_TABLE = 'payam_receiver';
        const DB_TABLE_PK = 'id';

        /**
         * شناسه پیام
         * @var int
         */
        public int $payam_id;

        /**
         * شناسه گیرنده
         * @var int
         */
        public int $receiver_id;

        /**
         * وضعیت خوانده شدن
         * @var int
         */
        public int $is_read;

        /**
         * زمان خوانده شدن
         * @var string|null
         */
        public $read_at;

        /**
         * حذف منطقی
         * @var int
         */
        public int $is_deleted;

        // ------------------------------------------------------------------------

        public function __construct($id = -1)
        {
                $this->payam_id = 0;
                $this->receiver_id = 0;
                $this->is_read = 0;
                $this->read_at = new Datetime();
                $this->is_deleted = 0;

                parent::__construct($id);
        }

        // -------------------------------------------------------------------------

        public function validate()
        {
                if (!$this->payam_id) {
                        return ['code' => -1, 'message' => 'شناسه پیام مشخص نشده است'];
                }

                if (!$this->receiver_id) {
                        return ['code' => -1, 'message' => 'گیرنده مشخص نشده است'];
                }


                return ['code' => 1, 'message' => 'OK'];
        }

        // -------------------------------------------------------------------------

        /**
         * @param array $params
         * @param int $num_rows
         * @return bool|payam_receiver_model|payam_receiver_model[]
         */
        public static function FIND($params = [], &$num_rows = null)
        {
                $c = &get_instance();

                // receiver_id
                if (!isset($params['receiver_id'])) {
                        $params['receiver_id'] = null;
                }
                
                // is_read
                if (!isset($params['is_read'])) {
                        $params['is_read'] = null;
                }

                if (!is_null($params['receiver_id'])) {
                        $c->db->where('receiver_id', $params['receiver_id']);
                }

                if (!is_null($params['is_read'])) {
                        $c->db->where('is_read', $params['is_read']);
                }

                // حذف‌شده‌ها نمایش داده نشوند
                $c->db->where('is_deleted', 0);


                $query = $c->db->get_compiled_select();
                $params['concat_query'] = str_replace(
                        ['WHERE', 'SELECT *'],
                        '',
                        $query
                );

                return parent::FIND($params, $num_rows);
        }

        // ------------------------------------------------------------------------


}
