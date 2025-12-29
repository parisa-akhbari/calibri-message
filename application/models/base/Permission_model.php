<?php

class Permission_model extends Y_Model {

    const DB_TABLE = 'permission';
    const DB_TABLE_PK = 'id';

    const RULE_AUTHENTICATED = 'AUTHENTICATED';
    const RULE_SELECTED_USERS_USER_GROUPS = 'SELECTED_USERS_USER_GROUPS';
    const RULE_PARENT = 'PARENT';
    const RULE_ALL = 'ALL';

    public $id;
    public $guid;
    public $id_parent;
    public $guid_parent;
    public $title;

    /**
     * permission code ex. base.user.new
     * @var string
     */
    public $code;

    /**
     * شناسه گروه های کاربری منتخب
     * @var string json([int])
     */
    public $id_user_groups;

    /**
     * شناسه کاربران منتخب
     * @var string json([int])
     */
    public $id_users;

    /**
     * permission code ex. base.user.new
     * @var string enum PARENT|ALL|AUTHENTICATED|SELECTED_USERS_USER_GROUPS
     */
    public $rule;

    /**
     * @var int
     */
    public $order;
    
    // -------------------------------------------------------------------------
    
    public function __construct($id = -1)
    {
        $this->id = -1;
        $this->id_parent = 0;
        $this->guid = generateRandomString(8);
        $this->guid_parent = "ROOT";
        $this->title = "";
        $this->code = "";
        $this->set_id_user_groups([]);
        $this->set_id_users([]);
        $this->rule = "PARENT";
        $this->order = 0;

        if($id > 0)
        {
            parent::__construct($id);
        }
    }

    // -------------------------------------------------------------------------
    /**
    * @return ["code"=>int, "message"=>""]
    */
    public function validate(){

        if(!$this->title){
            return ["code"=>-1 , "message"=>"عنوان دسترسی وارد نشده است."];
        }

        if(!$this->code){
            return ["code"=>-2 , "message"=>"کد دسترسی وارد نشده است."];
        }

        if(!array_key_exists($this->rule, Permission_model::GET_PERMISSION_RULE())){
            return ["code"=>-3 , "message"=>"#1359"];
        }
        
        return ["code"=>1 , "message"=>"OK"];
    }

    // -------------------------------------------------------------------------
    /**
     * @param [] $params
     * @return [\Permission_model]|\Permission_model|false
     */
    public static function FIND($params = [] , &$num_rows = 0)
    {
        if(!isset($params["id_parent"]))        $params["id_parent"] = NULL;
        if(!isset($params["guid"]))             $params["guid"] = NULL;
        if(!isset($params["guid_parent"]))      $params["guid_parent"] = NULL;
        if(!isset($params["title"]))            $params["title"] = NULL;
        if(!isset($params["code"]))             $params["code"] = NULL;
        if(!isset($params["page_index"]))       $params["page_index"] = 0;
        if(!isset($params["page_size"]))        $params["page_size"] = 20;

        $c = &get_instance();

        $c->db->start_cache();

        $c->db->select("*")->from(Permission_model::DB_TABLE);

        if(!is_null($params["id_parent"])){
            $c->db->where("id_parent" , $params["id_parent"]);
        }

        if(!is_null($params["guid"])){
            $c->db->where("guid" , $params["guid"]);
        }

        if(!is_null($params["guid_parent"])){
            $c->db->where("guid_parent" , $params["guid_parent"]);
        }

        if(!is_null($params["title"])){
            $c->db->like("title" , $params["title"]);
        }

        if(!is_null($params["code"])){
            $c->db->where("code" , $params["code"]);
        }

        $c->db->stop_cache();

        $num_rows = $c->db->get()->num_rows();

        $c->db->limit($params["page_size"] , $params["page_index"]*$params["page_size"])->order_by("order", "asc");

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
            $s = new Permission_model();
            $s->populate($row);
            $s->pk = $s->PK();
            return $s;
        }

        $return = [];
        $radif = $params["page_index"]*$params["page_size"]+1;
        foreach($result as $row){
            $s = new Permission_model();
            $s->populate($row);
            $s->pk = $s->PK();
            $s->radif = $radif++;
            $return[] = $s;
        }

        return $return;
    }

    // -------------------------------------------------------------------------
    
    public static function GET_PERMISSION_RULE($key = null, $default_value = false)
    {
        $a = [
            "ALL"=>"همه",
            "PARENT"=>"دسترسی والد",
            "AUTHENTICATED"=>"فقط کاربران وارد شده",
            "SELECTED_USERS_USER_GROUPS"=>"فقط کاربران و گروه های کاربری انتخاب شده",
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
    
    public function get_id_user_groups()
    {
        $id_user_groups = json_decode($this->id_user_groups , true);
        return $id_user_groups;
    }

    // -------------------------------------------------------------------------

    public function set_id_user_groups($id_user_groups = [])
    {
        $l = count($id_user_groups);
        $n = [];
        for($i = 0; $i < $l; $i++){
            $n[] = intval($id_user_groups[$i]);
        }
        $this->id_user_groups = json_encode($n);
    }

    // -------------------------------------------------------------------------

    public function get_id_users()
    {
        $id_users = json_decode($this->id_users , true);
        return $id_users;
    }

    // -------------------------------------------------------------------------

    public function set_id_users($id_users = [])
    {
        $l = count($id_users);
        $n = [];
        for($i = 0; $i < $l; $i++){
            $n[] = intval($id_users[$i]);
        }
        $this->id_users = json_encode($n);
    }

    // -------------------------------------------------------------------------

    public static function GET_TREE($guid_parent = "ROOT", $params = [])
    {
        if(!$guid_parent)    $guid_parent = "ROOT";

        if(!isset($params['level']))            $params['level'] = 0;
        if(!isset($params['flat_mode']))        $params['flat_mode'] = false;
        if(!isset($params['indent']))           $params['indent'] = false;

        $c = &get_instance();

        $tree = [];
        $childs = Permission_model::FIND([
            'page_size'=>2000,
            'guid_parent'=>$guid_parent
        ]);

        if(count($childs) > 0){
            foreach($childs as $child){
                $child->level = $params['level'];

                $new_params = [
                    'level'=>$params['level']+1,
                    'flat_mode'=>$params['flat_mode'],
                    'indent'=>$params['indent'],
                ];
                if($params['flat_mode']){
                    $tree[] = $child;
                    $child_childs = Permission_model::GET_TREE($child->guid, $new_params);;
                    if(count($child_childs) > 0){
                        $tree = array_merge($tree , $child_childs);
                    }
                } else {
                    $child->childs = Permission_model::GET_TREE($child->guid, $new_params);
                    $tree[] = $child;
                }
            }
        }

        return $tree;
    }

    // ------------------------------------------------------------------------

    public static function USER_HAS_ANY_CHILD_PERMISSION($permission, $user = null, $grant_admin_permissions = true, $idt_chart_tree = 0): bool
    {
        $childPermissions = Permission_model::FIND([
            'page_size' => 1000,
            'guid_parent' => $permission->guid
        ]);

        if(count($childPermissions) > 0){
            foreach($childPermissions as $permission){
                if(in_array($permission->rule , ["ALL"])){
                    return true;
                }
    
                if(in_array($permission->rule , ["AUTHENTICATED"])){
                    if($user){
                        return true;
                    }
                }
    
                if(in_array($permission->rule , ["SELECTED_USERS_USER_GROUPS"])){
                    if($user){
                        $permission_user_group_ids = $permission->get_id_user_groups();
                        if($idt_chart_tree > 0){
                            $permission_user_group_ids = AccessRangeModel::FILTER_USER_GROUP_IDS($idt_chart_tree, $permission_user_group_ids, $grant_admin_permissions);
                        }
                        if(U_model::USER_IS_IN_USER_GROUPS($user, $permission_user_group_ids)){
                            return true;
                        } else if(in_array($user->PK(), $permission->get_id_users())){
                            return true;
                        }
                    }
                }
    
                if(Permission_model::USER_HAS_ANY_CHILD_PERMISSION($permission, $user, $grant_admin_permissions, $idt_chart_tree)){
                    return true;
                }
            }
        }

        return false;
    }

    // ------------------------------------------------------------------------
    /**
     * 
     * @param string $permissionCode
     * @param [] $config
     *  U_model user = null
     *  bool grantAdminPermissions = true
     *  bool checkChildsPermissions = true
     *  int idtChartTree = null
     * @return bool
     */
    public static function CHECK($permissionCode, $config = []): bool
    {
        if(!isset($config['user']))                     $config['user'] = null;
        if(!isset($config['grantAdminPermissions']))    $config['grantAdminPermissions']   = true;
        if(!isset($config['checkChildsPermissions']))   $config['checkChildsPermissions'] = true;
        if(!isset($config['idtChartTree']))             $config['idtChartTree'] = null;

        if(!$config["idtChartTree"]){
            $config["idtChartTree"] = 0;
        }

        return Permission_model::USER_HAS_PERMISSION(
            $permissionCode,
            $config['user'],
            $config['grantAdminPermissions'],
            $config['idtChartTree'],
            $config['checkChildsPermissions']
        );
    }

    // ------------------------------------------------------------------------

    public static function USER_HAS_PERMISSION($permission_code, $user = null, $grant_admin_permissions = true, $idt_chart_tree = 0, $check_childs_permissions = true)
    {
        if(!$permission_code){
            return false;
        }

        $permission = Permission_model::FIND([
            'page_size'=>1,
            'code'=>$permission_code
        ]);

        if(!$permission){
            return false;
        }

        if(is_null($user)){
            $user = U_model::GET_CURRENT_USER();
        }

        if($check_childs_permissions){
            if(Permission_model::USER_HAS_ANY_CHILD_PERMISSION($permission, $user, $grant_admin_permissions, $idt_chart_tree)){
                return true;
            }
        }

        $c = &get_instance();
        $c->load->model("y/User_group_model");

        $super_user_group_id = User_group_model::GET_SUPER_USER_GROUP_ID();
        $admin_user_group_id = User_group_model::GET_ADMIN_USER_GROUP_ID();

        if($permission->rule === "PARENT"){
            if(!$permission->guid_parent || ($permission->guid_parent === "ROOT")){
                return true;
            }

            $parent_permission = Permission_model::FIND([
                'page_size'=>1,
                'guid'=>$permission->guid_parent
            ]);

            if(!$parent_permission){
                return false;
            }

            $_permission = Permission_model::CHECK($parent_permission->code, [
                'user' => $user,
                'grantAdminPermissions' => $grant_admin_permissions,
                'checkChildsPermissions' => false,
                'idtChartTree' => $idt_chart_tree,
            ]);
            if($_permission){
                return true;
            } else {
                return false;
            }
        }

        if(in_array($permission->rule , ["ALL"])){
            return true;
        }

        if(in_array($permission->rule , ["AUTHENTICATED"])){
            if($user){
                return true;
            }
            return false;
        }

        if(in_array($permission->rule , ["SELECTED_USERS_USER_GROUPS"])){
            if($user){
                if($grant_admin_permissions && U_model::USER_IS_IN_USER_GROUPS($user, [$super_user_group_id, $admin_user_group_id])){
                    return true;
                }

                $permission_user_group_ids = $permission->get_id_user_groups();
                if($idt_chart_tree > 0){
                    $permission_user_group_ids = AccessRangeModel::FILTER_USER_GROUP_IDS($idt_chart_tree, $permission_user_group_ids, $grant_admin_permissions);
                }
                if(U_model::USER_IS_IN_USER_GROUPS($user, $permission_user_group_ids)){
                    return true;
                }

                if(in_array($user->PK(), $permission->get_id_users())){
                    return true;
                }
            }
            return false;
        }
        return false;
    }

    // -------------------------------------------------------------------------
    /**
     * @param string[] $permission_list
     * @param int|U_model|null $user
     * @param bool $checkChildPermissions
     * @return string[]
     */
    public static function FILTER_USER_PERMISSIONS($permission_list, $user = null, $checkChildPermissions = true)
    {
        $permissions = [];
        foreach($permission_list as $permission){
            if(Permission_model::CHECK($permission, [
                'checkChildsPermissions' => $checkChildPermissions
            ])){
                $permissions[] = $permission;
            }
        }
        return $permissions;
    }

    // -------------------------------------------------------------------------
    /**
     * @param string[] $permission_list
     * @param int|U_model|null $user
     * @param bool $checkChildPermissions
     * @return bool
     */
    public static function USER_HAS_ANY_PERMISSION($permission_list, $user = null, $checkChildPermissions = true)
    {
        $permissions = Permission_model::FILTER_USER_PERMISSIONS($permission_list, $user, $checkChildPermissions);
        if(count($permissions) > 0){
            return true;
        }
        return false;
    }

    // -------------------------------------------------------------------------

    public static function X2($permission_code, &$rule = "ALL", &$id_user_groups = [])
    {
        $permission = Permission_model::FIND([
            'page_size'=>1,
            'code'=>$permission_code
        ]);

        $c = &get_instance();

        if($permission->rule === "PARENT"){
            if($permission->guid_parent && ($permission->guid_parent !== "ROOT")){
                $parent_permission = Permission_model::FIND([
                    'page_size'=>1,
                    'guid'=>$permission->guid_parent
                ]);
                if($parent_permission){
                    Permission_model::X2($permissions->code, $rule, $id_user_groups);
                }
            }
        }

        if($permission->rule === "ALL"){
        }

        if($permission->rule === "AUTHENTICATED"){
            if(in_array($rule, ["ALL"])){
                $rule = $permission->rule;
            }
        }

        if($permission->rule === "SELECTED_USERS_USER_GROUPS"){
            if(in_array($rule, ["ALL", "AUTHENTICATED", "SELECTED_USERS_USER_GROUPS"])){
                $rule = $permission->rule;
                $_id_user_groups = array_intersect($id_user_groups, $permission->get_id_user_groups());
                $id_user_groups = [];
                foreach($_id_user_groups as $i){
                    $id_user_groups[] = $i;
                }
            }
        }
    }

    // -------------------------------------------------------------------------

    public static function GET_NODE_TITLE_PATH($guid, $params = [])
    {
        if(!isset($params['separator'])) $params['separator'] = " » ";

        $node = Permission_model::FIND([
            'page_size' => 1,
            'guid' => $guid
        ]);
        $title = '';

        if($node){
            $title = $node->title;
        }


        $parent_node_title = "";
        if($node && $node->guid_parent != ''){
            $parent_node_title = Permission_model::GET_NODE_TITLE_PATH($node->guid_parent, $params);
        }

        if($title and $parent_node_title){
            return $parent_node_title.$params['separator'].$title;
        } else if($title){
            return $title;
        } else if($parent_node_title){
            return $parent_node_title;
        }

        return "";
    }

    // -------------------------------------------------------------------------

}
