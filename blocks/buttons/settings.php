<?php
defined('MOODLE_INTERNAL') || die;


if ($ADMIN->fulltree) {

    $settings->add(new admin_setting_heading('debts_parts', "Управление разделом Задолженности", ""));
    $settings->add(new admin_setting_configcheckbox('block_buttons_debts_academic_visilbe', get_string('visibile', 'block_buttons'). " академических долгов", "", 0));
    $settings->add(new admin_setting_configcheckbox('block_buttons_debts_finance_visilbe', get_string('visibile', 'block_buttons') . " финансовых долгов", "", 0));
    $settings->add(new admin_setting_configcheckbox('block_buttons_debts_library_visilbe', get_string('visibile', 'block_buttons') . " библиотечных долгов", "", 0));

    $settings->add(new admin_setting_heading('uright', "ЭБС Юрайт", "Требуется получить у поставщика:"));
    $settings->add(new admin_setting_configtext('block_buttons_uright_token', get_string('uright_token', 'block_buttons'), "", ""));
    $settings->add(new admin_setting_configtext('block_buttons_uright_pid', get_string('uright_pid', 'block_buttons'), "", ""));
    $settings->add(
        new admin_setting_configcheckbox('block_buttons_uright_visible', get_string('visibile', 'block_buttons'),
            "", 1));
    $settings->add(new admin_setting_configcolourpicker('block_buttons_uright_color', "color", "", "#fff"), "","");

    $settings->add(new admin_setting_heading('lan', "ЭБС ЛАНЬ", "Требуется получить у поставщика:"));
    $settings->add(new admin_setting_configtext('block_buttons_lan_token', get_string('lan_token', 'block_buttons'), "", ""));
    $settings->add(new admin_setting_configcheckbox('block_buttons_lan_visible', get_string('visibile', 'block_buttons'), "", 1));

    $settings->add(new admin_setting_heading('iprbooks', "ЭБС IPRBooks", "Требуется получить у поставщика:"));
    $settings->add(new admin_setting_configtext('block_buttons_IPR_token', get_string('IPR_token', 'block_buttons'), "", ""));
    $settings->add(new admin_setting_configtext('block_buttons_IPR_domain', get_string('IPR_domain', 'block_buttons'), "", ""));
    $settings->add(new admin_setting_configcheckbox('block_buttons_IPR_visible', get_string('visibile', 'block_buttons'), "", 1));

    $settings->add(new admin_setting_heading('znanium', "ЭБС Znanium", "Требуется получить у поставщика:"));
    $settings->add(new admin_setting_configtext('block_buttons_Znanium_token', get_string('Znanium_token', 'block_buttons'), "", ""));
    $settings->add(new admin_setting_configtext('block_buttons_Znanium_domain', get_string('Znanium_domain', 'block_buttons'), "", ""));
    $settings->add(new admin_setting_configcheckbox('block_buttons_Znanium_visible', get_string('visibile', 'block_buttons'), "", 1));

    $settings->add(new admin_setting_heading('consultingstudent', "ЭБС КОНСУЛЬТАНТ СТУДЕНТА", ""));
    $settings->add(new admin_setting_configtext('block_buttons_consultingstudent_org', get_string('org', 'block_buttons'), "", ""));
    $settings->add(new admin_setting_configtext('block_buttons_consultingstudent_agr', get_string('agr', 'block_buttons'), "", ""));
    $settings->add(new admin_setting_configcheckbox('block_buttons_consultingstudent_visible', get_string('visibile', 'block_buttons'), "", 1));

    $settings->add(new admin_setting_heading('biblioclub', "ЭБС Университетская библиотека", ""));
    $settings->add(new admin_setting_configcheckbox('block_buttons_biblioclub_visible', get_string('visibile', 'block_buttons'), "", 1));
    $settings->add(new admin_setting_configtext('block_buttons_biblioclub_domain', get_string('biblioclub_domain', 'block_buttons'), "", ""));
    $settings->add(new admin_setting_configtext('block_buttons_biblioclub_secret_key', get_string('biblioclub_secret_key', 'block_buttons'), "", ""));

}


