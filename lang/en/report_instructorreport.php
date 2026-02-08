<?php
/**
 * Language strings for the instructor report plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

$string['pluginname'] = 'Instructor Performance Report';
$string['instructorreport:view'] = 'View Instructor Performance Report';
$string['instructorreport:manage'] = 'Manage Instructor Performance Report settings';
$string['pluginadministration'] = 'Instructor Report Administration';

// Report titles and descriptions.
$string['reportdescription'] = 'Provides comprehensive performance metrics for instructors, including grading turnaround, forum response times, course update frequency, and student satisfaction.';
$string['gradingturnaround'] = 'Grading Turnaround Time';
$string['forumresponsetime'] = 'Forum Response Time';
$string['courseupdatefrequency'] = 'Course Update Frequency';
$string['studentsatisfaction'] = 'Student Satisfaction Score';
$string['comparativebenchmarks'] = 'Comparative Benchmarks';

// Filter options.
$string['filteroptions'] = 'Report Filter Options';
$string['selectcourse'] = 'Select Course';
$string['allcourses'] = 'All Courses';
$string['selectinstructor'] = 'Select Instructor';
$string['allinstructors'] = 'All Instructors';
$string['applyfilters'] = 'Apply Filters';
$string['nodatatodisplay'] = 'No instructor performance data to display based on selected filters.';

// Table headers.
$string['instructorname'] = 'Instructor Name';
$string['coursename'] = 'Course Name';
$string['avggradingturnaround'] = 'Avg. Grading Turnaround (hours)';
$string['avgforumresponsetime'] = 'Avg. Forum Response (hours)';
$string['lastcourseupdate'] = 'Last Course Update';
$string['avgsatisfactionscore'] = 'Avg. Satisfaction Score (1-5)';
$string['benchmarkcomparison'] = 'Benchmark Comparison';

// Settings.
$string['gradereportsinterval'] = 'Grade Report Interval (days)';
$string['gradereportsinterval_desc'] = 'The number of days to look back for grade report data.';
$string['forumresponseinterval'] = 'Forum Response Interval (days)';
$string['forumresponseinterval_desc'] = 'The number of days to look back for forum post response times.';
$string['satisfactionsurveyactivity'] = 'Satisfaction Survey Activity Module Type';
$string['satisfactionsurveyactivity_desc'] = 'Specify the activity module type used for satisfaction surveys (e.g., feedback, quiz).';
$string['defaultgradelimit'] = 'Default Grade Limit (%)';
$string['defaultgradelimit_desc'] = 'The default grade percentage considered for performance metrics. Set between 0 and 100.';

// Developer information.
$string['developer'] = 'Developed by John Mulama - Senior Software Engineer';
$string['developer_email'] = 'johnmulama001@gmail.com';
