<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Holiday extends Authenticated_Controller
{
    public function index()
    {
        $data = [
            'pageId' => generateRandomString(6),
            'pageTitle' => 'تعطیلات تقویم',
            'actionUrl' => site_url('base/holiday'),
        ];

        $main_content = $this->twig('base/holiday/index', $data, true);
        $main_content .= $this->twig('base/holiday/index.js', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------

    public function search()
    {
        $data = [
            'page_index' => input_post_int("pageIndex", 0),
            'page_size' => input_post_int("pageSize", 20),
            'numRows' => 0,
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'data' => [],
        ];

        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $this->input->post("searchFields"));

        $data['data'] = Holiday_model::FIND($data, $data['numRows']);

        $radif = 1;
        foreach($data['data'] as $record){
            $record->radif = $radif;
            $radif++;
            $record->date = jdate('Y-m-d',$record->date->getTimestamp());
        }

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    public function edit($id, $callback = '')
    {
        $id = intval($id);
        $holiday = new Holiday_model($id);

        $date = new DateTime("1800-01-01 00:00:00");
        if ($holiday->date > $date){
            $holiday->date = $holiday->date->format('Y/m/d');
        }else{
            $datetime = new DateTime();
            $holiday->date = $datetime->format('Y/m/d');
        }

        $data = [
            'pageId' => generateRandomString(8),
            'pageTitle' => 'ایجاد آیتم تعطیل',
            'callback' => $callback,
            'actionUrl' => base_url('base/holiday'),
            'holiday' => $holiday,
        ];

        $main_content = $this->twig("base/holiday/edit", $data, true);
        $main_content .= $this->twig("base/holiday/edit.js", $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function save()
    {
        $_holiday = $this->input->post('holiday');

        if ($_holiday['id'] > 0){
            $holiday = new Holiday_model($_holiday['id']);
        }else{
            $holiday = new Holiday_model();
        }

        $holiday->title = $_holiday['title'];
        $holiday->date = new DateTime($_holiday['date']);

        $v = $holiday->validate();
        if($v["code"] < 1){
            echo json_encode($v);
            return;
        }

        $holiday->save();

        echo json_encode([
            "code"=>1 , "message"=>"آیتم تعطیلی با موفقیت ذخیره شد.",
            "holiday" => $holiday
        ]);
    }

    // ------------------------------------------------------------------------

    public function delete()
    {
        $id = input_post_int("id" , -1);
        $holiday = new Holiday_model($id);
        $holiday->delete();
        echo json_encode([
            "code"=>1 ,
            "message"=>"آیتم تعطیلی با موفقیت حذف شد.",
        ]);
    }

    // ------------------------------------------------------------------------
}
