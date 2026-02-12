<?php

require_once(__DIR__ . '/../../config.php');
global $USER, $OUTPUT, $PAGE, $CFG;

require_once($CFG->libdir . '/adminlib.php');

require_login();

use block_buttons\debts\academic;
use block_buttons\debts\finance as debts_finance;
use block_buttons\debts\library;
use core\notification;
use local_cdo_uuc_integration\integration\uuc;
use local_cdo_uuc_integration\utility\helper;

if ($USER->id === "1") {
    echo "Зайдите в свой личный кабинет!";
    die;
}

$PAGE->set_context(context_system::instance());
$title = "Задолженности";
$PAGE->set_title($title);
$PAGE->set_url('/blocks/buttons/debts.php');
$PAGE->set_heading($title);
$PAGE->set_pagelayout('base');
$PAGE->navbar->add($title, '/blocks/buttons/debts.php');

echo $OUTPUT->header();
try {
    $type = helper::getCurrentType();
    $isTeacher = $type->type === "teacher";
    #var_dump($isTeacher);
    #$type->type = "student";
    if ($type->type == "student" || $isTeacher) {
        $debts_academic = [];
        $debts_finance = [];
        $debts_library = [];
        if ($CFG->block_buttons_debts_finance_visilbe && !$isTeacher) {
            $gb = helper::getCurrentGradeBook();
            $currentGB = $gb->code;
            $currentGBName = $gb->name;

            $debts_academic = academic::getAcademicDebts($USER->lastnamephonetic, $gb->code);
        }
        $fmt_amount = new NumberFormatter('ru_RU', NumberFormatter::CURRENCY);

        if ($CFG->block_buttons_debts_library_visilbe && !$isTeacher) {
            $debts_library = library::getLibraryDebts($USER->id)->data;

            foreach ($debts_library as $debt) {
                $debt->date_take = helper::parseDateToOutput($debt->date_take);
                $debt->date_return_plan = helper::parseDateToOutput($debt->date_return_plan);
                $debt->date_return_fact = helper::parseDateToOutput($debt->date_return_fact);
                $debt->expired_text = $debt->expired ? "Да" : "Нет";

            }
        }

        if ($CFG->block_buttons_debts_finance_visilbe) {
            $debts_finance = array_values(array_filter(
                array_map(function (object $item) use ($services, $fmt_amount) {
                    $res = debts_finance::getFinanceDebts($item->name);
                    if (is_null($res)) {
                        return false;
                    }
                    if ($res['amount'] < 0) {
                        return false;
                    }
                    $res['url'] = (string)new moodle_url('https://pay.ulsu.ru/', [
                        'query' => $item->name,
                        'amount' => $res['amount'],
                    ]);
                    $res['amount_display'] = $fmt_amount->formatCurrency($res['amount'], 'RUR');
                    return $res;
                }, $gb)
            ));
        }

        //validate some settings & validate debts array
        if (
            empty($debts_academic) &&
            empty($debts_finance) &&
            empty($debts_library)
        ) {
            notification::success("Задолженностей не найдено!");
        } elseif (
            !$CFG->block_buttons_debts_finance_visilbe &&
            !$CFG->block_buttons_debts_academic_visilbe &&
            !$CFG->block_buttons_debts_library_visilbe
        ) {
            notification::info("Настройки отображения задолженностей выключены.");
        } else {
            echo $OUTPUT->render_from_template("block_buttons/debts", [
                'debts_visible_finance' => $CFG->block_buttons_debts_finance_visilbe,
                'debts_visible_academic' => $CFG->block_buttons_debts_academic_visilbe,
                'debts_visible_library' => $CFG->block_buttons_debts_library_visilbe,
                'debts_library' => $debts_library ?? [],
                'debts_academic' => $debts_academic ?? [],
                'debts_academic_count' => is_array($debts_academic) ? count($debts_academic) : 0,
                'debts_finance' => $debts_finance,
                'debts_finance_amount' => $fmt_amount->formatCurrency(
                    array_reduce($debts_finance, function (float $acc, array $item): float {
                        return $acc + $item['amount'];
                    }, 0), 'RUR'
                ),
            ]);
        }
    } else {
        notification::error("Данная страница не доступна под этим видом личного кабинета");
    }
} catch (Exception $e) {
    notification::error($e->getMessage());
}


echo $OUTPUT->footer();
