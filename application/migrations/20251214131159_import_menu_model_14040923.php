<?php defined('BASEPATH') or exit('No direct script access allowed');

class Migration_import_menu_model_14040923 extends CI_Migration
{

        public function up()
        {
                echo "UPING 20251214131159 ,";

                $now = new DateTime();

                $this->db->insert('permission', [
                        "guid" => 'KgjHlxrG',
                        "guid_parent" => "ROOT",
                        "id_parent" => -1,
                        "title" => "دفترچه تلفن",
                        "code" => "my_modules.my_phone_book",
                        "id_user_groups" => "[]",
                        "id_users" => "[]",
                        "rule" => Permission_model::RULE_SELECTED_USERS_USER_GROUPS,
                        "order" => 100,
                ]);
                $permission_id = $this->db->insert_id();

                $this->db->insert_batch('menu', [
                        [
                                'guid' => 'qiKqJszR',
                                'datetime' => $now->format("Y-m-d H:i:s"),
                                'id_user' => -1,
                                'datetime_modify' => $now->format("Y-m-d H:i:s"),
                                'id_user_modify' => -1,
                                'deleted' => 0,
                                'is_history' => 0,
                                'history_parent_guid' => "",
                                'title' => 'دفترچه تلفن',
                                'icon' => '<i class="fa fa-retweet" aria-hidden="true"></i>',
                                'link' => 'Phone_book/index',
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
                echo "DOWNING 20251214131159 ,";

                $this->db->where('guid', 'KgjHlxrG')->delete('permission');
                $this->db->where('guid', 'qiKqJszR')->delete('menu');

                echo " DONE!.<br/>";
        }

        // ---------------------------------------------------------------------
}