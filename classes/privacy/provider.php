<?php
/**
 * Privacy provider for the instructor report plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

namespace report_instructorreport\privacy;

defined('MOODLE_INTERNAL') || die();

use core_privacy\local\request\plugin\provider as base_provider;

/**
 * Privacy provider for report_instructorreport.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */
class provider extends base_provider {

    /**
     * Get the list of areas in the plugin that contain user data.
     *
     * @return array
     */
    public static function get_contexts_for_userid(int $userid): array {
        // The instructor report plugin does not store new user data in its own tables.
        // It only aggregates existing data from other Moodle components.
        // Therefore, it does not have contexts specific to this plugin that hold user information.
        return [];
    }

    /**
     * Export all user data stored in the plugin for the given user and context.
     *
     * @param int $userid The user ID we are exporting data for.
     * @param string $contextlevel The context level for the export.
     * @param int $contextinstanceid The context instance ID for the export.
     * @param array $request Request data (not used).
     * @param eport_instructorreport	emp_exporter $exporter The exporter object.
     * @return bool
     */
    public static function export_userdata(int $userid, string $contextlevel, int $contextinstanceid, array $request, $exporter): bool {
        // As this plugin does not store explicit user data, there's nothing to export.
        // It merely reports on data that exists in other Moodle components.
        return true;
    }

    /**
     * Delete all user data stored in the plugin for the given user and context.
     *
     * @param int $userid The user ID we are deleting data for.
     * @param string $contextlevel The context level for the deletion.
     * @param int $contextinstanceid The context instance ID for the deletion.
     * @return bool
     */
    public static function delete_userdata(int $userid, string $contextlevel, int $contextinstanceid): bool {
        // No data stored by this plugin that needs deletion.
        return true;
    }

    /**
     * Delete all user data for the given user in the role of a data controller/admin.
     *
     * @param int $userid The user ID we are deleting data for.
     * @return array|bool
     */
    public static function delete_all_userdata_for_user(int $userid) {
        // This report plugin does not store any data for a user.
        return [];
    }

    /**
     * Get a list of components that the plugin is a data controller for.
     *
     * @return array
     */
    public static function get_other_components(): array {
        // This plugin is not a data controller for any other components.
        return [];
    }

    /**
     * Whether the plugin has any user data or not.
     *
     * @return bool
     */
    public static function has_userdata(): bool {
        // This plugin does not directly store user data.
        return false;
    }

    /**
     * Whether the plugin handles a user deletion request from the privacy API.
     *
     * @return bool
     */
    public static function can_delete_user_data(): bool {
        // This plugin does not store user data, so it doesn't need to handle deletion.
        return false;
    }

    /**
     * Get a list of external (non-core) plugins that the plugin integrates with.
     *
     * @return array
     */
    public static function get_external_plugins(): array {
        // This plugin does not integrate with any external plugins requiring specific privacy handling.
        return [];
    }
}
