<?php defined('BASEPATH') or exit('No direct script access allowed');

class Payam extends Authenticated_Controller
{
        public function __construct()
        {
                parent::__construct();
                $this->load->model('User_model', 'user');
                $this->load->model('Payam_model');
                $this->load->model('Person_model');
                $this->load->model('Payam_receiver_model');
        }

        // =========================
        // صفحه اعلانات
        // =========================
        public function announcements()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        $main_content = $this->load->view('no_permission', [], true);
                        $this->template->set_content($main_content);
                        $this->template->render();
                        return;
                }

                $data = [
                        'pageId' => generateRandomString(6),
                        'pageTitle' => '',
                        'fetchUrl' => site_url('payam/fetch_announcements')
                ];

                $main_content = $this->twig("payam/announcement/index", $data, true);
                $main_content .= $this->twig("payam/announcement/index.js", $data, true);
                $this->template->set_content($main_content);
                $this->template->render();
        }

        // =========================
        // API لیست اعلانات
        // =========================
        public function fetch_announcements()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        echo json_encode([
                                'code' => -1,
                                'message' => 'دسترسی لازم برای مشاهده این صفحه را ندارید.'
                        ]);
                        return;
                }

                $post = json_decode(file_get_contents("php://input"), true);

                $page_index = isset($post['pageIndex']) ? (int) $post['pageIndex'] : 0;
                $page_size = isset($post['pageSize']) ? (int) $post['pageSize'] : 10;

                $search_fields = isset($post['searchFields']) ? $post['searchFields'] : [];

                $data = [
                        'page_index' => $page_index,
                        'page_size' => $page_size,
                        'order_by_term' => isset($post['orderByField']) ? $post['orderByField'] : 'datetime',
                        'order_by_type' => isset($post['orderType']) ? $post['orderType'] : 'desc',
                        'is_public' => 1,
                ];

                if (!empty($search_fields['title'])) {
                        $data['title'] = trim($search_fields['title']);
                }

                $numRows = 0;

                $data['data'] = Payam_model::FIND($data, $numRows);

                foreach ($data['data'] as $row) {

                        if ($row->is_anonymous == 1) {
                                $row->sender_name = '—';
                        } else {
                                $row->sender_name = U_model::GET_FULL_NAME($row->id_user);
                        }

                        $row->date = jdate('Y/m/d', $row->datetime->getTimestamp());
                }

                 echo json_encode([
                        'data'    => $data['data'],
                        'numRows' => $numRows,   // این مقدار توسط مدل پر شده
                ]);

        }

        // =========================
        // صفحه دریافتی ها
        // =========================
        public function received()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        $main_content = $this->load->view('no_permission', [], true);
                        $this->template->set_content($main_content);
                        $this->template->render();
                        return;
                }

                $data = [
                        'pageId' => generateRandomString(6),
                        'pageTitle' => 'صندوق دریافتی',
                        'fetchUrl' => site_url('payam/fetch_inbox'),
                        'replyUrl' => site_url('payam/send_reply'),
                        'markReadUrl' => site_url('payam/mark_as_read'),
                        'sendReplyUrl' => site_url('payam/send_reply'),
                ];

                $main_content = $this->twig("payam/inbox/index", $data, true);
                $main_content .= $this->twig("payam/inbox/index.js", $data, true);
                $this->template->set_content($main_content);
                $this->template->render();
        }

        // =========================
        // لیست دریافتی ها 
        // =========================
        public function fetch_inbox()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        echo json_encode([
                                'code' => -1,
                                'message' => 'دسترسی لازم برای مشاهده این صفحه را ندارید.'
                        ]);
                        return;
                }

                $current_user_id = $this->session->userdata('idu');
                $post = json_decode(file_get_contents("php://input"), true);

                $params = [
                        'page_index' => isset($post['pageIndex']) ? (int) $post['pageIndex'] : 0,
                        'page_size' => isset($post['pageSize']) ? (int) $post['pageSize'] : 10,
                        'order_by' => $post['orderByField'] ?? 'datetime',
                        'order_type' => $post['orderType'] ?? 'desc',
                        'search' => $post['searchFields'] ?? []
                ];

                $result = $this->Payam_model->fetch_private_inbox($current_user_id, $params);

                // اضافه کردن فیلدهای مجازی برای Vue
                foreach ($result['rows'] as &$row) {
                        // نام فرستنده
                        if (!isset($row['is_anonymous']) || $row['is_anonymous']) {
                                $row['sender_name'] = '—';
                        } else {
                                $row['sender_name'] = U_model::GET_FULL_NAME($row['sender_id']);
                        }

                        // تاریخ
                        if (!isset($row['date'])) {
                                $dt = new DateTime($row['datetime']);
                                $row['date'] = jdate('Y/m/d', $dt->getTimestamp());
                        }

                        // اکاردیون باز/بسته
                        $row['isOpen'] = false;

                        // پیام جدید (براساس خوانده شدن)
                        $row['is_new'] = isset($row['is_read']) && $row['is_read'] == 0;
                }

                echo json_encode([
                        'code' => 0,
                        'page_index' => $params['page_index'],
                        'page_size' => $params['page_size'],
                        'numRows' => $result['numRows'],
                        'data' => $result['rows']
                ]);
        }

        // =========================
        //  پاسخ دادن
        // =========================
        public function send_reply()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        echo json_encode([
                                'code' => -1,
                                'message' => 'دسترسی لازم برای ارسال پیام را ندارید.'
                        ]);
                        return;
                }

                $current_user_id = $this->session->userdata('idu');
                $post = json_decode(file_get_contents("php://input"), true);

                $original_message_id = intval($post['payam_id'] ?? 0);
                $reply_body = trim($post['body'] ?? '');

                $title = $post['title'] ?? '';

                if ($original_message_id <= 0 || empty($reply_body)) {
                        echo json_encode(['code' => -1, 'message' => 'اطلاعات ناقص است.']);
                        return;
                }
                $success = $this->Payam_model->insert_reply($current_user_id, $original_message_id, $title, $reply_body);


                if ($success) {
                        echo json_encode(['code' => 1, 'message' => 'پیام با موفقیت ارسال شد.']);
                } else {
                        echo json_encode(['code' => -1, 'message' => 'پیام اصلی یافت نشد.']);
                }
        }

        // =========================
        // علامت‌گذاری پیام به عنوان خوانده شده (وقتی باز میشود)
        // =========================
        public function mark_as_read()
        {
                $receiver_row_id = $this->input->post('receiver_row_id');
                $current_user_id = $this->session->userdata('idu');

                if (!$receiver_row_id) {
                        echo json_encode(['code' => -1, 'message' => 'invalid id']);
                        return;
                }

                $this->db
                        ->where([
                                'id' => $receiver_row_id,
                                'receiver_id' => $current_user_id,
                                'is_deleted' => 0
                        ])
                        ->update('payam_receiver', [
                                'is_read' => 1,
                                'read_at' => date('Y-m-d H:i:s')
                        ]);

                if ($this->db->affected_rows() > 0) {
                        echo json_encode(['code' => 1]);
                } else {
                        echo json_encode(['code' => 0]);
                }
        }

        //--------

        public function fetch_users()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        echo json_encode(['code' => -1, 'message' => 'دسترسی ندارید']);
                        return;
                }

                
                $all_users = U_model::FIND([
                        'page_index' => 0,
                        'page_size' => 10000 // موقتاً برای گرفتن همه
                ]);

                $users = [];
                foreach ($all_users as $user) {
                        if ($user->block == 0) { // فقط کاربران فعال
                                $users[] = [
                                        'id' => $user->idu,                 
                                        'name' => $user->full_name() ?: $user->get_username() // اولویت با نام کامل، اگر نبود یوزرنیم
                                ];
                        }
                }
                //مرتب سازی بر اساس نام  برای جستجوی راحت
                usort($users, function ($a, $b) {
                        return strcasecmp($a['name'], $b['name']);
                });

                echo json_encode(['code' => 1, 'users' => $users]);
        }

        // =========================
        // صفحه ارسال شده ها
        // =========================
        public function sent()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        $main_content = $this->load->view('no_permission', [], true);
                        $this->template->set_content($main_content);
                        $this->template->render();
                        return;
                }

                $data = [
                        'pageId' => generateRandomString(6),
                        'pageTitle' => 'صندوق ارسال شده',
                        'fetchUrl' => site_url('payam/fetch_outbox'),
                        'fetchusersUrl' => site_url('payam/fetch_users'),   
                        'markReadUrl' => site_url('payam/mark_as_read'),
                        
                ];

                $main_content = $this->twig("payam/outbox/index", $data, true);
                $main_content .= $this->twig("payam/outbox/index.js", $data, true);
                $this->template->set_content($main_content);
                $this->template->render();
        }
        // =========================
        // لیست ارسال شده ها
        // =========================

        public function fetch_outbox()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        echo json_encode(['code' => -1, 'message' => 'دسترسی ندارید']);
                        return;
                }

                $current_user_id = $this->session->userdata('idu');
                $post = json_decode(file_get_contents("php://input"), true);

                $params = [
                        'page_index' => $post['pageIndex'] ?? 0,
                        'page_size' => $post['pageSize'] ?? 10,
                        'search' => $post['searchFields']['title'] ?? ''
                ];

                $result = $this->Payam_model->fetch_outbox($current_user_id, $params);

                echo json_encode([
                        'code' => 1,
                        'page_index' => $params['page_index'],
                        'page_size' => $params['page_size'],
                        'totalRows' => $result['numRows'],
                        'data' => $result['rows']
                ]);
        }

        public function sendnewmessage()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        $main_content = $this->load->view("no_permission", [], true);
                        $this->template->set_content($main_content);
                        $this->template->render();
                        return;
                }

                $data = [
                        'pageId' => generateRandomString(8),
                ];

                $payam = new Payam_model();

                $js_data = [
                        'pageId' => $data['pageId'],
                        'saveUrl' => site_url("payam/save"),
                        'fetchusersUrl' => site_url('payam/fetch_users'),
                        'payam' => $payam
                ];

                $main_content = $this->twig("payam/sent/edit", $data, true);
                $main_content .= $this->twig("payam/sent/edit.js", $js_data);
                $this->template->set_content($main_content);
                $this->template->render();
        }


        public function save()
        
               {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_messenger')) {
                        echo json_encode([
                        'code' => -1,
                        'message' => "دسترسی لازم برای انجام این کار را ندارید."
                        ]);
                        return;
                }

                // دریافت داده‌ها از JSON
                $_data = json_decode(file_get_contents('php://input'), true)['payam'] ?? null;

                if (!is_array($_data)) {
                        echo json_encode([
                        'code' => -1,
                        'message' => "داده ارسالی نامعتبر است."
                        ]);
                        return;
                }

                // بررسی عنوان پیام
                $title = trim($_data['title'] ?? '');
                $body = trim($_data['body'] ?? '');
                $is_public = intval($_data['is_public'] ?? 1);
                $receiver_id = $_data['receiver_id'] ?? null;
                $is_anonymous = intval($_data['is_anonymous'] ?? 0);

                if (!$title || !$body) {
                        echo json_encode(['code' => -1, 'message' => 'اطلاعات ناقص است']);
                        return;
                }

                if (!$is_public && !$receiver_id) {
                        echo json_encode(['code' => -1, 'message' => 'گیرنده مشخص نشده']);
                        return;
                }

                $user_id = $this->current_user->PK();

                // ذخیره پیام
                $payam = isset($_data['guid']) ? Payam_model::FIND_ONE_BY_GUID($_data['guid']) : null;
                if (!$payam) {
                        $payam = new Payam_model();
                }

                $payam->title = $title;
                $payam->body = $body;
                $payam->is_public = $is_public;
                $payam->is_anonymous = $is_anonymous;
                $payam->id_user = $user_id;
                $payam->datetime = new datetime();

                $payam->save();

                // اگر خصوصی است، در جدول receiver ذخیره شود
                if (!$is_public) {
                        $receiver = new Payam_receiver_model();
                        $receiver->payam_id = $payam->id;
                        $receiver->receiver_id = $receiver_id;
                        $receiver->is_read = 0;
                        $receiver->save();
                }

                echo json_encode([
                        'code' => 1,
                        'message' => 'پیام با موفقیت ذخیره شد.',
                        'payam' => $payam
                ]);
        }

        

}
