<?php

class AccessRangeModel extends Y_Model {

    const DB_TABLE = 'access_range';
    const DB_TABLE_PK = 'id';

    const RULE_ALL = "ALL";
    const RULE_SELECTION = "SELECTION";
    const RULE_EMPLOY = "EMPLOY";

    public $id;
    public $guid;

    /**
     * @var int
     */
    public $userId;

    /**
     * @var int
     */
    public $userGroupId;

    /**
     * @var string enum ALL|SELECTION
     */
    public $rule;

    /**
     * @var string json(int[])
     */
    public $chartTreeIdts;

    
    // -------------------------------------------------------------------------
    
    public function __construct($id = -1)
    {
        $this->id = -1;
        $this->guid = generateRandomString(8);
        $this->userId = 0;
        $this->userGroupId = 0;
        $this->rule = "";
        $this->setChartTreeIdts();

        if($id > 0)
        {
            parent::__construct($id);
        }
    }

    // -------------------------------------------------------------------------
    /**
    * @return ["code"=>int, "message"=>""]
    */
    public function validate()
    {
        return ["code"=>1 , "message"=>"OK"];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @return [\AccessRangeModel]|\AccessRangeModel|false
     */
    public static function FIND($params = [] , &$num_rows = 0)
    {
        if(!isset($params["guid"]))             $params["guid"] = NULL;
        if(!isset($params["userId"]))           $params["userId"] = NULL;
        if(!isset($params["userGroupId"]))      $params["userGroupId"] = NULL;
        if(!isset($params["rule"]))             $params["rule"] = NULL;
        if(!isset($params["chartTreeIdt"]))     $params["chartTreeIdt"] = NULL;
        if(!isset($params["page_index"]))       $params["page_index"] = 0;
        if(!isset($params["page_size"]))        $params["page_size"] = 20;

        $c = &get_instance();

        $c->db->start_cache();

        $c->db->select("*")->from(AccessRangeModel::DB_TABLE);

        if(!is_null($params["guid"])){
            $c->db->where("guid" , $params["guid"]);
        }

        if(!is_null($params["userId"])){
            $c->db->where("userId" , $params["userId"]);
        }

        if(!is_null($params["userGroupId"])){
            $c->db->where("userGroupId" , $params["userGroupId"]);
        }

        if(!is_null($params["rule"])){
            $c->db->where("rule" , $params["rule"]);
        }

        if(!is_null($params["chartTreeIdt"])){
            $c->db->where("JSON_CONTAINS(chartTreeIdts,'".$params["chartTreeIdt"]."') > ", 0);
        }

        $c->db->stop_cache();

        $num_rows = $c->db->get()->num_rows();

        $c->db->limit($params["page_size"] , $params["page_index"]*$params["page_size"])->order_by("id", "asc");

        $query = $c->db->get();
        $result = $query->result();

        $c->db->flush_cache();

        if(count($result) < 1){
            if($params['page_size'] === 1){
                return false;
            } else {
                return [];
            }
        }

        if($params['page_size'] === 1){
            $row = $query->row();
            $s = new AccessRangeModel();
            $s->populate($row);
            return $s;
        }

        $return = [];
        $radif = $params["page_index"]*$params["page_size"]+1;
        foreach($result as $row){
            $s = new AccessRangeModel();
            $s->populate($row);
            $return[] = $s;
        }

        return $return;
    }

    // -------------------------------------------------------------------------
    
    public static function GET_RULE($key = null, $default_value = false)
    {
        $a = [
            "ALL"=>"همه",
            "SELECTION"=>"انتخاب شده",
            "EMPLOY"=>"حکم کارگزینی",
        ];

        if(!$key){
            return $a;
        }

        if(array_key_exists($key , $a)){
            return $a[$key];
        }

        return $default_value;
    }

    // -------------------------------------------------------------------------
    
    public function getChartTreeIdts()
    {
        return json_decode($this->chartTreeIdts , true);
    }

    // -------------------------------------------------------------------------

    public function setChartTreeIdts($chartTreeIdts = [])
    {
        $l = count($chartTreeIdts);
        $n = [];
        for($i = 0; $i < $l; $i++){
            $n[] = intval($chartTreeIdts[$i]);
        }
        $this->chartTreeIdts = json_encode($n);
    }

    // -------------------------------------------------------------------------
    /**
     * @param string $permission
     * @param int $chartTreeIdt
     * @return bool
     */
    public static function USER_HAS_ACCESS($userGroupId, $chartTreeIdt, $grant_admin_permissions = true): bool
    {
        $user = U_model::GET_CURRENT_USER();

        if(!$user){
            return false;
        }

        if($grant_admin_permissions){
            if(U_model::USER_IS_SUPER_OR_ADMIN_USER($user)){
                return true;
            }
        }

        $userGroupIds = $user->get_id_user_groups();

        if(!in_array($userGroupId, $userGroupIds)){
            return false;
        }

        $userGroup = User_group_model($userGroupId);

        if(!$userGroup){
            return false;
        }

        if($userGroup->chart_tree_rule === User_group_model::CHART_TREE_RULE_DEFAULT){
            $defaultUserGroupIds = $userGroup->get_default_chart_tree_idts();
            if(!in_array($userGroupId, $defaultUserGroupIds)){
                return false;
            } else {
                return true;
            }
        }

        if($userGroup->chart_tree_rule === User_group_model::CHART_TREE_RULE_ALL){
            $accessRange = AccessRangeModel::FIND([
                'page_size' => 1,
                'userId' => $user->PK(),
                'userGroupId' => $userGroupId,
                'chartTreeIdt' => $chartTreeIdt,
            ]);

            if(!$accessRange){
                return true;
            }

            if($accessRange->rule === AccessRangeModel::RULE_ALL){
                return true;
            } else if($accessRange->rule === AccessRangeModel::RULE_SELECTION){
                $selectedChartTreeIdts = $accessRange->getChartTreeIdts();
                if(!in_array($chartTreeIdt, $selectedChartTreeIdts)){
                    return false;
                } else {
                    return true;
                }
            }
        }

        throw new Exception("Error Processing Request #1010", 1);
    }

    // -------------------------------------------------------------------------
    /**
     * @param int $chartTreeIdt
     * @param int[] $userGroupIds
     * @param bool $grant_admin_permissions
     * @return int[]
     */
    public static function FILTER_USER_GROUP_IDS($chartTreeIdt, $userGroupIds, $grant_admin_permissions = true)
    {
        $user = U_model::GET_CURRENT_USER();

        if(!$user){
            return [];
        }

        if($grant_admin_permissions){
            if(U_model::USER_IS_SUPER_OR_ADMIN_USER($user)){
                return $userGroupIds;
            }
        }

        $filteredUserGroupsIds = [];
        if(count($userGroupIds) > 0){
            foreach($userGroupIds as $userGroupId){
                $userGroup = new User_group_model($userGroupId);
                if(!$userGroup){
                    continue;
                }
                if($userGroup->chart_tree_rule === User_group_model::CHART_TREE_RULE_DEFAULT){
                    $defaultChartTreeIdts = $userGroup->get_default_chart_tree_idts();
                    if(in_array($chartTreeIdt, $defaultChartTreeIdts)){
                        $filteredUserGroupsIds[] = $userGroup->PK();
                    }
                }
                else if($userGroup->chart_tree_rule === User_group_model::CHART_TREE_RULE_ALL){
                    $accessRange = AccessRangeModel::FIND([
                        'page_size' => 1,
                        'userId' => $user->PK(),
                        'userGroupId' => $userGroupId,
                    ]);
                    if(!$accessRange){
                        $filteredUserGroupsIds[] = $userGroup->PK();
                    }
                    else if($accessRange->rule === AccessRangeModel::RULE_ALL){
                        $filteredUserGroupsIds[] = $userGroup->PK();
                    }else if($accessRange->rule === AccessRangeModel::RULE_EMPLOY){
                        $current_employ = U_model::GET_CURRENT_USER_ACTIVE_EMPLOY();
                        if ($current_employ){
                            $current_employ_idt_chart_tree = $current_employ->id_chart_tree;
                            if($chartTreeIdt == $current_employ_idt_chart_tree){
                                $filteredUserGroupsIds[] = $userGroup->PK();
                            }
                        }
                    } else if($accessRange->rule === AccessRangeModel::RULE_SELECTION){
                        $selectedChartTreeIdts = $accessRange->getChartTreeIdts();
                        if(in_array($chartTreeIdt, $selectedChartTreeIdts)){
                            $filteredUserGroupsIds[] = $userGroup->PK();
                        }
                    }
                }else if($userGroup->chart_tree_rule === User_group_model::CHART_TREE_RULE_EMPLOY){
                    $current_employ = U_model::GET_CURRENT_USER_ACTIVE_EMPLOY();
                    if($current_employ){
                        $current_employ_idt_chart_tree = $current_employ->id_chart_tree;
                        if($chartTreeIdt == $current_employ_idt_chart_tree){
                            $filteredUserGroupsIds[] = $userGroup->PK();
                        }
                    }
                }
            }
        }
        return $filteredUserGroupsIds;
    }

    // -------------------------------------------------------------------------
}
