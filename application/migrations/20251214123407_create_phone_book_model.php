<?php defined('BASEPATH') or exit('No direct script access allowed');

class Migration_create_phone_book_model extends CI_Migration
{

        public function up()
        {
                echo "UPING 20251214123407 ,";

                $table_name = "phone_book";
                $pk_name = "id";

                $query = "CREATE TABLE IF NOT EXISTS `" . $table_name . "` (
                    `" . $pk_name . "` int(11) NOT NULL AUTO_INCREMENT,
                    `guid` varchar(16) NOT NULL,
                    `datetime` datetime NOT NULL,
                    `id_user` int(11) NOT NULL,
                    `datetime_modify` datetime NOT NULL,
                    `id_user_modify` int(11) NOT NULL,
                    `deleted` tinyint(1) NOT NULL,
                    `is_history` tinyint(1) NOT NULL,
                    `history_parent_guid` varchar(16) NOT NULL,
                    `first_name` varchar(255) NOT NULL,
                    `last_name` varchar(255) NOT NULL,
                    `mobile` varchar(20) NOT NULL,
                    `is_public` tinyint(1) NOT NULL DEFAULT 1,
                    PRIMARY KEY (`" . $pk_name . "`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;";
                $this->db->query($query);

                echo " DONE!.<br/>";
        }

        // ---------------------------------------------------------------------

        public function down()
        {
                echo "DOWNING 20251214123407 ,";
                $table_name = "phone_book";
                if ($this->db->table_exists($table_name)) {
                        $this->dbforge->drop_table($table_name);
                }
                echo " DONE!.<br/>";
        }

        // ---------------------------------------------------------------------
}