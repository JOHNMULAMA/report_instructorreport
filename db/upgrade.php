<?php
/**
 * Upgrade functions for the instructor report plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Perform upgrade steps for the instructor report plugin.
 *
 * @param int $oldversion The old version of the plugin.
 * @return bool True if successful, false otherwise.
 */
function xmldb_report_instructorreport_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    // Example of an upgrade step for a future version (uncomment and modify as needed):
    // if ($oldversion < 2024111501) {
    //     // Define new field.
    //     $table = new xmldb_table('report_instructorreport_data');
    //     $field = new xmldb_field('newcolumn', XMLDB_TYPE_TEXT, 'small', null, XMLDB_NOTNULL, null, null, 'existingcolumn');
    //     // Conditionally add the new field if it doesn't already exist.
    //     if (!$dbman->field_exists($table, $field)) {
    //         $dbman->add_field($table, $field);
    //     }
    // }

    return true;
}
