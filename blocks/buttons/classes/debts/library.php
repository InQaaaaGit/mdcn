<?php

namespace block_buttons\debts;

use local_cdo_uuc_integration\integration\uuc;

class library
{
    const LIBRARY_DEBTS_ENDPOINT = "cdo_library/get_books_debt_info";

    public static function getLibraryDebts($user_id) {
        $debts = (new uuc())->request("GET", self::LIBRARY_DEBTS_ENDPOINT,
            [
                'query' => [
                    'user_id' => $user_id
                ]
            ]
        );
        return json_decode($debts->getBody()->getContents());

    }
}