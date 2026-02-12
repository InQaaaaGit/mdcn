<?php

use \local_cdo\integration_1c_general;

require_once("../../../config.php");
require_once("../classes/general_1c_integration.php");
require_once("../vendor/autoload.php");
global $PAGE, $OUTPUT, $CFG, $USER;

if (is_siteadmin()) {

    $cfg_cdo = get_config("local_cdo");
    $PAGE->set_context(context_system::instance());
    $title = get_string('moderate', 'local_cdo');
    $PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/@mdi/font@4.x/css/materialdesignicons.min.css"));
    $PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.min.css"));
    // $PAGE->requires->css(new moodle_url("style.css"));
    $PAGE->requires->js(new moodle_url("src/moderate.js"));
    $PAGE->set_title($title);
    $PAGE->set_url('/local/cdo/portfolio/moderate.php');
    $PAGE->set_heading($title);
    $PAGE->set_pagelayout('base');
    echo $OUTPUT->header();
    ?>

    <div id="app">
        <v-app id="inspire">
            <v-snackbar
                    v-model="snackbar"
                    :timeout="timeout"
            >
                {{ textError }}
            </v-snackbar>
            <v-overlay :value="loading">
                <v-progress-circular
                        indeterminate
                        size="64"
                ></v-progress-circular>
            </v-overlay>
            <v-data-table
                    :headers="headers"
                    :items="listFiles"
                    :items-per-page="15"
                    class="elevation-1"
                    item-key="id"
                    :search="showOnlyNotAccept"

            >
                <template v-slot:top>
                    <v-switch
                            v-model="showOnlyNotAccept"
                            label="Не показывать принятые"
                            class="pa-3"
                    ></v-switch>
                </template>
                <template v-slot:item.file="{item}">
                    <a :href="item.downloadlink">{{item.filename}}</a>
                </template>
                <template v-slot:item.changes="{item}">
                    <div class="d-flex ">
                        <v-btn outlined class="mr-1 my-2" color="green" @click="acceptRejectFile(1, item.id)">Принять</v-btn>
                        <v-btn outlined class="my-2" color="red" @click="acceptRejectFile(2, item.id)">Отклонить</v-btn>
                    </div>
                </template>
                <template v-slot:item.status="{item}">
                    <span v-if="item.status===0"> Загружено </span>
                    <span v-else-if="item.status===1"> Принято </span>
                    <span v-else-if="item.status===2"> Отклонено </span>
                </template>
            </v-data-table>
        </v-app>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.x/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.15/lodash.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <?php
    echo $OUTPUT->footer();

}
