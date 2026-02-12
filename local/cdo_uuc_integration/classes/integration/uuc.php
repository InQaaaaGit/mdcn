<?php

namespace local_cdo_uuc_integration\integration;
require $_SERVER['DOCUMENT_ROOT'] . '/local/cdo_uuc_integration/composer/vendor/autoload.php';

use GuzzleHttp\Client;

class uuc extends Client
{
    public function __construct($config = [])
    {
        global $CFG;
        # var_dump($CFG->cdo_uuc_integration_url);
        if (empty($config)) {
            parent::__construct([
                'base_uri' => $CFG->cdo_uuc_integration_url,
                'auth' => [$CFG->cdo_uuc_integration_login, $CFG->cdo_uuc_integration_password],
                'defaults' => [
                    'headers' => ['Content-type' => 'application/json'],
                ]
            ]);
        } else {

            parent::__construct($config);
        }

    }
}