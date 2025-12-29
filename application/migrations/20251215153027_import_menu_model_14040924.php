<?php defined('BASEPATH') or exit('No direct script access allowed');

class Migration_import_menu_model_14040924 extends CI_Migration
{

        public function up()
        {
                echo "UPING 20251215153027 ,";

                $now = new DateTime();

                $this->db->insert('permission', [
                        "guid" => 'nOWRT08j',
                        "guid_parent" => "ROOT",
                        "id_parent" => -1,
                        "title" => "پیام رسان",
                        "code" => "my_modules.my_messenger",
                        "id_user_groups" => "[]",
                        "id_users" => "[]",
                        "rule" => Permission_model::RULE_SELECTED_USERS_USER_GROUPS,
                        "order" => 100,
                ]);
                $permission_id = $this->db->insert_id();

                $this->db->insert_batch('menu', [
                        [
                                'guid' => 'Kl6HAh88',
                                'datetime' => $now->format("Y-m-d H:i:s"),
                                'id_user' => -1,
                                'datetime_modify' => $now->format("Y-m-d H:i:s"),
                                'id_user_modify' => -1,
                                'deleted' => 0,
                                'is_history' => 0,
                                'history_parent_guid' => "",
                                'title' => 'پیام رسان',
                                'icon' => '<i class="fa fa-retweet" aria-hidden="true"></i>',
                                'link' => '',
                                'check_child_permissions' => true,
                                'id_permission' => $permission_id,
                                'guid_parent' => '',
                        ],
                        [
                                'guid' => 'tqF5f2eg',
                                'datetime' => $now->format("Y-m-d H:i:s"),
                                'id_user' => -1,
                                'datetime_modify' => $now->format("Y-m-d H:i:s"),
                                'id_user_modify' => -1,
                                'deleted' => 0,
                                'is_history' => 0,
                                'history_parent_guid' => "",
                                'title' => 'اعلانات',
                                'icon' => '<i class="fa fa-retweet" aria-hidden="true"></i>',
                                'link' => 'payam/announcements',
                                'check_child_permissions' => true,
                                'id_permission' => $permission_id,
                                'guid_parent' => 'Kl6HAh88',
                        ],
                        [
                                'guid' => 'dKTKToU9',
                                'datetime' => $now->format("Y-m-d H:i:s"),
                                'id_user' => -1,
                                'datetime_modify' => $now->format("Y-m-d H:i:s"),
                                'id_user_modify' => -1,
                                'deleted' => 0,
                                'is_history' => 0,
                                'history_parent_guid' => "",
                                'title' => 'ارسال شده',
                                'icon' => '<i class="fa fa-retweet" aria-hidden="true"></i>',
                                'link' => 'payam/sent',
                                'check_child_permissions' => true,
                                'id_permission' => $permission_id,
                                'guid_parent' => 'Kl6HAh88',
                        ],
                        [
                                'guid' => 'aYHSmV4i',
                                'datetime' => $now->format("Y-m-d H:i:s"),
                                'id_user' => -1,
                                'datetime_modify' => $now->format("Y-m-d H:i:s"),
                                'id_user_modify' => -1,
                                'deleted' => 0,
                                'is_history' => 0,
                                'history_parent_guid' => "",
                                'title' => 'دریافت شده',
                                'icon' => '<i class="fa fa-retweet" aria-hidden="true"></i>',
                                'link' => 'payam/received',
                                'check_child_permissions' => true,
                                'id_permission' => $permission_id,
                                'guid_parent' => 'Kl6HAh88',
                        ],

                        [
                                'guid' => 'cLGiRQEn',
                                'datetime' => $now->format("Y-m-d H:i:s"),
                                'id_user' => -1,
                                'datetime_modify' => $now->format("Y-m-d H:i:s"),
                                'id_user_modify' => -1,
                                'deleted' => 0,
                                'is_history' => 0,
                                'history_parent_guid' => "",
                                'title' => 'ارسال پیام جدید',
                                'icon' => '<i class="fa fa-retweet" aria-hidden="true"></i>',
                                'link' => 'payam/sendnewmessage',
                                'check_child_permissions' => true,
                                'id_permission' => $permission_id,
                                'guid_parent' => 'Kl6HAh88',
                        ],
                ]);

                echo " DONE!.<br/>";
        }

        // ---------------------------------------------------------------------

        public function down()
        {
                echo "DOWNING 20251215153027 ,";

                $this->db->where('guid', 'nOWRT08j')->delete('permission');
                $this->db->where_in('guid', ['Kl6HAh88','tqF5f2eg','dKTKToU9','aYHSmV4i'])->delete('menu');

                echo " DONE!.<br/>";
        }

        // ---------------------------------------------------------------------
}