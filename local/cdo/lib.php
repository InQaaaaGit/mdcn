<?php


function local_cdo_get_fontawesome_icon_map()
{
    return [
        'core:e/underline' => 'fa-ad',
        'local:i/export' => 'fa-user-o'
    ];
}

function local_cdo_extend_navigation(global_navigation $navigation)
{
  

}

function local_cdo_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options=array()) {
    // Check the contextlevel is as expected - if your plugin is a block, this becomes CONTEXT_BLOCK, etc.
 
    // Make sure the user is logged in and has access to the module (plugins that are not course modules should leave out the 'cm' part).
    require_login($course, true, $cm);

    // Check the relevant capabilities - these may vary depending on the filearea being accessed.
    /*if (!has_capability('mod/MYPLUGIN:view', $context)) {
        return false;
    }*/

    // Leave this line out if you set the itemid to null in make_pluginfile_url (set $itemid to 0 instead).
    $itemid = array_shift($args); // The first item in the $args array.

    // Use the itemid to retrieve any relevant data records and perform any security checks to see if the
    // user really does have access to the file in question.

    // Extract the filename / filepath from the $args array.
    $filename = array_pop($args); // The last item in the $args array.
    if (!$args) {
        $filepath = '/'; // $args is empty => the path is '/'
    } else {
        $filepath = '/'.implode('/', $args).'/'; // $args contains elements of the filepath
    }

    // Retrieve the file from the Files API.
    $fs = get_file_storage();
    $file = $fs->get_file($context->id, 'local_cdo', $filearea, $itemid, $filepath, $filename);
    if (!$file) {
        return false; // The file does not exist.
    }

    // We can now send the file back to the browser - in this case with a cache lifetime of 1 day and no filtering.
    send_stored_file($file, 86400, 0, $forcedownload, $options);
}

function check_required_integration()
{
    $cfg_cdo = get_config("local_cdo");
    if (
        empty($cfg_cdo->config_1c_login) ||
        empty($cfg_cdo->config_1c_password) ||
        empty($cfg_cdo->config_1c)
    ) {
        return false;
    }

    return true;
}
