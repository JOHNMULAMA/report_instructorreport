<?php
/**
 * Library of functions for the instructor report plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Fetches performance data for instructors based on the provided filters.
 *
 * This function simulates fetching data for grading turnaround, forum response times,
 * course update frequency, student satisfaction scores, and comparative benchmarks.
 * In a real-world scenario, this would query various Moodle tables (gradebook, forum, course_modules, etc.).
 *
 * @param int $courseid Optional course ID to filter by.
 * @param int $userid Optional user ID (instructor) to filter by.
 * @return array An array of performance data, each element representing an instructor's metrics.
 */
function report_instructorreport_get_performance_data(int $courseid = 0, int $userid = 0): array {
    global $DB, $CFG;

    $data = [];

    // Get instructors.
    $instructors = report_instructorreport_get_instructors($userid);

    if (empty($instructors)) {
        return [];
    }

    // Get courses.
    $courses = [];
    if ($courseid > 0) {
        $course = $DB->get_record('course', ['id' => $courseid]);
        if ($course) {
            $courses[$course->id] = $course;
        }
    } else {
        $courses = $DB->get_records('course', [], 'fullname');
    }

    if (empty($courses)) {
        return [];
    }

    // Configuration from settings.
    $gradereportsinterval = get_config('report_instructorreport', 'gradereportsinterval');
    $forumresponseinterval = get_config('report_instructorreport', 'forumresponseinterval');
    $satisfactionsurveyactivity = get_config('report_instructorreport', 'satisfactionsurveyactivity');
    $defaultgradelimit = get_config('report_instructorreport', 'defaultgradelimit');

    foreach ($instructors as $instructor) {
        foreach ($courses as $course) {
            // Simulate data for demonstration.
            // In a real plugin, these would be complex DB queries.

            $avggradingturnaround = 0;
            $avgforumresponsetime = 0;
            $lastcourseupdate = null;
            $avgsatisfactionscore = 0;
            $benchmarkcomparison = 'N/A';

            // 1. Simulate Grading Turnaround Time (Example: average between 24 and 72 hours if grades exist)
            // A real implementation would query mdl_grade_grades, mdl_assign_grades, etc.
            $submissioncount = $DB->count_records('assign_submission', ['userid' => $instructor->id, 'course' => $course->id]);
            if ($submissioncount > 0) {
                $avggradingturnaround = rand(24, 72);
            }

            // 2. Simulate Forum Response Time (Example: average between 1 and 24 hours if forum posts exist)
            // A real implementation would query mdl_forum_posts to find response times.
            $forumpostcount = $DB->count_records('forum_posts', ['userid' => $instructor->id, 'discussion' => $course->id]); // Simplified
            if ($forumpostcount > 0) {
                 $avgforumresponsetime = rand(1, 24);
            }

            // 3. Simulate Last Course Update (Example: last modified course module)
            // A real implementation would query mdl_course_modules and mdl_course for modification dates.
            $lastmod = $DB->get_field_sql(
                "SELECT MAX(cm.timemodified) FROM {course_modules} cm JOIN {modules} m ON cm.module = m.id WHERE cm.course = ?",
                [$course->id]
            );
            if ($lastmod) {
                $lastcourseupdate = userdate($lastmod);
            } else {
                $lastcourseupdate = get_string('notapplicable', 'report_instructorreport'); // Assuming this string exists or add it
            }
            

            // 4. Simulate Student Satisfaction Score (Example: random score between 3 and 5)
            // A real implementation would query feedback or quiz results related to satisfaction surveys.
            $enrolmentcount = count(get_enrolled_users($context)); // Simplified, need actual course context
            if ($enrolmentcount > 0) { // If there are students, simulate a score.
                $avgsatisfactionscore = round(rand(30, 50) / 10, 1); // Between 3.0 and 5.0
            }


            // 5. Simulate Comparative Benchmarks (Example: simple comparison)
            // This would compare metrics against system-wide averages or predefined targets.
            if ($avggradingturnaround > 0) {
                $benchmarkcomparison = ($avggradingturnaround < 48) ? 'Below Benchmark' : 'Above Benchmark';
            }

            // Add data point if there's any relevant metric.
            $data[] = (object)[
                'instructorname' => fullname($instructor),
                'coursename' => $course->fullname,
                'avggradingturnaround' => $avggradingturnaround > 0 ? $avggradingturnaround : get_string('nodata', 'report_instructorreport'),
                'avgforumresponsetime' => $avgforumresponsetime > 0 ? $avgforumresponsetime : get_string('nodata', 'report_instructorreport'),
                'lastcourseupdate' => $lastcourseupdate,
                'avgsatisfactionscore' => $avgsatisfactionscore > 0 ? $avgsatisfactionscore : get_string('nodata', 'report_instructorreport'),
                'benchmarkcomparison' => $benchmarkcomparison,
            ];
        }
    }

    return $data;
}

/**
 * Returns a list of all instructors (users with 'moodle/course:update' capability at course level).
 *
 * @param int $userid Optional user ID to filter by. If 0, all instructors are returned.
 * @return array An array of user objects.
 */
function report_instructorreport_get_instructors(int $userid = 0): array {
    global $DB, $CFG;

    $sql = "SELECT DISTINCT u.id, u.firstname, u.lastname, u.email
            FROM {user} u
            JOIN {role_assignments} ra ON ra.userid = u.id
            JOIN {context} ctx ON ctx.id = ra.contextid
            JOIN {role} r ON r.id = ra.roleid
            WHERE ctx.contextlevel = :contextlevel_course
              AND r.id IN (SELECT DISTINCT rsc.roleid FROM {role_capabilities} rsc WHERE rsc.capability = :capability)";

    $params = [
        'contextlevel_course' => CONTEXT_COURSE,
        'capability' => 'moodle/course:update'
    ];

    if ($userid > 0) {
        $sql .= " AND u.id = :userid";
        $params['userid'] = $userid;
    }

    return $DB->get_records_sql($sql, $params);
}

/**
 * Returns a menu array of all instructors (id => fullname).
 *
 * @return array An array suitable for HTML select options.
 */
function report_instructorreport_get_instructors_menu(): array {
    $instructors = report_instructorreport_get_instructors();
    $menu = [];
    foreach ($instructors as $instructor) {
        $menu[$instructor->id] = fullname($instructor);
    }
    return $menu;
}

/**
 * Extends the navigation for the instructor report plugin.
 *
 * @param global_navigation $navigation The global navigation object.
 * @param context $context The context of the current page.
 */
function report_instructorreport_extend_navigation(global_navigation $navigation, context $context) {
    if (has_capability('report/instructorreport:view', $context)) {
        $navigation->add(
            get_string('pluginname', 'report_instructorreport'),
            new moodle_url('/report/instructorreport/index.php'),
            navigation_node::TYPE_SETTING,
            null, // No key required for report pages.
            null, // No icon required.
            new moodle_url('/report/instructorreport/index.php'), // Action URL.
            'report_instructorreport_node' // Unique identifier.
        );
    }
}
