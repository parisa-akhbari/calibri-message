<?php

class Relation_model extends X_Model {

    const DB_TABLE = 'relation';
    const DB_TABLE_PK = 'id';

    const RELATION_FATHER = 'FATHER';
    const RELATION_STEP_FATHER = 'STEP_FATHER';
    const RELATION_MOTHER = 'MOTHER';
    const RELATION_STEP_MOTHER = 'STEP_MOTHER';

    const RELATION_BROTHER = 'BROTHER';
    const RELATION_STEP_BROTHER_FATHER = 'STEP_BROTHER_FATHER';
    const RELATION_STEP_BROTHER_MOTHER = 'STEP_BROTHER_MOTHER';

    const RELATION_SISTER = 'SISTER';
    const RELATION_STEP_SISTER_FATHER = 'STEP_SISTER_FATHER';
    const RELATION_STEP_SISTER_MOTHER = 'STEP_SISTER_MOTHER';

    const RELATION_UNCLE_FATHER = 'UNCLE_FATHER';
    const RELATION_AUNT_FATHER = 'AUNT_FATHER';
    const RELATION_UNCLE_MOTHER = 'UNCLE_MOTHER';
    const RELATION_AUNT_MOTHER = 'AUNT_MOTHER';

    const RELATION_GRAND_FATHER_FATHER = 'GRAND_FATHER_FATHER';
    const RELATION_GRAND_FATHER_MOTHER = 'GRAND_FATHER_MOTHER';
    const RELATION_GRAND_MOTHER_FATHER = 'GRAND_MOTHER_FATHER';
    const RELATION_GRAND_MOTHER_MOTHER = 'GRAND_MOTHER_MOTHER';


    const RELATION_SON = "SON";
    const RELATION_STEP_SON = "STEP_SON";
    const RELATION_DAUGHTER = "DAUGHTER";
    const RELATION_STEP_DAUGHTER = "STEP_DAUGHTER";
    const RELATION_NEPHEW_BROTHER = "NEPHEW_BROTHER";
    const RELATION_NEPHEW_SISTER = "NEPHEW_SISTER";

    const RELATION_RECRUITMENT_HISTORY = "RECRUITMENT_HISTORY";


    /**
     * نام مدل نسب داده شده
     * @var string
     */
    public string $sourceType;

    /**
     * شناسه رکورد نسبت داده شده
     * @var string
     */
    public string $sourceGuid;

    /**
     * نوع ارتباط
     * @var string
     */
    public string $relationType;

    /**
     * نام مدل نسبت داده شده به آن
     * @var string
     */
    public string $targetType;

    /**
     * شناسه رکورد نسبت داده شده به آن
     * @var string
     */
    public string $targetGuid;

//    /**
//     *
//     * @var integer
//     */
//    public string $isTemp;

    // ------------------------------------------------------------------------

    public function __construct($id = -1)
    {
        $this->sourceType = "";
        $this->sourceGuid = "";
        $this->relationType = "";
        $this->targetType = "";
        $this->targetGuid = "";
//        $this->isTemp = "";

        parent::__construct($id);
    }

    // -------------------------------------------------------------------------

    public function validate()
    {
        return ['code'=>1 , 'message'=>'OK'];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @param int $num_rows
     * @return bool|\Relation_model|[\Relation_model]
     */
    public static function FIND($params = [] , &$num_rows = null )
    {
        $c = &get_instance();

        if(!isset($params["sourceType"]))           $params["sourceType"] = null;
        if(!isset($params["sourceGuid"]))           $params["sourceGuid"] = null;
        if(!isset($params["relationType"]))         $params["relationType"] = null;
        if(!isset($params["targetType"]))           $params["targetType"] = null;
        if(!isset($params["targetGuid"]))           $params["targetGuid"] = null;
        if(!isset($params["guidPerson"]))           $params["guidPerson"] = null;
        if(!isset($params["excludeSourceGuid"]))    $params["excludeSourceGuid"] = null;
        if(!isset($params["excludeTargetGuid"]))    $params["excludeTargetGuid"] = null;
        if(!isset($params["getTempAndMain"]))    $params["getTempAndMain"] = null;
//        if(!isset($params["isTemp"]))    $params["isTemp"] = 0;

        if(!is_null($params["sourceType"])){
            $c->db->where("sourceType" , $params["sourceType"]);
        }
        if(!is_null($params["sourceGuid"])){
            $c->db->where("sourceGuid" , $params["sourceGuid"]);
        }
        if(!is_null($params["relationType"])){
            if (is_array($params['relationType'])) {
                $c->db->where_in("relationType" , $params["relationType"]);
            }else{
                $c->db->where("relationType" , $params["relationType"]);
            }
        }
        if(!is_null($params["targetType"])){
            $c->db->where("targetType" , $params["targetType"]);
        }
        if(!is_null($params["targetGuid"])){
            $c->db->where("targetGuid" , $params["targetGuid"]);
        }
        if(!is_null($params["excludeSourceGuid"])){
            $c->db->where("sourceGuid <>" , $params["excludeSourceGuid"]);
        }
        if(!is_null($params["excludeTargetGuid"])){
            $c->db->where("targetGuid <>" , $params["excludeTargetGuid"]);
        }
//        if(!is_null($params["isTemp"])){
//            if (is_null($params['getTempAndMain'])){
//                $c->db->where("isTemp" , $params["isTemp"]);
//            }
//        }

        if(!is_null($params["guidPerson"])){
            $c->db
            ->group_start()
                ->where("targetGuid" , $params["guidPerson"])
                ->or_where('sourceGuid',$params["guidPerson"])
            ->group_end();
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
        return parent::FIND($params, $num_rows);
    }

    // -------------------------------------------------------------------------

    public static function SOFT_DELETE($obj, $restore = false)
    {
        if ($obj->id_user != U_model::GET_CURRENT_USER()->PK()) {
            return false;
        }
        return parent::SOFT_DELETE($obj,$restore = false);
    }

    // -------------------------------------------------------------------------

    public static function GET_RELATION_TITLE($key = null, $gender = 1, $alt = false, $default = false)
    {
        $titles = [
            self::RELATION_FATHER => 'پدر',
            self::RELATION_STEP_FATHER => 'ناپدری',
            self::RELATION_MOTHER => 'مادر',
            self::RELATION_STEP_MOTHER => 'نامادری',
            self::RELATION_BROTHER => 'برادر',
            self::RELATION_STEP_BROTHER_FATHER => 'برادر ناتنی (از طرف پدر)',
            self::RELATION_STEP_BROTHER_MOTHER => 'برادر ناتنی (از طرف مادر)',
            self::RELATION_SISTER => 'خواهر',
            self::RELATION_STEP_SISTER_FATHER => 'خواهر نانتی (از طرف پدر)',
            self::RELATION_STEP_SISTER_MOTHER => 'خواهر نانتی (از طرف مادر)',
            self::RELATION_AUNT_FATHER => 'عمه',
            self::RELATION_AUNT_MOTHER => 'خاله',
            self::RELATION_UNCLE_FATHER => 'عمو',
            self::RELATION_UNCLE_MOTHER => 'دایی',
            self::RELATION_GRAND_FATHER_FATHER => 'پدربزرگ پدری',
            self::RELATION_GRAND_FATHER_MOTHER => 'پدربزرگ مادری',
            self::RELATION_GRAND_MOTHER_FATHER => 'مادربزرگ پدری',
            self::RELATION_GRAND_MOTHER_MOTHER => 'مادربزرگ مادری',
        ];

        if ($gender == 1){
            $altTitles = [
                self::RELATION_FATHER => 'پسر',
                self::RELATION_STEP_FATHER => 'پسر خوانده',
                self::RELATION_MOTHER => 'پسر',
                self::RELATION_STEP_MOTHER => 'پسر خوانده',
                self::RELATION_BROTHER => 'برادر',
                self::RELATION_STEP_BROTHER_FATHER => 'برادر ناتنی (از طرف پدر)',
                self::RELATION_STEP_BROTHER_MOTHER => 'برادر ناتنی (از طرف مادر)',
                self::RELATION_SISTER => 'برادر',
                self::RELATION_STEP_SISTER_FATHER => 'برادر نانتی (از طرف پدر)',
                self::RELATION_STEP_SISTER_MOTHER => 'برادر نانتی (از طرف مادر)',
                self::RELATION_AUNT_FATHER => 'برادر زاده',
                self::RELATION_AUNT_MOTHER => 'خواهر زاده',
                self::RELATION_UNCLE_FATHER => 'برادر زاده',
                self::RELATION_UNCLE_MOTHER => 'خواهر زاده',
                self::RELATION_GRAND_FATHER_FATHER => 'نوه پسری',
                self::RELATION_GRAND_FATHER_MOTHER => 'نوه دختری',
                self::RELATION_GRAND_MOTHER_FATHER => 'نوه پسری',
                self::RELATION_GRAND_MOTHER_MOTHER => 'نوه دختری',
            ];
        }elseif ($gender == 2){
            $altTitles = [
                self::RELATION_FATHER => 'دختر',
                self::RELATION_STEP_FATHER => 'دختر خوانده',
                self::RELATION_MOTHER => 'دختر',
                self::RELATION_STEP_MOTHER => 'دختر خوانده',
                self::RELATION_BROTHER => 'خواهر',
                self::RELATION_STEP_BROTHER_FATHER => 'خواهر ناتنی (از طرف پدر)',
                self::RELATION_STEP_BROTHER_MOTHER => 'خواهر ناتنی (از طرف مادر)',
                self::RELATION_SISTER => 'خواهر',
                self::RELATION_STEP_SISTER_FATHER => 'خواهر نانتی (از طرف پدر)',
                self::RELATION_STEP_SISTER_MOTHER => 'خواهر نانتی (از طرف مادر)',
                self::RELATION_AUNT_FATHER => 'برادر زاده',
                self::RELATION_AUNT_MOTHER => 'خواهر زاده',
                self::RELATION_UNCLE_FATHER => 'برادر زاده',
                self::RELATION_UNCLE_MOTHER => 'خواهر زاده',
                self::RELATION_GRAND_FATHER_FATHER => 'نوه پسری',
                self::RELATION_GRAND_FATHER_MOTHER => 'نوه دختری',
                self::RELATION_GRAND_MOTHER_FATHER => 'نوه پسری',
                self::RELATION_GRAND_MOTHER_MOTHER => 'نوه دختری',
            ];
        }

        $inverseRelations = [
            self::RELATION_SON => 'پسر',
            self::RELATION_DAUGHTER => 'دختر',
            self::RELATION_STEP_SON => 'پسر خوانده',
            self::RELATION_STEP_DAUGHTER => 'دختر خوانده',
            self::RELATION_NEPHEW_BROTHER => 'برادر زاده',
            self::RELATION_NEPHEW_SISTER => 'خواهر زاده',
        ];

        if(is_null($key)){
            if ($alt) {
                return $altTitles;
            }
            return array_merge($titles,$inverseRelations);
        }

        if(array_key_exists($key , $titles)){
            if ($alt) {
                return $altTitles[$key];
            }
            return $titles[$key];
        }

        return $default;
    }

    // -------------------------------------------------------------------------

    public static function GET_INVERSE_RELATIONS(): array
    {
        return [
            self::RELATION_SON,
            self::RELATION_DAUGHTER,
            self::RELATION_STEP_SON,
            self::RELATION_STEP_DAUGHTER,
            self::RELATION_NEPHEW_BROTHER,
            self::RELATION_NEPHEW_SISTER,
        ];
    }

}
