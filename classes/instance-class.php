<?php

// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Block Bonito
 *
 * @package    block_bonito
 * @copyright  Instituto Metropole Digital
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(dirname(__FILE__) . "/output/rendered.php");

class Instance extends Renderer{

    /**
     * Descrição
     * 
     * @param null
     * @return array
     */
    function get_courses()
    {
        global $DB;
        $sql = "SELECT * FROM mdl_course WHERE fullname ILIKE '%Sala da Monitoria%'";
        return $DB->get_records_sql($sql);
    }

    /**
     * Descrição
     * 
     * @param null
     * @return int
     */
    function get_current_semester()
    {
        global $DB;
        $sql = "SELECT timestart FROM mdl_block_genome_periodo WHERE shortname ILIKE '#S01' ORDER BY timestart DESC LIMIT 1";
        print_r($DB->get_record_sql($sql));

        $object = new stdClass(); 
        $object->timestart = 1548644400;

        return $object;
    }

    /**
     * Descrição
     * 
     * @param null
     * @return int
     */
    function get_users_in_course($course){
        global $DB;
        $sql = "SELECT u.id, u.firstname || ' ' || u.lastname as username, u.email, u.username as identified FROM mdl_context ctx
                    JOIN mdl_role_assignments ra    ON ra.contextid = ctx.id
                    JOIN mdl_course c               ON ctx.instanceid = c.id
                    JOIN mdl_user u                 ON ra.userid = u.id
                WHERE contextlevel = 50 AND ra.roleid = 16 AND c.id = {$course}";
        return $DB->get_records_sql($sql);
    }

    /**
     * Descrição
     * 
     * @param null
     * @return int
     */
    function get_access_chat_users($course, $start, $finish)
    {
        global $DB;
        $sql = "SELECT cm.*, u.firstname || ' ' || u.lastname as username, u.email FROM mdl_chat_messages cm JOIN mdl_user u ON u.id = cm.userid JOIN mdl_chat c ON cm.chatid = c.id WHERE userid IN (  
            SELECT u.id FROM mdl_context ctx
            JOIN mdl_role_assignments ra    ON ra.contextid = ctx.id
            JOIN mdl_course c               ON ctx.instanceid = c.id
            JOIN mdl_user u                 ON ra.userid = u.id
            WHERE contextlevel = 50 AND ra.roleid = 16 AND c.id = {$course}
        ) AND timestamp BETWEEN {$start} AND {$finish} AND c.course = {$course} ORDER BY userid, timestamp ASC";
        return $DB->get_records_sql($sql);
    }

    /**
     * Descrição
     * 
     * @param null
     * @return int
     */
    function get_access_chat_by_user($course, $start, $finish, $userid)
    {
        global $DB;
        $sql = "SELECT cm.*, u.firstname || ' ' || u.lastname as username, u.email FROM mdl_chat_messages cm JOIN mdl_user u ON u.id = cm.userid JOIN mdl_chat c ON cm.chatid = c.id WHERE userid = $userid AND timestamp BETWEEN {$start} AND {$finish} AND c.course = {$course} ORDER BY userid, timestamp ASC";
        return $DB->get_records_sql($sql);
    }   

}