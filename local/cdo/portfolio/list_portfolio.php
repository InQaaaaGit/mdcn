<?php

use \local_cdo\integration_1c_general;

require_once("../../../config.php");
require_once("../classes/general_1c_integration.php");
require_once("../vendor/autoload.php");
require_once("../externallib.php");

global $PAGE, $OUTPUT, $CFG, $USER;
$cfg_cdo = get_config("local_cdo");

///---- front
$PAGE->set_context(context_system::instance());
$title = get_string("list_portfolio", "local_cdo");

$PAGE->set_title($title);
$PAGE->set_url('/local/cdo/portfolio/list_portfolio.php');
$PAGE->set_heading($title);
$PAGE->set_pagelayout('base');
$PAGE->requires->js(new moodle_url("src/list_portfolio.js"));
$PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/@mdi/font@4.x/css/materialdesignicons.min.css"));
$PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.min.css"));
//$PAGE->requires->css(new moodle_url("style.css"));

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

                    loading-text="Loading... Please wait"
                    :headers="headersListPortfolio"
                    :items="listProfiles"
                    class="elevation-1"
                    item-key="id"

            >
                <template v-slot:item.actions="{ item }">
                    <td>
                        <v-chip  v-for="type in item.list_type_profile">
                            <a color="black" :href=`${whichType(type.type)}.php?id=${item.id}&type=${type.type}`>{{type.type}}</a>
                        </v-chip>
                    </td>
                </template>
            </v-data-table>

        </v-app>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.x/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.15/lodash.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- <script src="src/portfolio.js"></script>-->
<?php

echo $OUTPUT->footer();

