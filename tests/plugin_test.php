<?php
/**
 * PHPUnit tests for the instructor report plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

require_once(dirname(dirname(__FILE__)) . '/lib.php');

/**
 * Test class for report_instructorreport plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */
class report_instructorreport_test extends advanced_testcase {

    /**
     * Set up for the tests.
     */
    public function setUp(): void {
        $this->resetAfterTest(true);
    }

    /**
     * Test that instructor data can be retrieved.
     */
    public function test_get_instructors() {
        global $DB;

        // Create a test user and assign a teacher role in a course context.
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $teacherrole = $this->getDataGenerator()->get_role_by_archetype('editingteacher');
        $coursecontext = context_course::instance($course->id);
        $this->getDataGenerator()->create_role_assignment($teacherrole->id, $user->id, $coursecontext->id);

        // Call the function under test.
        $instructors = report_instructorreport_get_instructors();

        // Assertions.
        $this->assertIsArray($instructors);
        $this->assertNotEmpty($instructors);

        $found = false;
        foreach ($instructors as $instructor) {
            if ($instructor->id == $user->id) {
                $found = true;
                break;
            }
        }
        $this->assertTrue($found, 'The created instructor should be in the list.');

        // Test filtering by user ID
        $singleInstructor = report_instructorreport_get_instructors($user->id);
        $this->assertCount(1, $singleInstructor);
        $this->assertEquals($user->id, reset($singleInstructor)->id);

        // Test for a non-existent user.
        $noInstructor = report_instructorreport_get_instructors(99999);
        $this->assertEmpty($noInstructor);
    }

    /**
     * Test that instructor performance data can be retrieved (simulated).
     */
    public function test_get_performance_data() {
        global $DB;

        // Create test data (user, course, etc.) as needed for the simulation.
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();

        // Assign teacher role to the user in the course context.
        $teacherrole = $this->getDataGenerator()->get_role_by_archetype('editingteacher');
        $coursecontext = context_course::instance($course->id);
        $this->getDataGenerator()->create_role_assignment($teacherrole->id, $user->id, $coursecontext->id);

        // Simulate some course modules for last activity.
        $modulegenerator = $this->getDataGenerator()->get_component('core_course_module');
        $modulegenerator->create_course_module('assign', $course->id);
        $modulegenerator->create_course_module('forum', $course->id);

        // Set some dummy config values for the report to function.
        set_config('gradereportsinterval', 30, 'report_instructorreport');
        set_config('forumresponseinterval', 2, 'report_instructorreport');
        set_config('satisfactionsurveyactivity', 'feedback', 'report_instructorreport');
        set_config('defaultgradelimit', 70, 'report_instructorreport');

        // Call the function under test without filters.
        $reportdata = report_instructorreport_get_performance_data();

        $this->assertIsArray($reportdata);
        $this->assertNotEmpty($reportdata, 'Report data should not be empty with test data.');

        // Check structure of first item.
        $firstitem = reset($reportdata);
        $this->assertObjectHasProperty('instructorname', $firstitem);
        $this->assertObjectHasProperty('coursename', $firstitem);
        $this->assertObjectHasProperty('avggradingturnaround', $firstitem);
        $this->assertObjectHasProperty('avgforumresponsetime', $firstitem);
        $this->assertObjectHasProperty('lastcourseupdate', $firstitem);
        $this->assertObjectHasProperty('avgsatisfactionscore', $firstitem);
        $this->assertObjectHasProperty('benchmarkcomparison', $firstitem);

        // Test with course filter.
        $reportdatafilteredbycourse = report_instructorreport_get_performance_data($course->id);
        $this->assertIsArray($reportdatafilteredbycourse);
        // We expect data for the user in this specific course.
        $this->assertNotEmpty($reportdatafilteredbycourse);
        $this->assertEquals($course->fullname, reset($reportdatafilteredbycourse)->coursename);

        // Test with user filter.
        $reportdatafilteredbyuser = report_instructorreport_get_performance_data(0, $user->id);
        $this->assertIsArray($reportdatafilteredbyuser);
        $this->assertNotEmpty($reportdatafilteredbyuser);
        $this->assertEquals(fullname($user), reset($reportdatafilteredbyuser)->instructorname);

        // Test with both filters.
        $reportdatafiltered = report_instructorreport_get_performance_data($course->id, $user->id);
        $this->assertIsArray($reportdatafiltered);
        $this->assertNotEmpty($reportdatafiltered);
        $this->assertEquals(fullname($user), reset($reportdatafiltered)->instructorname);
        $this->assertEquals($course->fullname, reset($reportdatafiltered)->coursename);

        // Test with no data (e.g., non-existent user/course).
        $reportdatanodata = report_instructorreport_get_performance_data(9999, 9999);
        $this->assertEmpty($reportdatanodata);
    }

    /**
     * Test administrator settings save correctly.
     */
    public function test_admin_settings() {
        global $CFG, $DB;

        $settings = [
            'gradereportsinterval' => 45,
            'forumresponseinterval' => 3,
            'satisfactionsurveyactivity' => 'quiz',
            'defaultgradelimit' => 80,
        ];

        foreach ($settings as $name => $value) {
            set_config($name, $value, 'report_instructorreport');
        }

        $this->assertEquals(45, get_config('report_instructorreport', 'gradereportsinterval'));
        $this->assertEquals(3, get_config('report_instructorreport', 'forumresponseinterval'));
        $this->assertEquals('quiz', get_config('report_instructorreport', 'satisfactionsurveyactivity'));
        $this->assertEquals(80, get_config('report_instructorreport', 'defaultgradelimit'));

    }
}
