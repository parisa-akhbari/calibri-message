<?php defined('BASEPATH') or exit('No direct script access allowed');

class Phone_book extends Authenticated_Controller
{
        public function __construct()
        {
                parent::__construct();
        }

        // ------------------------------------------------------------------------

        public function index()
        {
                Menu_hit_model::HIT('qiKqJszR');

                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_phone_book')) {
                        $main_content = $this->load->view('no_permission', [], true);
                        $this->template->set_content($main_content);
                        $this->template->render();
                        return;
                }

                $data = [
                        'pageId' => generateRandomString(6),
                        'pageTitle' => '',
                        //'actionUrl' => site_url('annotation/edit/'),
                ];

                $main_content = $this->twig("phone_book/index", $data, true);
                $main_content .= $this->twig("phone_book/index.js", $data, true);
                $this->template->set_content($main_content);
                $this->template->render();
        }

        // ------------------------------------------------------------------------

        public function search()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_phone_book')) {
                        echo json_encode([
                                'code' => -1,
                                'message' => 'دسترسی لازم برای مشاهده این صفحه را ندارید.'
                        ]);
                        return;
                }

                $data = [
                        'page_index' => input_post_int("pageIndex", 0),
                        'page_size' => input_post_int("pageSize", 20),
                        'numRows' => 0,
                        'order_by_term' => input_post_string("orderByField", null),
                        'order_by_type' => input_post_string("orderType", "desc"),
                        'id_user_owner' => $this->current_user->PK(),
                        'data' => [],
                ];

                $search_fields = $this->input->post("searchFields");
                GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $search_fields);

                $data['data'] = Phone_book_model::FIND($data, $data['numRows']);

                foreach ($data['data'] as $record) {
                        $record->date = jdate("Y/m/d", $record->datetime->getTimestamp());
                        $record->is_public_view = ($record->is_public == 1) ? '✔' : '✖';
                }
                

                echo json_encode($data);
        }

        // ------------------------------------------------------------------------

        public function edit($id, $callback)
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_phone_book')) {
                        $main_content = $this->load->view("no_permission", [], true);
                        $this->template->set_content($main_content);
                        $this->template->render();
                        return;
                }

                $data = [
                        'pageId' => generateRandomString(8),
                ];

                $id = intval($id);

                if ($id > 0) {
                        $data['pageTitle'] = "ویرایش";
                } else {
                        $data['pageTitle'] = "جدید";
                }

                $phone_book = new Phone_book_model($id);


                if (!$phone_book || ($phone_book->PK() < 0)) {
                        $phone_book = new Phone_book_model();
                }

                $js_data = [
                        'pageId' => $data['pageId'] ?? null,
                        'saveUrl' => site_url("phone_book/save"),
                        'callback' => $callback,
                        'phone_book' => $phone_book
                ];

                $main_content = $this->twig("phone_book/edit", $data, true);
                $main_content .= $this->twig("phone_book/edit.js", $js_data);
                $this->template->set_content($main_content);
                $this->template->render();
        }

        // ------------------------------------------------------------------------

        public function save()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_phone_book')) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "دسترسی لازم برای انجام این کار را ندارید."
                        ]);
                        return;
                }

                // دریافت داده‌ها از JSON
                $_data = json_decode(file_get_contents('php://input'), true)['phone_book'] ?? null;

                if (!is_array($_data)) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "داده ارسالی نامعتبر است."
                        ]);
                        return;
                }

                // بررسی نام و نام خانوادگی
                if (empty($_data['first_name']) || empty($_data['last_name'])) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "نام و نام خانوادگی نمی‌توانند خالی باشند."
                        ]);
                        return;
                }

                // بررسی شماره موبایل 
                if (!preg_match('/^09\d{9}$/', $_data['mobile'])) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "شماره موبایل نامعتبر است. باید با 09 شروع شود و 11 رقم داشته باشد."
                        ]);
                        return;
                }


                $phone_book = Phone_book_model::FIND_ONE_BY_GUID($_data['guid']);

                if (!$phone_book) {
                        $phone_book = new Phone_book_model();
                }

                $phone_book->first_name = $_data['first_name'] ?? '';
                $phone_book->last_name = $_data['last_name'] ?? '';
                $phone_book->mobile = $_data['mobile'] ?? '';
                $phone_book->is_public = isset($_data['is_public'])? (int) $_data['is_public']: 1;

                // if (Permission_model::USER_HAS_PERMISSION('my_modules.my_phone_book')) {
                //         $phone_book->is_public = isset($_data['is_public']) ? (int) $_data['is_public'] : 1;
                // }

                $phone_book->id_user = $this->current_user->PK();

                $phone_book->save();

                echo json_encode([
                        'code' => 1,
                        'message' => "دفترچه تلفن با موفقیت ذخیره شد.",
                        'phone_book' => $phone_book
                ]);
        }
        // ------------------------------------------------------------------------

        public function delete()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_phone_book')) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "دسترسی لازم برای انجام این کار را ندارید."
                        ]);
                        return;
                }
                $id = input_post_int('id', -1);

                $phone_book = new Phone_book_model($id);

                if (!$phone_book) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "دفترچه تلفن موردنظر یافت نشد",
                        ], JSON_THROW_ON_ERROR);
                        return;
                }

                // Annotation_model::SOFT_DELETE($note);

                $phone_book->delete();

                echo json_encode([
                        'code' => 1,
                        'message' => "عملیات با موفقیت انجام شد",
                ]);
        }

        // ------------------------------------------------------------------------
}