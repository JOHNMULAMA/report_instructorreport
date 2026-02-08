# Instructor Performance Report (report_instructorreport)

## Overview

The Instructor Performance Report is a powerful Moodle plugin designed to provide comprehensive insights into instructor effectiveness and course management. It aggregates and displays key performance metrics, enabling administrators and instructors to monitor and improve the quality of teaching and learning experiences.

## Features

*   **Grading Turnaround Time**: Tracks the average time instructors take to grade submissions.
*   **Forum Response Times**: Measures the responsiveness of instructors in course forums.
*   **Course Update Frequency**: Monitors how often course content and activities are updated.
*   **Student Satisfaction Scores**: Integrates with existing survey tools to display aggregated student feedback.
*   **Comparative Benchmarks**: Offers a framework for comparing instructor performance against internal or external benchmarks (simulated for initial release).
*   **Filterable Reports**: Allows filtering data by specific courses or individual instructors.
*   **Admin Settings**: Configurable options for defining report parameters like time intervals for data collection.

## Installation

1.  **Download**: Obtain the plugin package (`report_instructorreport.zip`).
2.  **Unzip**: Extract the contents of the zip file.
3.  **Upload**: Place the extracted `instructorreport` folder into your Moodle's `report` directory (`moodle/report/`).
4.  **Navigate to Notifications**: Log in as a Moodle administrator and go to `Site administration > Notifications`. Moodle will detect the new plugin and prompt you to install it.
5.  **Follow On-Screen Instructions**: Complete the installation process by following the prompts.
6.  **Configure Settings**: After installation, navigate to `Site administration > Plugins > Reports > Instructor Performance Report` to configure plugin-specific settings.

## Configuration Guide

Access the plugin settings via `Site administration > Plugins > Reports > Instructor Performance Report`. The following settings are available:

*   **Grade Report Interval (days)**: Defines the number of days to look back when calculating grading turnaround times. (Default: 30 days)
*   **Forum Response Interval (days)**: Sets the period to consider when calculating average forum response times. (Default: 2 days)
*   **Satisfaction Survey Activity Module Type**: Specifies the Moodle activity module type used for collecting student satisfaction feedback (e.g., 'feedback', 'quiz'). (Default: 'feedback')
*   **Default Grade Limit (%)**: A percentage threshold used in certain performance calculations. (Default: 70%)

## Usage Examples

After installation and configuration, the report can be accessed by users with the `report/instructorreport:view` capability (managers, editing teachers, course creators) through the 'Reports' section in the Site Administration or via a direct link.

1.  **View All Instructors' Performance**: Navigate to the report. By default, it will show aggregated data across all instructors and courses.
2.  **Filter by Course**: Use the dropdown filter on the report page to select a specific course and see instructor performance within that course.
3.  **Filter by Instructor**: Use the dropdown filter to select a particular instructor and view their performance across assigned courses.

## Troubleshooting

*   **Report Not Appearing**: Ensure the plugin is correctly installed as per the installation steps and that you have the necessary `report/instructorreport:view` capability.
*   **No Data Displayed**: Check your filter settings. If no data is shown, it might be due to restrictive filters or a lack of activity in the selected courses/instructors. Also, verify the configured intervals in the plugin settings.
*   **Permission Errors**: If you cannot access the report, contact your Moodle administrator to ensure your role has the `report/instructorreport:view` capability granted.

## Screenshots/Demos

*(For a live demonstration, please contact the developer.)*

## Developer

**John Mulama**  
*Senior Software Engineer*  
Email: johnmulama001@gmail.com

## Credits

This plugin was professionally developed by John Mulama, Senior Software Engineer.  
For custom Moodle plugin development and consultation, contact: johnmulama001@gmail.com
