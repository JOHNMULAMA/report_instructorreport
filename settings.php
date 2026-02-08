<?php
/**
 * Admin settings for the instructor report plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {

    // Group for general settings.
    $settings->add(new admin_setting_heading(
        'report_instructorreport_general_settings',
        get_string('pluginname', 'report_instructorreport'),
        get_string('reportdescription', 'report_instructorreport')
    ));

    // Setting for grade report interval.
    $settings->add(new admin_setting_configtext(
        'report_instructorreport/gradereportsinterval',
        get_string('gradereportsinterval', 'report_instructorreport'),
        get_string('gradereportsinterval_desc', 'report_instructorreport'),
        30, // Default value: 30 days
        PARAM_INT,
        60 // Size for the text input
    ));

    // Setting for forum response interval.
    $settings->add(new admin_setting_configtext(
        'report_instructorreport/forumresponseinterval',
        get_string('forumresponseinterval', 'report_instructorreport'),
        get_string('forumresponseinterval_desc', 'report_instructorreport'),
        2, // Default value: 2 days
        PARAM_INT,
        60
    ));

    // Setting for satisfaction survey activity type.
    $settings->add(new admin_setting_configtext(
        'report_instructorreport/satisfactionsurveyactivity',
        get_string('satisfactionsurveyactivity', 'report_instructorreport'),
        get_string('satisfactionsurveyactivity_desc', 'report_instructorreport'),
        'feedback', // Default value: 'feedback' module
        PARAM_PLUGIN
    ));

    // Setting for default grade limit.
    $settings->add(new admin_setting_configtext(
        'report_instructorreport/defaultgradelimit',
        get_string('defaultgradelimit', 'report_instructorreport'),
        get_string('defaultgradelimit_desc', 'report_instructorreport'),
        70, // Default value: 70%
        PARAM_INT
    ));
}
