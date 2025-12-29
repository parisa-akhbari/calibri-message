<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Quick_access_menu extends Authenticated_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    // ------------------------------------------------------------------------
   
    public function index()
    {
        $data = [
            'pageId' => generateRandomString(6),
            'searchUrl' => site_url('base/quick_access_menu/search')
        ];
        $data['updateMenuFavUrl'] = site_url('base/vertical_menu/updateMenuFav');

        $main_content = $this->twig("base/quick_access_menu/index", $data, true);
        $main_content .= $this->twig("base/quick_access_menu/index.js", $data);
        $this->template->set_content($main_content);
        $this->template->render();
    }

    //----------------------------------------------------------------------------

    public function search()
    {
        $quickAccessMenu = Menu_model::GENERATE_QUICK_ACCESS_MENU();
        $data = [
            'menu' => $quickAccessMenu['menuList'],
            'recentUsedMenu' => $quickAccessMenu['recentMenu'],
            'favMenu' => $quickAccessMenu['favMenu'],
        ];
        echo json_encode($data);
    }
}
