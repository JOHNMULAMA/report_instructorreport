<?php
/**
 * Main display file for the instructor report plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

require_once('../../config.php');
require_once($CFG->dirroot . '/report/instructorreport/lib.php');
require_once($CFG->libdir . '/adminlib.php');


// Require login and capability to view the report.
require_login();
$context = context_system::instance();
require_capability('report/instructorreport:view', $context);

// Get display parameters
$courseid = optional_param('courseid', 0, PARAM_INT);
$userid = optional_param('userid', 0, PARAM_INT);
$action = optional_param('action', '', PARAM_ALPHANUMEXT);

// Set up the page.
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/report/instructorreport/index.php', ['courseid' => $courseid, 'userid' => $userid]));
$PAGE->set_title(get_string('pluginname', 'report_instructorreport'));
$PAGE->set_heading(get_string('pluginname', 'report_instructorreport'));
$PAGE->add_body_class('dir-rtl'); // Example body class, adjust as needed

// Navigation.
$PAGE->navbar->add(get_string('pluginname', 'report_instructorreport'), new moodle_url('/report/instructorreport/index.php'));

// Output header.
echo $OUTPUT->header();

// Display filtering options.
echo html_writer::start_div('instructorreport-filter-area my-3'); // Add margin utility class
echo '<h3 class="text-center">' . s(get_string('filteroptions', 'report_instructorreport')) . '</h3>'; // Centered heading
echo report_instructorreport_display_filter_form($courseid, $userid);
echo html_writer::end_div();

// Fetch and display the report data based on filters.
$reportdata = report_instructorreport_get_performance_data($courseid, $userid);

// Check if data is empty and display a message.
if (empty($reportdata)) {
    echo html_writer::start_div('alert alert-info text-center'); // Bootstrap alert for info and centered text
    echo s(get_string('nodatatodisplay', 'report_instructorreport'));
    echo html_writer::end_div();
} else {
    // Output the report using a renderer.
    /** @var \report_instructorreport\output\renderer $output */
    $output = $PAGE->get_renderer('report_instructorreport');
    echo $output->render_report_page($reportdata);
}

// Output footer.
echo $OUTPUT->footer();


/**
 * Displays the filter form for the instructor report.
 *
 * @param int $currentcourseid The current course ID selected.
 * @param int $currentuserid The current user ID selected.
 * @return string The HTML for the filter form.
 * @throws coding_exception
 */
function report_instructorreport_display_filter_form(int $currentcourseid = 0, int $currentuserid = 0): string {
    global $CFG, $DB, $OUTPUT;

    $formurl = new moodle_url('/report/instructorreport/index.php');
    $formhtml = html_writer::start_form($formurl, 'get', ['class' => 'm-3 p-3 border rounded shadow-sm bg-light']); // Nice form styling

    // Course selection.
    $formhtml .= html_writer::start_div('form-group mb-3');
    $formhtml .= html_writer::label(s(get_string('selectcourse', 'report_instructorreport')), 'courseid');
    $courses = $DB->get_records_menu('course', [], 'fullname', 'id, fullname');
    $options = [0 => get_string('allcourses', 'report_instructorreport')] + $courses;
    $formhtml .= html_writer::select($options, 'courseid', $currentcourseid, ['class' => 'form-control']);
    $formhtml .= html_writer::end_div();

    // User selection (admin/manager can select users, others see their own).
    $formhtml .= html_writer::start_div('form-group mb-3');
    $formhtml .= html_writer::label(s(get_string('selectinstructor', 'report_instructorreport')), 'userid');
    $instructors = report_instructorreport_get_instructors_menu(); // From lib.php
    $useroptions = [0 => get_string('allinstructors', 'report_instructorreport')] + $instructors;
    $formhtml .= html_writer::select($useroptions, 'userid', $currentuserid, ['class' => 'form-control']);
    $formhtml .= html_writer::end_div();

    // Submit button.
    $formhtml .= html_writer::start_div('d-grid'); // Bootstrap utility for full-width button
    $formhtml .= html_writer::empty_tag('input', ['type' => 'submit', 'value' => s(get_string('applyfilters', 'report_instructorreport')), 'class' => 'btn btn-primary mt-3']);
    $formhtml .= html_writer::end_div();

    $formhtml .= html_writer::end_form();

    return $formhtml;
}
