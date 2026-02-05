# Site Course Dates (tool_sitedates)

A Moodle admin tool to bulk update course start dates based on semester designation.

## Description

This plugin allows site administrators to quickly set start dates for all courses in the Moodle site. It automatically categorizes courses into two groups:

- **Semester 1 & All Year courses**: All courses except those with "Sem 2" in the title
- **Semester 2 courses**: Courses containing "Sem 2" or "Semester 2" in the course full name

Default dates are automatically calculated as:
- **Semester 1**: Second Monday of August
- **Semester 2**: Second Monday of January

## Features

- Editable date fields with smart defaults
- Bulk updates all course start dates with one click
- Case-insensitive detection of Semester 2 courses
- Simple, user-friendly interface

## Installation

1. Download the plugin from the Moodle plugins directory or from GitHub
2. Extract the contents to `[moodledir]/admin/tool/sitedates`
3. Visit Site Administration → Notifications to complete the installation

## Usage

1. Navigate to: **Site Administration → Courses → Site Course Dates**
2. Review or adjust the semester start dates
3. Click "Update course dates" to apply changes to all courses
4. A success message will show how many courses were updated

## Requirements

- Moodle 4.5 or later
- Site administrator (moodle/site:config) capability

## License

This plugin is licensed under the GNU GPL v3 or later.

## Author

Brian Pool

## Links

- **Bug tracker**: [GitHub Issues](https://github.com/yourusername/moodle-tool_sitedates/issues)
- **Documentation**: This README
