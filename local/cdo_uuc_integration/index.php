<?php
require_once('../../config.php');
//require_once('classes/integration/uuc.php');

//use GuzzleHttp\Exception\RequestException;
use local_cdo_uuc_integration\integration\uuc;
$client = new uuc();

$resp = $client->get('/uralhim_dev02/hs/CDO/uploadfile?guid_file=1a7ef84e-ff67-11eb-80c5-005056af3f4f');
#dump($client->getBody());
dump(json_decode($resp->getBody()->getContents()));
#http://176.118.219.86/uralhim_dev02/hs/CDO/uploadfile?guid_file=1a7ef84e-ff67-11eb-80c5-005056af3f4f
//dump($resp->getHeader('Content-Type'));
//dump($resp->getBody()->getContents());
echo 1;