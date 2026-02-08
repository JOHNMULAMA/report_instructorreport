<?php
/**
 * Renderer for the instructor report plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

namespace report_instructorreport\output;

defined('MOODLE_INTERNAL') || die();

use plugin_renderer_base;
use stdClass;

/**
 * Renderer for the instructor report.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */
class renderer extends plugin_renderer_base {

    /**
     * Renders the main report page content.
     *
     * @param array $reportdata The data to be displayed in the report.
     * @return string The HTML for the report data.
     */
    public function render_report_page(array $reportdata): string {
        // Example: Pass data to a Mustache template.
        $data = new stdClass();
        $data->reportdata = $reportdata;
        $data->strings = [
            'instructorname' => get_string('instructorname', 'report_instructorreport'),
            'coursename' => get_string('coursename', 'report_instructorreport'),
            'avggradingturnaround' => get_string('avggradingturnaround', 'report_instructorreport'),
            'avgforumresponsetime' => get_string('avgforumresponsetime', 'report_instructorreport'),
            'lastcourseupdate' => get_string('lastcourseupdate', 'report_instructorreport'),
            'avgsatisfactionscore' => get_string('avgsatisfactionscore', 'report_instructorreport'),
            'benchmarkcomparison' => get_string('benchmarkcomparison', 'report_instructorreport'),
        ];
        return $this->render_from_template('report_instructorreport/report_table', $data);
    }

    /**
     * Renders a basic activity link, useful for displaying course activities.
     *
     * @param stdClass $activity The activity object.
     * @param string $text The display text for the link.
     * @return string The HTML for the activity link.
     */
    public function render_activity_link(stdClass $activity, string $text): string {
        $url = new \moodle_url('/mod/' . $activity->modname . '/view.php', ['id' => $activity->cmid]);
        return \html_writer::link($url, s($text));
    }
}
