<?php
defined('MOODLE_INTERNAL') || die;


//if ($ADMIN->fulltree) {
//    $settings->add(new admin_setting_configtext('local_cdo_uuc_integration\cdo_uuc_integration',
//        "Подключение к 1С:УУЦ" ,
//        123, '',PARAM_TEXT, 10));
//}

//if ($ADMIN->fulltree) {
    if ($hassiteconfig) {
        $settings = new admin_settingpage('local_cdo_uuc_integration', get_string('pluginname', 'local_cdo_uuc_integration'));
        $ADMIN->add('localplugins', $settings);
        $settings->add( new admin_setting_heading('cdo_uuc_integration_heading','Подключение к 1С:УУЦ',''));
        $settings->add(new admin_setting_configtext('cdo_uuc_integration_url',
            "Базовый URL",
            '', '', PARAM_TEXT, 100));

        $settings->add(new admin_setting_configtext('cdo_uuc_integration_path',
            "База",
            '', '', PARAM_TEXT, 100));

        $settings->add(new admin_setting_configtext('cdo_uuc_integration_login',
            "Логин",
            '', '', PARAM_TEXT, 100));

        $settings->add(new admin_setting_configtext('cdo_uuc_integration_password',
            "Пароль",
            '', '', PARAM_TEXT, 100));
    }
//}