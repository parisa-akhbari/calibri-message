<?php defined('BASEPATH') or exit('No direct script access allowed');

class Annotation extends Authenticated_Controller
{
        public function __construct()
        {
                parent::__construct();
        }

        // ------------------------------------------------------------------------

        public function index()
        {
                Menu_hit_model::HIT('ofEiYXQ5');

                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_notes')) {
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

                $main_content = $this->twig("annotation/index", $data, true);
                $main_content .= $this->twig("annotation/index.js", $data, true);
                $this->template->set_content($main_content);
                $this->template->render();
        }

        // ------------------------------------------------------------------------

        public function search()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_notes')) {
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
                        'id_user' => $this->current_user->PK(),
                        'data' => [],
                ];

                $search_fields = $this->input->post("searchFields");
                GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $search_fields);

                $data['data'] = Annotation_model::FIND($data, $data['numRows']);

                foreach ($data['data'] as $record) {
                        $record->date = jdate("Y/m/d", $record->datetime->getTimestamp());
                }

                echo json_encode($data);
        }

        // ------------------------------------------------------------------------

        public function edit($id, $callback)
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_notes')) {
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

                $note = new Annotation_model($id);


                if (!$note || ($note->PK() < 0)) {
                        $note = new Annotation_model();
                }

                $js_data = [
                        'pageId' => $data['pageId'] ?? null,
                        'saveUrl' => site_url("annotation/save"),
                        'callback' => $callback,
                        'note' => $note
                ];

                $main_content = $this->twig("annotation/edit", $data, true);
                $main_content .= $this->twig("annotation/edit.js", $js_data);
                $this->template->set_content($main_content);
                $this->template->render();
        }

        // ------------------------------------------------------------------------

        public function save()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_notes')) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "دسترسی لازم برای انجام این کار را ندارید."
                        ]);
                        return;
                }

                // دریافت داده‌ها از JSON
                $_data = json_decode(file_get_contents('php://input'), true)['annotation'] ?? null;

                if (!is_array($_data)) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "داده ارسالی نامعتبر است."
                        ]);
                        return;
                }

                $annotation = Annotation_model::FIND_ONE_BY_GUID($_data['guid']);

                if (!$annotation) {
                        $annotation = new Annotation_model();
                }

                $annotation->title = $_data['title'] ?? '';
                $annotation->note = $_data['note'] ?? '';
                $annotation->id_user = $this->current_user->PK();

                $annotation->save();

                echo json_encode([
                        'code' => 1,
                        'message' => "یادداشت با موفقیت ذخیره شد.",
                        'annotation' => $annotation
                ]);
        }

        // ------------------------------------------------------------------------

        public function delete()
        {
                if (!Permission_model::USER_HAS_PERMISSION('my_modules.my_notes')) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "دسترسی لازم برای انجام این کار را ندارید."
                        ]);
                        return;
                }
                $id = input_post_int('id', -1);

                $note = new Annotation_model($id);

                if (!$note) {
                        echo json_encode([
                                'code' => -1,
                                'message' => "یادداشت موردنظر یافت نشد",
                        ], JSON_THROW_ON_ERROR);
                        return;
                }

                // Annotation_model::SOFT_DELETE($note);

                $note->delete();

                echo json_encode([
                        'code' => 1,
                        'message' => "عملیات با موفقیت انجام شد",
                ]);
        }

        // ------------------------------------------------------------------------
}