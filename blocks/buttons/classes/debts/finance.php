<?php
namespace block_buttons\debts;

defined('MOODLE_INTERNAL') || die();
require_once($CFG->dirroot . '/blocks/schedule/lib_integration.php');

use integration_1c_general; 

class finance {
    /** Get list of contract indebtedness for given gradebook 
     * 
     * @param string $gb Grade book number
     * @return array|null
    */
    public static function getFinanceDebts(string $gb): ?array
    {
        $integr = new integration_1c_general(
            '/GetPaymentSchedule', 'InformationOnContracts'
        );

        $res = $integr->send_to_1c([
            'NumberTrainingBook' => $gb,
            'debt'               => '1',
        ]);

        //$contracts = json_decode($res, true);
        $contracts = $res;
        if(
            is_array($contracts) &&
            isset($contracts[0])
        ) {
            $contracts = (array)$contracts[0];
        }

        if(
            !is_array($contracts) ||
            !isset($contracts['contracts']) ||
            !is_array($contracts['contracts']) ||
            !isset($contracts['indebtedness']) ||
            (int)$contracts['indebtedness'] == 0
        ) {
            return null;
        }

        $contract = (array)array_values($contracts['contracts'])[0];
        if(!isset($contract['MainContractNumber'])) {
            return null; 
        }

        $res = [
            'contract_number' => $contract['MainContractNumber'],
            'additional'      => $contract['AdditionalAgreementNumber'] ?? null,
            'amount'          => (float)$contracts['indebtedness'],
            'type'            => $contract['PaymentType'] ?? null,
            'plan'            => isset($contract['Curriculum']) ?
                                 trim(str_replace('Учебный план', '', $contract['Curriculum'])) : null,
        ];

        $res+=[
            'contract_date' =>
                is_null($res['additional']) ? $contract['DataAgreement'] : null,
            'additional_date' =>
                !is_null($res['additional']) ? $contract['DataAgreement'] : null,
        ];
        return $res;
    }
}

