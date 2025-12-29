<?php

class Menu_model extends X_Model {

    const DB_TABLE = 'menu';
    const DB_TABLE_PK = 'id';

    /**
     * عنوان منو
     * @var string
     */
    public $title;

    /**
     * آیکون منو
     * @var string
     */
    public $icon;

    /**
     * آیکون منو
     * @var bool
     */
    public $check_child_permissions;

    /**
     * شناسه دسترسی مربوطه
     * @var int
     */
    public $id_permission;

    /**
     * لینک کنترلر مربوطه
     * @var string
     */
    public $link;

    /**
     * شناسه منو والد
     * @var string
     */
    public $guid_parent;

    /**
     * ترتیب نمایش
     * @var int
     */
    public $order;

    // ------------------------------------------------------------------------

    public function __construct($id = -1)
    {
        $this->title = "";
        $this->icon = "";
        $this->check_child_permissions = 1;
        $this->id_permission = -1;
        $this->link = "";
        $this->guid_parent = "";
        $this->order = 10;

        parent::__construct($id);
    }

    // ------------------------------------------------------------------------

    /**
     * @param [] $params
     * @param int $num_rows
     * @return bool|\Sample_x_model|[\Sample_x_model]
     */
    public static function FIND($params = [], &$num_rows = null)
    {

        $c = &get_instance();

        if (!isset($params["guid_parent"])) $params["guid_parent"] = null;
        if (!isset($params["code"])) $params["code"] = null;

        if (!is_null($params["guid_parent"])) {
            $c->db->where("guid_parent", $params["guid_parent"]);
        }
        if (!is_null($params["code"])) {
            $c->db->where("code", $params["code"]);
        }

        $query = $c->db->get_compiled_select();
        $params['concat_query'] = str_replace('WHERE', '', str_replace('SELECT *', '', $query));
        return parent::FIND($params, $num_rows);
    }

    // ------------------------------------------------------------------------

    public static function GENERATE_MENU()
    {
        $c = &get_instance();
//        $menu = $c->config->item('menu');
        $menu = self::GET_TREE('',[]);
        $current_user = U_model::GET_CURRENT_USER();
        Menu_model::REGENERATE_MENU($menu, $current_user);

        return Menu_model::GENERATE_VERTICAL_MENU($menu);
    } 

    // ------------------------------------------------------------------------
    // TODO: remove 1403-01-30
    // private static function GENERATE_HORIZONTAL_MENU($menu)
    // {
    //     $i = '<nav class="pcoded-navbar "><div class="pcoded-inner-navbar">';
    //     $i .= "<ul class=\"wow pcoded-item pcoded-left-item rtl\">";
    //     $i  .= Menu_model::GENERATE_MY_RECENT_USED_MENU($menu);
    //     foreach($menu as $item){
    //         $i .= Menu_model::GENERATE_HORIZONTAL_MENU_ITEM($item);
    //     }
    //     $i .= "</ul></div></nav>";
    //     echo $i;
    // }

    // ------------------------------------------------------------------------

    private static function GENERATE_VERTICAL_MENU($menu)
    {
        $c = &get_instance();
        $favs = $c->current_user->get_metadata('favs',[]);

        $p_level ='000';
        $guid = 'asd';
        foreach($menu as $key => &$item){
           $level = 0;
           Menu_model::GENERATE_VERTICAL_MENU_ITEM($item,$level,$key,$p_level,$guid,$favs);
        }
        return $menu;
    }

    // ------------------------------------------------------------------------

    public static function REGENERATE_MENU(&$menu, $current_user)
    {
        for($i = 0; $i < count($menu); $i++){
            $item = &$menu[$i];
            $item['display'] = true;
            if(!is_array($item['permission_code'])){
                $item['permission_code'] = [$item['permission_code']];
            }

            $checkChildPermissions = true;
            if(array_key_exists('check_child_permissions', $item)){
                $checkChildPermissions = $item['check_child_permissions'];
            }

            if(!Permission_model::USER_HAS_ANY_PERMISSION($item['permission_code'] , $current_user, $checkChildPermissions)){
                $item['link'] = "";
            }

            if(count($item['items']) > 0){
                Menu_model::REGENERATE_MENU($item['items'], $current_user);
            }

            if(count($item['items']) < 1){
                if(!$item['link']){
                    $item['display'] = false;
                }
            }
        }

        $k = [];
        for($i = 0; $i < count($menu); $i++){
            $item = &$menu[$i];
            if($item["display"]){
                $k[] = $item;
            }
        }
        $menu = $k;
    }

    // ------------------------------------------------------------------------ 
    // TODO: remove 1403-01-30
    // private static function GENERATE_HORIZONTAL_MENU_ITEM($item, $level = 0)
    // {
    //     $class = "level-".$level." ";
    //     if(count($item['items']) > 0){
    //         $class = "pcoded-hasmenu";
    //     }

    //     $a = "";
    //     if($level == 0){
    //         $a = "
    //         <a href=\"javascript:void(0)\">
    //             <span class=\"pcoded-mtext\"> ".$item['title']." </span>
    //         </a>
    //         ";
    //     } else {
    //         $on_click = "";
    //         if($item['link']){
    //             $on_click = "onclick=\"handle_menu_click('".$item['title']."','".site_url($item['link'])."');\"";
    //         }

    //         $a = "
    //         <a href=\"javascript:;\" ".$on_click.">
    //             <span class=\"pcoded-mtext\">
    //                 ".$item['icon']." ".$item['title']." 
    //             </span>index
    //         </a>
    //         ";
    //     }

    //     $ul = "";
    //     if(count($item['items']) > 0){
    //         $ul = "<ul class=\"pcoded-submenu\">";
    //         foreach($item['items'] as $sub_item){
    //             $ul .= Menu_model::GENERATE_HORIZONTAL_MENU_ITEM($sub_item, $level+1);
    //         }
    //         $ul .= "</ul>";
    //     }

    //     return "
    //     <li class=\"".$class."\">
    //         ".$a.$ul."
    //     </li>";
    // }

    // ------------------------------------------------------------------------

    private static function GENERATE_VERTICAL_MENU_ITEM(&$item, $level, $id, $parentLevel, $pString, $favs)
    {
        $submenu_icon = '';
        if(count($item['items']) > 0){
            $submenu_icon ="menu-item-a";
        }
        $itemGuid = isset($item['guid']) ? $item["guid"] : "";
        $item['itemGuid'] = $itemGuid;
        $item['parentLevel'] = $parentLevel;
        $item['canEdit'] = false;

        if($level == 0){
            $on_click = "return false;";
        } else {
            $on_click = "";
            if($item['link']){
                $item['canEdit'] = true;
                $on_click = 'handle_menu_click(\''.$item['title'].'\',\''.site_url($item['link']).'\');';
            }
        }
        $item['onclick'] = $on_click;
        $item['submenu_icon'] = $submenu_icon;
        $item['guidLevel'] = $pString.$level.$id;
        $item['level'] = $level;

        if (in_array($item['guid'],$favs)){
            $item['isFav'] = true;
        }else{
            $item['isFav'] = false;
        }

        $item['pString'] = $pString;

        $style = '';
        if ($level == 0) {
            $style = 'border-bottom: solid 1px #807c7c57';
        }

        if(count($item['items']) > 0){
            $l = $parentLevel + 1;
            if ($level == 0){

            }
            $string = generateRandomString(8);
            $item['string'] = $string;
//            $childLevel = $level+1;
            $level++;
            foreach($item['items'] as $key => &$sub_item){
                Menu_model::GENERATE_VERTICAL_MENU_ITEM($sub_item, $level, $key ,$l, $string, $favs);
            }
        }


        $item['style'] = $style;
       
        $cssClass = "";
        if(count($item['items']) > 0){
            $cssClass .= "mb-2";
        }
        $item['cssClass'] = $cssClass;
    }

    // ------------------------------------------------------------------------

    public static function GENERATE_MY_RECENT_USED_MENU($menu)
    {
        $c = &get_instance();
        $c->load->model("y/Menu_hit_model");
        $user = U_model::GET_CURRENT_USER();
        $return = "";

        if($user){
            $_flat_menu = [];
            Menu_model::FLAT_MENU($_flat_menu, $menu);

            $flat_menu = [];
            foreach($_flat_menu as $item){
                $checkChildPermissions = true;
                if(array_key_exists('check_child_permissions', $item)){
                    $checkChildPermissions = $item['check_child_permissions'];
                }

                if(is_array($item['permission_code'])){
                    if(!Permission_model::USER_HAS_ANY_PERMISSION($item['permission_code'] , $user, $checkChildPermissions)){
                        continue;
                    }
                } elseif(!Permission_model::CHECK($item['permission_code'], [
                        'user' => $user,
                        'checkChildsPermissions' => $checkChildPermissions
                    ])){
                    continue;
                }

                $flat_menu[$item["guid"]] = $item;
            }

            if(count($flat_menu) > 0){
                $date = new Datetime();
                $date->sub(new DateInterval('P7D'));
                $query = $c->db->select("guid_menu, count(*) as hitcount")->from(Menu_hit_model::DB_TABLE)
                    ->where("datetime > ", $date->format("Y-m-d H:i:s"))
                    ->where("id_user", $user->PK())
                    ->where_in("guid_menu", array_keys($flat_menu))
                    ->limit(12)
                    ->group_by("guid_menu")->order_by("hitcount DESC")->get();
                
                if($query->num_rows() > 0){
                    $return .= "<li class=\"pcoded-hasmenu\">";
                    $return .= "<a href=\"javascript:void(0)\">
                            <span class=\"pcoded-mtext\"> منوی های پراستفاده </span>
                        </a>";
                    $return .= "<ul class=\"pcoded-submenu\">";
    
                    $result = $query->result();
                    foreach($result as $row){
                        $item = $flat_menu[$row->guid_menu];
                        $on_click = "";
                        if($item['link']){
                            $on_click = "onclick=\"add_tab('".$item['title']."','".site_url($item['link'])."',true);\"";
                        }
                        $return .= "<li class='level-1'>
                        <a href=\"javascript:;\" ".$on_click.">
                            <span class=\"pcoded-mtext\">
                                ".$item['icon']." ".$item['title']." 
                            </span>
                        </a></li>
                        ";
                    }
    
                    $return .= "</ul>";
                    $return .= "</li>";
                }
            }
            
        }
        return $return;
    }

    // ------------------------------------------------------------------------

    public static function FLAT_MENU(&$flat_menu, $tree_menu)
    {
        foreach($tree_menu as $item){
            $flat_menu[$item["guid"]] = [
                'guid'				=> 	$item['guid'],
                'title'				=> 	$item['title'],
                'icon'				=>	$item['icon'],
                'permission_code'	=>	$item['permission_code'],
                'link'				=>	$item['link'],
            ];
            if(count($item['items']) > 0){
                Menu_model::FLAT_MENU($flat_menu, $item['items']);
            }
        }
    }

    // ------------------------------------------------------------------------

    public static function GENERATE_QUICK_ACCESS_MENU()
    {
        $c = &get_instance();
        $c->load->model("y/Menu_hit_model");
        $user = U_model::GET_CURRENT_USER();
        $return = [];
//        $menu = $c->config->item('menu');
        $menu = self::GET_TREE('',[]);
        if($user){
            $favs = $c->current_user->get_metadata('favs',[]);
            $_fav_menu = [];
            $_flat_menu = [];
            $menuList = [];
            Menu_model::FLAT_MENU($_flat_menu, $menu);

            $flat_menu = [];
            foreach($_flat_menu as $item){
                $checkChildPermissions = true;
                if(array_key_exists('check_child_permissions', $item)){
                    $checkChildPermissions = $item['check_child_permissions'];
                }

                if(is_array($item['permission_code'])){
                    if(!Permission_model::USER_HAS_ANY_PERMISSION($item['permission_code'] , $user, $checkChildPermissions)){
                        continue;
                    }
                } elseif(!Permission_model::CHECK($item['permission_code'], [
                    'user' => $user,
                    'checkChildsPermissions' => $checkChildPermissions
                ])){
                    continue;
                }

                $flat_menu[$item["guid"]] = $item;

                $on_click = "";
                if($item['link']){
                    $on_click = "add_tab('".$item['title']."','".site_url($item['link'])."',true);";
                    $i = [
                        'guid' => $item['guid'],
                        'onclick' => $on_click,
                        'title' => $item['title'],
                        'link' => site_url($item['link']),
                        'icon' => $item['icon'],
                    ];
                    $menuList[] = $i;
                    if($favs){
                        if (in_array($item['guid'],$favs)) {
                            $_fav_menu[] = $i;
                        }
                    }
                }
            }

            if(count($flat_menu) > 0){
                $date = new Datetime();
                $date->sub(new DateInterval('P7D'));
                $query = $c->db->select("guid_menu, count(*) as hitcount")->from(Menu_hit_model::DB_TABLE)
                    ->where("datetime > ", $date->format("Y-m-d H:i:s"))
                    ->where("id_user", $user->PK())
                    ->where_in("guid_menu", array_keys($flat_menu))
                    ->limit(12)
                    ->group_by("guid_menu")->order_by("hitcount DESC")->get();

                if($query->num_rows() > 0){
                    $result = $query->result();
                    foreach($result as $row){
                        $item = $flat_menu[$row->guid_menu];
                        $on_click = "";
                        if($item['link']){
                            $on_click = "add_tab('".$item['title']."','".site_url($item['link'])."',true);";
                        }
                        $return[] = [
                            'guid' => $item['guid'],
                            'onclick' => $on_click,
                            'title' => $item['title'],
                            'link' => site_url($item['link']),
                            'icon' => $item['icon'],
                        ];

                    }
                }
            }
        }
        return [
            'menuList' => $menuList,
            'recentMenu' => $return,
            'favMenu' => array_reverse($_fav_menu),
        ];
    }

    // ------------------------------------------------------------------------

    public static function FLAT_MENU_2(&$flat_menu, $tree_menu)
    {
        foreach($tree_menu as $item){
            $flat_menu[$item["guid"]] = $item;
            if(count($item['items']) > 0){
                Menu_model::FLAT_MENU_2($flat_menu, $item['items']);
            }
        }
    }

    // ------------------------------------------------------------------------

    public static function FLAT_MENU_WITH_PARENT(&$flat_menu, $tree_menu, $guid_parent = '')
    {
        foreach($tree_menu as $item){
            if (!isset($item['check_child_permissions'])){
                $item['check_child_permissions'] = true;
            }
            if (is_array($item['permission_code'])){
                dd($item);
            }
            $flat_menu[$item["guid"]] = [
                'guid'				=> 	$item['guid'],
                'title'				=> 	$item['title'],
                'icon'				=>	$item['icon'],
                'permission_code'	=>	$item['permission_code'],
                'link'				=>	$item['link'],
                'guid_parent'       => $guid_parent,
                'check_child_permissions' => $item['check_child_permissions'] ? 1 : 0,
            ];
            if(count($item['items']) > 0){
                Menu_model::FLAT_MENU_WITH_PARENT($flat_menu, $item['items'],$item['guid']);
            }
        }
    }

    // ------------------------------------------------------------------------

    public static function GET_TREE($guidParent = '', $params = [])
    {
        if(!isset($params['level']))            $params['level'] = 0;
        if(!isset($params['flat_mode']))        $params['flat_mode'] = false;
        if(!isset($params['indent']))           $params['indent'] = false;
        if(!isset($params['guid']))            $params['guid'] = null;
        if(!isset($params['only_main_menus']))            $params['only_main_menus'] = false;

        $tree = [];
        $data = [
            'page_size'=>2000,
            'guid_parent'=>$guidParent,
            'order_by_type' => 'ASC',
            'order_by_term' => 'order'
        ];

        $childs = self::FIND($data);
        if(count($childs) > 0){
            foreach($childs as $child){
                $child->level = $params['level'];

                if($params['indent']){
                    $child->indent = "";
                    for($i = 0; $i < $child->level; $i++){
                        $child->indent .= $params['indent'];
                    }
                }

                $new_params = [
                    'level'=>$params['level']+1,
                    'guid'=> $params['guid'],
                    'flat_mode' => $params['flat_mode'],
                    'indent' => $params['indent'],
                    'only_main_menus' => $params['only_main_menus']
                ];

                if($params['flat_mode']){
                    $child_childs = self::GET_TREE($child->guid, $new_params);
                    if(count($child_childs) > 0){
                        $child->has_childs = true;
                    } else {
                        $child->has_childs = false;
                    }

                    if (!$params['only_main_menus'] || $child->link == '') {
                        $tree[] = [
                            'id'                => $child->id,
                            'guid'				=> 	$child->guid,
                            'title'				=> 	$child->title,
                            'icon'				=>	"$child->icon",
                            'check_child_permissions' => $child->check_child_permissions,
                            'permission_code'	=>	isset($permission) ? $permission->code : '',
                            'link'				=>	$child->link,
                            'indent'            => $child->indent
                        ];
                    }


                    if(count($child_childs) > 0){
                        $tree = array_merge($tree , $child_childs);
                    }
                } else {
                    $child->items = self::GET_TREE($child->guid, $new_params);
                    if(count($child->items) > 0){
                        $child->has_items = true;
                    } else {
                        $child->has_items = false;
                    }
                    if ($child->id_permission > 0){
                        $permission = new Permission_model($child->id_permission);
                    }
                    if (!$params['only_main_menus'] || $child->link == ''){
                        $tree[] = [
                            'id'                => $child->id,
                            'guid'				=> 	$child->guid,
                            'title'				=> 	$child->title,
                            'icon'				=>	"$child->icon",
                            'check_child_permissions' => $child->check_child_permissions,
                            'permission_code'	=>	isset($permission) ? $permission->code : '',
                            'link'				=>	$child->link,
                            'items'             => $child->items,
                            'childs'			=> 	$child->items,
                        ];
                    }
                }

            }
        }
        return $tree;
    }

    // ------------------------------------------------------------------------

}
