<?php defined('BASEPATH') or exit('No direct script access allowed');

class Personal_note extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("base/Permission_model");
    }

    // ------------------------------------------------------------------------

    public function index()
    {
        Menu_hit_model::HIT('meahzuBi');

        if (!Permission_model::USER_HAS_PERMISSION(Permissions_model::EVENT_PERSONAL_NOTE)) {
            $main_content = $this->load->view('no_permission', [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $data = [
            'page_id' => generateRandomString(6),
            'page_title'=>'',
            'edit_url' => site_url('base/personal_note/edit/'),
            'delete_url' => site_url('base/personal_note/delete/'),
            'search_url' => site_url('base/personal_note/search'),
            'description_modal_url' => site_url('base/personal_note/show_description/')
        ];

        $main_content = $this->twig("base/personal_note/index", $data, true);
        $main_content .= $this->twig("base/personal_note/index.js", $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function search()
    {
        if(!Permission_model::USER_HAS_PERMISSION(Permissions_model::EVENT_PERSONAL_NOTE)){
            echo json_encode([
                'code'=>-1,
                'message'=>'دسترسی لازم برای مشاهده این صفحه را ندارید.'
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

        $data['data'] = Personal_note_model::FIND($data, $data['numRows']);

        foreach($data['data'] as $record){
            $record->date = jdate("Y/m/d", $record->datetime->getTimestamp());
            $record->description2 = mb_substr($record->description,0,20).' ... ';
//            $record->description2 = iconv_substr($record->description,0,10);

        }

        log_message("debug", print_r($data, true));

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    public function edit($id, $callback)
    {
        if(!Permission_model::USER_HAS_PERMISSION(Permissions_model::EVENT_PERSONAL_NOTE)){
            $main_content = $this->load->view("no_permission", [], true);
            $this->template->set_content($main_content);
            $this->template->render();
            return;
        }

        $data = [
            'page_id' => generateRandomString(8),
        ];

        $id = intval($id);

        if($id > 0){
            $data['page_title'] = "ویرایش";
        } else {
            $data['page_title'] = "جدید";
        }

        $note = new Personal_note_model($id);


        if ( !$note || ($note->PK() < 0 )) {
            $note = new Personal_note_model();
        }

        $js_data = [
            'pageId'=>$data['page_id'],
            'saveUrl' => site_url("base/personal_note/save"),
            'callback'=> $callback,
            'note' => $note
        ];

        $main_content = $this->twig("base/personal_note/edit", $data, true);
        $main_content .= $this->twig("base/personal_note/edit.js", $js_data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------
    public function save()
    {
        if(!Permission_model::USER_HAS_PERMISSION(Permissions_model::EVENT_PERSONAL_NOTE)){
            echo json_encode([
                'code'=> -1,
                'message'=>"دسترسی لازم برای انجام این کار را ندارید."
            ]);
            return;
        }
        $_data = $this->input->post('note');

        $note = Personal_note_model::FIND_ONE_BY_GUID($_data['guid']);

        if (!$note) {
            $note = new Personal_note_model();
        }

        $note->title = $_data['title'];
        $note->description = $_data['description'];
        $note->id_user = $this->current_user->PK();

        $note->save();

        echo json_encode([
            'code'=>1,
            'message'=>"فرم با موفقیت ذخیره شد.",
            'note' => $note
        ]);
    }
    public function delete()
    {
        if(!Permission_model::USER_HAS_PERMISSION(Permissions_model::EVENT_PERSONAL_NOTE) ){
            echo json_encode([
                'code'=> -1,
                'message'=>"دسترسی لازم برای انجام این کار را ندارید."
            ]);
            return;
        }
        $id = input_post_int('id',-1);

        $note = new Personal_note_model($id,$this->current_user->PK());

        if (!$note) {
            echo json_encode([
                'code' => -1,
                'message' => "یادداشت موردنظر یافت نشد",
            ], JSON_THROW_ON_ERROR);
            return;
        }

       Personal_note_model::SOFT_DELETE($note);

        echo json_encode([
            'code'=>1,
            'message'=>"عملیات با موفقیت انجام شد",
        ]);
    }

    public function show_description()
    {

        if(!Permission_model::USER_HAS_PERMISSION(Permissions_model::EVENT_PERSONAL_NOTE)){
            echo json_encode([
                'code'=> -1,
                'message'=>"دسترسی لازم برای انجام این کار را ندارید."
            ]);
            return;
        }

        $id = input_post_int('id');
        $data = new Personal_note_model($id);

        $data = [
            'page_id' => generateRandomString(8),
            'description' => $data->description,
            'last_modify' => jdate("Y/m/d", $data->datetime_modify->getTimestamp()),
        ];

        $main_content = $this->twig("base/personal_note/show_description_modal", $data, true);
//        $main_content .= $this->twig("base/personal_note/edit.js");
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------
}