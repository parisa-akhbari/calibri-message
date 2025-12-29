<?php

class Payment_method_model extends X_Model
{
    const DB_TABLE = 'payment_method';
    const DB_TABLE_PK = 'id';

    /**
     * عنوان
     * @var int
     */
    public $name;

    /**
     * درصد تخفیف
     * @var int
     */
    public $discount;

    /**
     * مشخص می کند که آیا این رکورد در پورتال نمایش داده خواهد شد یا خیر.
     * @var int
     */
    public $display_in_portal;

    /**
     * در صورتیکه مقدار این فیلد یک باشد بصورت پیشفرض این روش تسویه برای تمامی خدمات درنظر گرفته خواهد شد.
     * @var int
     */
    public $is_default;

    // ------------------------------------------------------------------------

    public function __construct($id = -1)
    {
        $this->name = "";
        $this->discount = 0;
        $this->display_in_portal = 0;
        $this->is_default = 0;

        parent::__construct($id);
    }

    // -------------------------------------------------------------------------

    public function validate()
    {
        return ['code' => 1, 'message' => 'OK'];
    }

    // -------------------------------------------------------------------------

    /**
     * @param [] $params
     * @param int $num_rows
     * @return bool|\Sample_x_model|[\Sample_x_model]
     */
    public static function FIND($params = [], &$num_rows = null)
    {
        $c = &get_instance();

        if (!isset($params["name"])) $params["name"] = null;
        if (!isset($params["is_default"])) $params["is_default"] = null;

        if (!is_null($params["name"])) {
            $c->db->where("name", $params["name"]);
        }
        if (!is_null($params["is_default"])) {
            $c->db->where("is_default", $params["is_default"]);
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
        return parent::FIND($params, $num_rows);
    }

    // -------------------------------------------------------------------------

    public static function GET_PAYMENT_METHODS_BY_SERVICE_CATEGORY($service_category)
    {
        $c = &get_instance();

        $PAYMENT_METHOD = Payment_method_model::DB_TABLE;
        $SERVICE_CATEGORY_PAYMENT_METHOD = Service_category_payment_method_model::DB_TABLE;

        $payment_methods = [];
        $default_payment_methods = $c->db->select("$PAYMENT_METHOD.id as id_payment_method,$PAYMENT_METHOD.name,$PAYMENT_METHOD.discount")->from("$PAYMENT_METHOD")
            ->where("$PAYMENT_METHOD.is_default",1)
            ->get()->result();
        if($default_payment_methods){
            $payment_methods = $default_payment_methods;
        }

        $order_service_payment_methods = $c->db->select("$PAYMENT_METHOD.id as id_payment_method,$PAYMENT_METHOD.name,$PAYMENT_METHOD.discount")->from($SERVICE_CATEGORY_PAYMENT_METHOD)
            ->join($PAYMENT_METHOD,"$PAYMENT_METHOD.id = $SERVICE_CATEGORY_PAYMENT_METHOD.id_payment_method")
            ->where("$SERVICE_CATEGORY_PAYMENT_METHOD.id_service_category",$service_category->id)
            ->get()->result();
        if($order_service_payment_methods){
            foreach ($order_service_payment_methods as $order_service_payment_method){
                $payment_methods[] = $order_service_payment_method;
            }
        }

//        $p = [];
        if ($payment_methods){
            $PAYMENT_METHOD_ITEM = Payment_method_item_model::DB_TABLE;
            foreach ($payment_methods as $payment_method){
                $id = $payment_method->id_payment_method;
                $query = $c->db->query("SELECT * from $PAYMENT_METHOD_ITEM WHERE `id_payment_method` = '$id' AND `deleted` = 0");
//                $p[] = $query->num_rows();
                $payment_method->items = $query->result();
                if ($payment_method->items){
                    foreach ($payment_method->items as $item){
                        $title = $item->amount_type.' درصد به عنوان '.$item->name;
                        if($item->type == Payment_method_item_model::TYPE_PRE_PAYMENT){
                            $title .= '';
                        }else{
                            $title .= ' بصورت چک تا تاریخ '.$item->payment_time.' روز بعد از';
                            if ($item->installment_start_date == Payment_method_item_model::INSTALLMENT_START_DATE_CREATE){
                                $title .= ' ثبت نام ';
                            }else{
                                $title .= ' شروع دوره';
                            }
                        }
                        $item->title = $title;
                    }
                }
            }

        }
        return $payment_methods;
    }

}
