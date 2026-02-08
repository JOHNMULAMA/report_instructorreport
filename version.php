<?php
/**
 * Version information for the instructor report plugin.
 *
 * @package    report_instructorreport
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'report_instructorreport';
$plugin->version = 2024111500;  // YYYYMMDDXX format - 15th November 2024
$plugin->requires = 2023042400; // Moodle 4.5 minimum version
$plugin->maturity = MATURITY_STABLE;
$plugin->release = 'v1.0.0';
$plugin->dependencies = [];
$plugin->author = 'John Mulama - Senior Software Engineer';
$plugin->author_email = 'johnmulama001@gmail.com';
$plugin->supported = [
    'moodle' => '4.5'
];
