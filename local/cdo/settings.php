<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {

    $settings = new admin_settingpage('local_cdo',
        get_string("title_settings", "local_cdo")
    );

    // Create
    $ADMIN->add('localplugins', $settings);

    // Add a setting field to the settings for this page
    $settings->add(new admin_setting_configtext(

        // This is the reference you will use to your configuration
            'local_cdo/config_1c',

            // This is the friendly title for the config, which will be displayed
            get_string("title_config", "local_cdo"),

            // This is helper text for this config field
            get_string("title_config_describe", "local_cdo"),

            // This is the default value
            '',

            // This is the type of Parameter this config is
            PARAM_TEXT

        )
    );
    $settings->add(new admin_setting_configtext(

        // This is the reference you will use to your configuration
            'local_cdo/config_1c_login',

            // This is the friendly title for the config, which will be displayed
            get_string("title_config_login", "local_cdo"),

            // This is helper text for this config field
            get_string("title_config_describe", "local_cdo"),

            // This is the default value
            '',

            // This is the type of Parameter this config is
            PARAM_TEXT

        )
    ); 
    $settings->add(new admin_setting_configpasswordunmask(

        // This is the reference you will use to your configuration
            'local_cdo/config_1c_password',

            // This is the friendly title for the config, which will be displayed
            get_string("title_config_password", "local_cdo"),

            // This is helper text for this config field
            get_string("title_config_describe", "local_cdo"),

            // This is the default value
            '',

            // This is the type of Parameter this config is
            PARAM_TEXT

        )
    );

}