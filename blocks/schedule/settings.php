<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Section links block
 *
 * @package    block_section_links
 * @copyright  Jason Hardin
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

if ($ADMIN->fulltree) {

    $settings->add(new admin_setting_heading('weekortoday', "Настройки", ""));
    $settings->add(new admin_setting_configcheckbox('block_schedule_weekortoday', get_string('weekortoday', 'block_schedule'), "", 1));

    $settings->add(new admin_setting_heading('use_attendance', "Настройки", ""));
    $settings->add(new admin_setting_configcheckbox('block_schedule_use_attendance', get_string('use_attendance', 'block_schedule'), "", 1));

    $settings->add( new admin_setting_heading('block_schedule_heading','Подключение:',''));
    $settings->add(new admin_setting_configtext('block_schedule_url',
        "Базовый URL",
        '', '', PARAM_TEXT, 100));

    $settings->add(new admin_setting_configtext('block_schedule_path',
        "База",
        '', '', PARAM_TEXT, 100));

    $settings->add(new admin_setting_configtext('block_schedule_login',
        "Логин",
        '', '', PARAM_TEXT, 100));

    $settings->add(new admin_setting_configtext('block_schedule_password',
        "Пароль",
        '', '', PARAM_TEXT, 100));
}