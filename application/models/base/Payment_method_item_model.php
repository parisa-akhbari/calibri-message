<?php

class Payment_method_item_model extends X_Model
{
    const DB_TABLE = 'payment_method_item';
    const DB_TABLE_PK = 'id';

    const TYPE_PRE_PAYMENT = 'PRE_PAYMENT';
    const TYPE_INSTALLMENT = 'INSTALLMENT';

    const PAYMENT_TYPE_CASH = 'CASH';
    const PAYMENT_TYPE_CHECK = 'CHECK';

    const INSTALLMENT_START_DATE_CREATE = 'CREATE';
    const INSTALLMENT_START_DATE_START_COURSE = 'START_COURSE';

    /**
     * شناسه روش پرداخت
     * @var int
     */
    public $id_payment_method;

    /**
     * عنوان
     * @var int
     */
    public $name;

    /**
     * روش پرداخت
     *نقد یا چک
     * @var string
     */
    public $payment_type;

    /**
     * تاریخ سررسید
     * NOW - 1M - 2M - 3M
     * @var string
     */
    public $payment_time;

    /**
     * نوع محاسبه مبلغ
     * 100% - 50% - 25% - 10%
     * @var int
     */
    public $amount_type;

    /**
     * نوع آیتم پرداخت
     *پیش پرداخت − اقساط
     * @var string
     */
    public $type;

    /**
     * تاریخ شروع محاسبه اقساط
     * لحظه ثبت رکورد یا شروع دوره
     * @var string
     */
    public $installment_start_date;

    // ------------------------------------------------------------------------

    public function __construct($id = -1)
    {
        $this->id_payment_method = "";
        $this->name = "";
        $this->payment_type = "";
        $this->payment_time = "";
        $this->amount_type = 0;
        $this->type = self::TYPE_PRE_PAYMENT;
        $this->installment_start_date = self::INSTALLMENT_START_DATE_CREATE;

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
        if (!isset($params["id_payment_method"])) $params["id_payment_method"] = null;

        if (!is_null($params["name"])) {
            $c->db->where("name", $params["name"]);
        }
        if (!is_null($params["id_payment_method"])) {
            $c->db->where("id_payment_method", $params["id_payment_method"]);
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
        return parent::FIND($params, $num_rows);
    }

    // -------------------------------------------------------------------------

    public static function GET_TYPE($key = false, $default = '')
    {
        $a = [
            self::TYPE_PRE_PAYMENT => 'پیش پرداخت',
            self::TYPE_INSTALLMENT => 'اقساط',
        ];

        if (array_key_exists($key, $a)) {
            return $a[$key];
        }

        return $a;
    }

    // -------------------------------------------------------------------------

    public static function GET_PAYMENT_TYPE($key = false, $default = '')
    {
        $a = [
            self::PAYMENT_TYPE_CASH => 'نقد',
            self::PAYMENT_TYPE_CHECK => 'چک',
        ];

        if (array_key_exists($key, $a)) {
            return $a[$key];
        }

        return $a;
    }

    // -------------------------------------------------------------------------


    public static function GET_ITEMS($id_payment_method)
    {
        $c = &get_instance();

        $PAYMENT_METHOD = Payment_method_model::DB_TABLE;
        $PAYMENT_METHOD_ITEM = Payment_method_item_model::DB_TABLE;
        $items = $c->db->select("$PAYMENT_METHOD_ITEM.*")->from($PAYMENT_METHOD)
            ->join($PAYMENT_METHOD_ITEM,"$PAYMENT_METHOD.id = $PAYMENT_METHOD_ITEM.id_payment_method")
            ->where("$PAYMENT_METHOD.id",$id_payment_method)
            ->where("$PAYMENT_METHOD_ITEM.deleted",0)
            ->get()->result();

        return $items;
    }

    // -------------------------------------------------------------------------

    public static function GET_INSTALLMENT_START_DATE($key = false, $default = '')
    {
        $a = [
            self::INSTALLMENT_START_DATE_CREATE => 'لحظه ثبت سفارش',
            self::INSTALLMENT_START_DATE_START_COURSE => 'شروع دوره',
        ];

        if (array_key_exists($key, $a)) {
            return $a[$key];
        }

        return $a;
    }

    // -------------------------------------------------------------------------

}
