<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Payment_method extends Authenticated_Controller
{
    public function index()
    {
        Menu_hit_model::HIT('m1112');

//        if (!Permission_model::USER_HAS_PERMISSION(Permissions_model::EDUCATION_BASE_SERVICE_ITEM)) {
//            $main_content = $this->load->view('no_permission', [], true);
//            $this->template->set_content($main_content);
//            $this->template->render();
//            return;
//        }

        $data = [
            'pageId' => generateRandomString(6),
            'pageTitle' => 'روش های تسویه',
            'actionUrl' => base_url('base/payment_method'),
        ];

        $main_content = $this->twig("base/payment_method/index", $data, true);
        $main_content .= $this->twig("base/payment_method/index.js", $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function search()
    {
//        if (!Permission_model::USER_HAS_PERMISSION(Permissions_model::EDUCATION_BASE_SERVICE_ITEM_VIEW)) {
//            $main_content = $this->load->view('no_permission', [], true);
//            $this->template->set_content($main_content);
//            $this->template->render();
//            return;
//        }

        $data = [
            'page_index' => input_post_int("pageIndex", 0),
            'page_size' => input_post_int("pageSize", 20),
            'numRows' => 0,
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'data' => [],
        ];

        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $this->input->post("searchFields"));

        $data['data'] = Payment_method_model::FIND($data, $data['numRows']);

        $radif = 1;

        foreach ($data['data'] as $record) {
            $record->radif = $radif++;
        }

        echo json_encode($data);
    }

    // ------------------------------------------------------------------------

    public function edit($id, $callback = '')
    {
//        if (
//            !(
//                Permission_model::USER_HAS_PERMISSION(Permissions_model::EDUCATION_BASE_SERVICE_ITEM_EDIT)
//                ||
//                Permission_model::USER_HAS_PERMISSION(Permissions_model::EDUCATION_BASE_SERVICE_ITEM_NEW)
//            )
//        ) {
//            $main_content = $this->load->view('no_permission', [], true);
//            $this->template->set_content($main_content);
//            $this->template->render();
//            return;
//        }

        $paymentMethodItems = [];
        $id = intval($id);

        if ($id > 0){
            $items = Payment_method_item_model::FIND([
                'id_payment_method' => $id,
                'order_by_type' => 'ASC'
            ]);
            if ($items){
                $paymentMethodItems = $items;
            }
        }

        $payment_method = new Payment_method_model($id);
        $payment_method->display_in_portal = $payment_method->display_in_portal == 1;
        $payment_method->is_default = $payment_method->is_default == 1;
        $data = [
            'pageId' => generateRandomString(8),
            'pageTitle' => 'ایجاد روش تسویه جدید',
            'callback' => $callback,
            'actionUrl' => base_url('base/payment_method'),
            'paymentMethod' => $payment_method,
            'itemPaymentTypes' => Payment_method_item_model::GET_PAYMENT_TYPE(),
            'itemTypes' => Payment_method_item_model::GET_TYPE(),
            'itemObj' => new Payment_method_item_model(),
            'paymentMethodItems' => $paymentMethodItems,
            'installmentStartDateOptions' => Payment_method_item_model::GET_INSTALLMENT_START_DATE()
        ];


        $main_content = $this->twig("base/payment_method/edit", $data, true);
        $main_content .= $this->twig("base/payment_method/edit.js", $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    // ------------------------------------------------------------------------

    public function save()
    {
//        if (
//            !(
//                Permission_model::USER_HAS_PERMISSION(Permissions_model::EDUCATION_BASE_SERVICE_ITEM_EDIT)
//                ||
//                Permission_model::USER_HAS_PERMISSION(Permissions_model::EDUCATION_BASE_SERVICE_ITEM_NEW)
//            )
//        ) {
//            $main_content = $this->load->view('no_permission', [], true);
//            $this->template->set_content($main_content);
//            $this->template->render();
//            return;
//        }

        $_payment_method = $this->input->post("paymentMethod");
        $_paymentMethodItems = $this->input->post("paymentMethodItems");

        $payment_method = Payment_method_model::FIND_ONE_BY_GUID($_payment_method['guid']);
        if (!$payment_method) {
            $payment_method = new Payment_method_model();
            $payment_method->guid = $_payment_method['guid'];
        }

        $payment_method->name = $_payment_method['name'];
        $payment_method->discount = $_payment_method['discount'];
        $payment_method->display_in_portal = $_payment_method['display_in_portal'] == 'true' ? 1 : 0;
        $payment_method->is_default = $_payment_method['is_default'] == 'true' ? 1 : 0;
        $payment_method->save();

        $this->updatePaymentMethodItems($payment_method, $_paymentMethodItems);

        echo json_encode([
            'code' => 1,
            'message' => "روش تسویه با موفقیت ذخیره شد.",
        ]);
    }

    // ------------------------------------------------------------------------

    private function updatePaymentMethodItems($paymentMethod, $paymentMethodItems)
    {
        $currentItems = Payment_method_item_model::FIND([
            'id_payment_method' => $paymentMethod->id
        ]);

        if ($currentItems){
            $paymentMethodItemsArr = [];
            if ($paymentMethodItems){
                foreach ($paymentMethodItems as $paymentMethodItem){
                    if ($paymentMethodItem['id'] > 0){
                        $paymentMethodItemsArr[] = $paymentMethodItem['id'];
                    }
                }
            }
            foreach ($currentItems as $item){
                if (!in_array($item->id,$paymentMethodItemsArr)){
                    Payment_method_item_model::SOFT_DELETE($item);
                }
            }
        }

        if ($paymentMethodItems){
            foreach ($paymentMethodItems as $_paymentMethodItem){
                if ($_paymentMethodItem['id'] > 0){
                    $paymentMethodItem = new Payment_method_item_model($_paymentMethodItem['id']);
                }else{
                    $paymentMethodItem = new Payment_method_item_model();
                }
                $paymentMethodItem->id_payment_method = $paymentMethod->id;
                $paymentMethodItem->name = $_paymentMethodItem['name'];
                $paymentMethodItem->payment_type = $_paymentMethodItem['payment_type'];
                $paymentMethodItem->payment_time = $_paymentMethodItem['payment_time'];
                $paymentMethodItem->amount_type = $_paymentMethodItem['amount_type'];
                $paymentMethodItem->installment_start_date = $_paymentMethodItem['installment_start_date'];
                $paymentMethodItem->type = $_paymentMethodItem['type'];
                $paymentMethodItem->save();
            }
        }
    }

    // ------------------------------------------------------------------------

    public function selectPaymentMethodDialog()
    {
        $data = [];
        $data['pageId'] = $this->page_id;
        $data['searchUrl'] = site_url("base/payment_method/searchSelectPaymentMethodDialog");

        $data['ok_callback'] = input_post_string("okCallback", "");

        $main_content = $this->twig('base/payment_method/selectPaymentMethodDialog', $data, true);
        $main_content .= $this->twig('base/payment_method/selectPaymentMethodDialog.js', $data, true);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------

    public function searchSelectPaymentMethodDialog()
    {
        $title = trim(input_post_string('title', null));

        $data = [
            'page_index' => input_post_int("pageIndex", 0),
            'page_size' => input_post_int("pageSize", 20),
            'numRows' => 0,
            'order_by_term' => input_post_string("orderByField", null),
            'order_by_type' => input_post_string("orderType", "desc"),
            'is_default' => 0,
            'data' => [],
            'title' => $title,
        ];

        $search_fields = $this->input->post("searchFields");
        GET_CAPITAN_TABLE_SEARCH_FILTERS($data, $search_fields);

        $data['data'] = Payment_method_model::FIND($data, $data['numRows']);

        foreach ($data['data'] as $lesson) {

        }

        echo json_encode($data);
    }

    //----------------------------------------------------------------------------

}
