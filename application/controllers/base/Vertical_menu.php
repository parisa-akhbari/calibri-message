<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vertical_menu extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    // ------------------------------------------------------------------------
   
    public function index()
    {
        $menuType = $this->current_user->get_metadata('menuType');

        if ($menuType && ($menuType != 'vertical')) {
            return;
        }

        $data['pageId'] = generateRandomString(6);
        $data['menu'] = Menu_model::GENERATE_MENU();
        Menu_model::FLAT_MENU_2($data['flatMenu'],$data['menu']);
        $data['menuGroups'] = $this->current_user->get_metadata('menu_groups',[]);
        $data['updateMenuFavUrl'] = site_url('base/vertical_menu/updateMenuFav');
        $data['saveMenuGroupUrl'] = site_url('base/vertical_menu/saveMenuGroup');

        $main_content = $this->twig("base/vertical_menu/index", $data, true);
        $main_content .= $this->twig("base/vertical_menu/index.js", $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------

    public function updateMenuFav()
    {
        $guidMenu = $this->input->post('guidMenu');
        $currentFavs = $this->current_user->get_metadata('favs',[]);
        if (!in_array($guidMenu,$currentFavs)) {
            $currentFavs[] = $guidMenu;
            $isFav = true;
            $this->current_user->update_metadata('favs',$currentFavs);
        }else{
            $favs = [];
            foreach($currentFavs as $fav) {
                if($fav !== $guidMenu){
                    $favs[] = $fav;
                }
            }
            $isFav = false;
            $this->current_user->update_metadata('favs',$favs);
        }
        $this->current_user->save();

        echo json_encode([
            'code' => 1,
            'isFav' => $isFav
        ]);
    }

    //----------------------------------------------------------------------------

    public function saveMenuGroup()
    {
        $menuGroups = $this->input->post('menuGroups') ?? [];

        $this->current_user->update_metadata('menu_groups',$menuGroups);
        $this->current_user->save();
//        if (!$menuGroup['guid']){
//            $menuGroup['guid'] = generateRandomString(6);
//            $menuGroups = $this->current_user->get_metadata('menu_groups',[]);
//
//            $menuGroups[] = $menuGroup;
//            $this->current_user->update_metadata('menu_groups',$menuGroups);
//            $this->current_user->save();
//        }
        echo json_encode([
            'code' => 1,
            'menuGroups' =>  $this->current_user->get_metadata('menu_groups')
        ]);
    }
}
