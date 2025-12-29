<?php

class Menu_vertical_model {

    public static function GENERATE_MENU()
    {
        $c = &get_instance();
        $menu = $c->config->item('menu');
        $current_user = U_model::GET_CURRENT_USER();

        Menu_vertical_model::REGENERATE_MENU($menu, $current_user);
        $level = 0;
        $p_level ='000';
        $guid = 'asd';
        $i = "<div class=\"wow pcoded-item pcoded-left-item rtl vertical\"><div id=\"accordion$guid\"> ";
//        $i  .= Menu_vertical_model::GENERATE_MY_RECENT_USED_MENU($menu);
//        echo '<pre>';
//        var_dump($menu[0]);
//        echo '</pre>';
        foreach($menu as $key => $item){
            $i .= Menu_vertical_model::GENERATE_MENU_ITEM($item,$level,$key,$p_level,$guid);
        }
        $i .= "</div></div>";
        echo $i;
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
            if(!Permission_model::USER_HAS_ANY_PERMISSION($item['permission_code'] , $current_user)){
                $item['link'] = "";
            }

            if(count($item['items']) > 0){
                Menu_vertical_model::REGENERATE_MENU($item['items'], $current_user);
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

    private static function GENERATE_MENU_ITEM($item, $level = 0, $id = 0,$parentLevel = 0 ,$guid = '')
    {
        $submenu_icon = '';
        if(count($item['items']) > 0){
            $submenu_icon ="menu-item-a";
        }

        $a = "";
        if($level == 0){
            $a = "
            <a class='w-100 $submenu_icon' role='button' data-toggle='collapse' href='#collapse-$guid$level$id' aria-expanded='false' aria-controls='collapse-$guid$level$id'>
                <span class=\"\"> ".$item['title']."</span>
            </a>
            ";
        } else {
            $on_click = "";
            if($item['link']){
                $on_click = "onclick=\"add_tab('".$item['title']."','".site_url($item['link'])."');\"";
            }

            $a = "
            <a class='w-100 $submenu_icon' ".$on_click." data-toggle='collapse' href='#collapse-$guid$level$id' aria-expanded='false' aria-controls='collapse-$guid$level$id'>
                <span>
                    ".$item['icon']." ".$item['title']."
                </span>
            </a>
            ";
        }

        $ul = "";

        if(count($item['items']) > 0){
            $l = $parentLevel + 1;
            $string = generateRandomString(8);
            $ul = "<div><div id=\"accordion$string\">";
            foreach($item['items'] as $key => $sub_item){
                $ul .= Menu_vertical_model::GENERATE_MENU_ITEM($sub_item, $level+1, $key ,$l, $string);
            }
            $ul .= "</div></div>";
        }

        $d = $level - 1;
        $style = '';
        if ($level == 0) {
            $style = 'border-bottom: solid 1px #807c7c57';
        }
        return "
            <div class='cardx' style=\"$style \">
                <div style='display: flex;align-items: center;justify-content: space-between' id='heading-$guid$level$id'> ".$a."
                </div>
                    <div style='margin-right: 15px;line-height: 30px' id='collapse-$guid$level$id' class='collapse' data-parent='#accordion$guid' aria-labelledby='heading-$guid$level$id'>
                    $ul
                    </div>
            </div>
        ";
    }

    // ------------------------------------------------------------------------

    public static function USER_HAS_PERMISSION($permission_code, $user = null)
    {
        return Permission_model::USER_HAS_PERMISSION($permission_code , $user);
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
            Menu_vertical_model::FLAT_MENU($_flat_menu, $menu);

            $flat_menu = [];
            foreach($_flat_menu as $item){
                if(is_array($item['permission_code'])){
                    if(!Permission_model::USER_HAS_ANY_PERMISSION($item['permission_code'] , $user)){
                        continue;
                    }
                } else if(!Menu_vertical_model::USER_HAS_PERMISSION($item['permission_code'] , $user)){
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
                            $on_click = "onclick=\"add_tab('".$item['title']."','".site_url($item['link'])."');\"";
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
                Menu_vertical_model::FLAT_MENU($flat_menu, $item['items']);
            }
        }
    }

    // ------------------------------------------------------------------------
}
