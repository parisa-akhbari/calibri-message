<?php defined('BASEPATH') or exit('No direct script access allowed');

class Migration_import_menu_model_14040922 extends CI_Migration
{

    public function up()
    {
        echo "UPING 20251213115947 ,";

        $now = new DateTime();

        $this->db->insert('permission',[
            "guid" => 'FrpjQTwK',
            "guid_parent" => "ROOT",
            "id_parent" => -1,
            "title" => "یادداشت شخصی",
            "code" => "my_modules.my_notes",
            "id_user_groups" => "[]",
            "id_users" => "[]",
            "rule" => Permission_model::RULE_SELECTED_USERS_USER_GROUPS,
            "order" => 2,
        ]);
        $permission_id = $this->db->insert_id();

        $this->db->insert_batch('menu',[
            [
                'guid' => 'ofEiYXQ5',
                'datetime' => $now->format("Y-m-d H:i:s"),
                'id_user' => -1,
                'datetime_modify' => $now->format("Y-m-d H:i:s"),
                'id_user_modify' => -1,
                'deleted' => 0,
                'is_history' => 0,
                'history_parent_guid' => "",
                'title' => 'یادداشت شخصی',
                'icon' => '<i class="fa fa-retweet" aria-hidden="true"></i>',
                'link' => 'annotation/index',
                'check_child_permissions' => true,
                'id_permission' => $permission_id,
                'guid_parent' => 'RwrpHkWa',
            ],
        ]);

        echo " DONE!.<br/>";
    }

    // ---------------------------------------------------------------------

    public function down()
    {
        echo "DOWNING 20251213115947 ,";

        $this->db->where('guid','FrpjQTwK')->delete('permission');
        $this->db->where('guid','ofEiYXQ5')->delete('menu');

        echo " DONE!.<br/>";
    }

    // ---------------------------------------------------------------------
}