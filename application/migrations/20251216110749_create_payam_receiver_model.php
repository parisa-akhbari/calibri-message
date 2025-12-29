<?php defined('BASEPATH') or exit('No direct script access allowed');

class Migration_create_payam_receiver_model extends CI_Migration
{

        public function up()
        {
                echo "UPING 20251216110749 ,";

                $table_name = "payam_receiver";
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

                    `payam_id` INT(11) NOT NULL,
                    `receiver_id` INT(11) NOT NULL,
                    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
                    `read_at` DATETIME NULL,
                    `is_deleted` TINYINT(1) NOT NULL DEFAULT 0,
    
                    PRIMARY KEY (`" . $pk_name . "`),
                     /* ====== Foreign Keys ====== */
                    CONSTRAINT `fk_payam_receiver_payam`
                        FOREIGN KEY (`payam_id`)
                        REFERENCES `payam`(`id`)
                        ON DELETE CASCADE
                        ON UPDATE CASCADE,

                    CONSTRAINT `fk_payam_receiver_user`
                        FOREIGN KEY (`receiver_id`)
                        REFERENCES `user`(`idu`)
                        ON DELETE CASCADE
                        ON UPDATE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;";
                $this->db->query($query);

                echo " DONE!.<br/>";
        }

        // ---------------------------------------------------------------------

        public function down()
        {
                echo "DOWNING 20251216110749 ,";
                $table_name = "payam_receiver";
                if ($this->db->table_exists($table_name)) {
                        $this->dbforge->drop_table($table_name);
                }
                echo " DONE!.<br/>";
        }

        // ---------------------------------------------------------------------
}