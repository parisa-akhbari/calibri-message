<?php

class Payam_model extends X_Model
{

        const DB_TABLE = 'payam';
        const DB_TABLE_PK = 'id';


        /**
         * عنوان پیام
         * @var string
         */
        public string $title;

        /**
         * متن پیام
         * @var string
         */
        public string $body;

         /**
         * پیام عمومی است؟
         * @var int
         */
        public int $is_public;

        /**
         * ارسال مخفی
         * @var int
         */
        public int $is_anonymous;


        // ------------------------------------------------------------------------

        public function __construct($id = -1)
        {
                $this->title = "";
                $this->body = "";
                $this->is_public = 0;
                $this->is_anonymous = 0;

                parent::__construct($id);
        }

        // -------------------------------------------------------------------------

        public function validate()
        {
               
                if (!$this->title) {
                        return ['code' => -1, 'message' => 'عنوان پیام وارد نشده است'];
                }
                if (!$this->body) {
                        return ['code' => -1, 'message' => 'متن پیام وارد نشده است'];
                }

                return ['code' => 1, 'message' => 'OK'];
        }

        // -------------------------------------------------------------------------

        /**
         * @param [] $params
         * @param int $num_rows
         * @return bool|\Payam_model|[\Payam_model]
         */
        public static function FIND($params = [], &$num_rows = null)
        {

                $c = &get_instance();

                if (!isset($params["title"]))
                        $params["title"] = null;

                if (!is_null($params["title"])) {
                        $c->db->like("title", $params["title"]);
                }
                

                if (!isset($params["is_public"]))
                        $params["is_public"] = null;


                if (isset($params["is_public"])) {
                        $c->db->where('is_public', $params["is_public"] ? 1 : 0);
                }

                $query = $c->db->get_compiled_select();
                $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
                return parent::FIND($params, $num_rows);
        }

        // ------------------------------------------------------------------------


        public function fetch_private_inbox($user_id, $params)
        {
                $page_index = $params['page_index'];
                $page_size = $params['page_size'];
                $order_by = $params['order_by'];
                $order_type = $params['order_type'];
                $search = $params['search'] ?? [];

                $offset = $page_index * $page_size;

                $this->db->from('payam_receiver pr');
                $this->db->join('payam p', 'p.id = pr.payam_id');

                $this->db->where([
                        'pr.receiver_id' => $user_id,
                        'p.is_public' => 0,
                        'pr.is_deleted' => 0,
                        'p.deleted' => 0
                ]);

                if (!empty($search['title'])) {
                        $this->db->like('p.title', trim($search['title']));
                }

                // count
                $count_db = clone $this->db;
                $numRows = $count_db->count_all_results();

                // data
                $this->db->select('
                        pr.id AS receiver_row_id,
                        pr.is_read,
                        pr.read_at,
                        p.id AS payam_id,
                        p.title,
                        p.body,
                        p.datetime,
                        p.id_user AS sender_id,
                        p.is_anonymous
                ');

                $this->db->order_by('p.' . $order_by, $order_type);
                $this->db->limit($page_size, $offset);

                $rows = $this->db->get()->result_array();

                return [
                        'rows' => $rows,
                        'numRows' => $numRows
                ];
        }

        public function insert_reply($current_user_id, $original_message_id, $title, $body)
        {
                // درج پیام جدید
                $new_payam = [
                        'guid' => bin2hex(random_bytes(8)),
                        'datetime' => date('Y-m-d H:i:s'),
                        'id_user' => $current_user_id,
                        'datetime_modify' => date('Y-m-d H:i:s'),
                        'id_user_modify' => $current_user_id,
                        'deleted' => 0,
                        'is_history' => 0,
                        'history_parent_guid' => '',
                        'title' => 'پاسخ: ' . $title,
                        'body' => $body,
                        'is_public' => 0,
                        'is_anonymous' => 0
                ];
                $this->db->insert('payam', $new_payam);
                $new_payam_id = $this->db->insert_id();

                // دریافت‌کننده پیام اصلی
                $original = $this->db->get_where('payam', ['id' => $original_message_id])->row_array();
                if (!$original)
                        return false;

                $receiver_id = $original['id_user'];
                $this->db->insert('payam_receiver', [
                        'guid' => bin2hex(random_bytes(8)),
                        'datetime' => date('Y-m-d H:i:s'),
                        'id_user' => $current_user_id,
                        'datetime_modify' => date('Y-m-d H:i:s'),
                        'id_user_modify' => $current_user_id,
                        'deleted' => 0,
                        'is_history' => 0,
                        'history_parent_guid' => '',
                        'payam_id' => $new_payam_id,
                        'receiver_id' => $receiver_id,
                        'is_read' => 0,
                        'read_at' => null,
                        'is_deleted' => 0
                ]);

                return true;
        }

        public function fetch_outbox($user_id, $params = [])
        {
                $page_index = $params['page_index'] ?? 0;
                $page_size = $params['page_size'] ?? 10;
                $search = $params['search'] ?? '';

                $offset = $page_index * $page_size;

                // count
                $this->db->from('payam');
                $this->db->where('id_user', $user_id);
                $this->db->where('deleted', 0);
                if ($search) {
                        $this->db->like('title', trim($search));
                }
                $numRows = $this->db->count_all_results();

                // data
                $this->db->select('id, title, body, is_public, datetime');
                $this->db->from('payam');
                $this->db->where('id_user', $user_id);
                $this->db->where('deleted', 0);
                if ($search) {
                        $this->db->like('title', trim($search));
                }
                $this->db->order_by('datetime', 'DESC');
                $this->db->limit($page_size, $offset);
                $rows = $this->db->get()->result_array();

                foreach ($rows as &$row) {
                        $row['is_public'] = (int) $row['is_public'];
                        $dt = new DateTime($row['datetime']);
                        $row['date'] = jdate('Y/m/d', $dt->getTimestamp());

                        if ($row['is_public'] === 1) {
                                $row['receiver_name'] = 'همه کاربران';
                                $row['read_status'] = null;
                        } else {
                                $receiver = $this->db
                                        ->select('receiver_id, is_read')
                                        ->from('payam_receiver')
                                        ->where('payam_id', $row['id'])
                                        ->where('is_deleted', 0)
                                        ->get()
                                        ->row_array();

                                if ($receiver) {
                                        $row['receiver_name'] = U_model::GET_FULL_NAME($receiver['receiver_id']);
                                        $row['is_read'] = (int) $receiver['is_read'];
                                        $row['read_status'] = $row['is_read'] === 1 ? 'مشاهده شده' : 'مشاهده نشده';
                                } else {
                                        $row['receiver_name'] = '—';
                                        $row['read_status'] = '—';
                                }
                        }
                }

                return [
                        'rows' => $rows,
                        'numRows' => $numRows
                ];
        }
        
}
