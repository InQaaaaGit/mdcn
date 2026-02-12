<?php

use \local_cdo\integration_1c_general;

require_once(__DIR__ . "/../../config.php");
require_once("classes/general_1c_integration.php");
require_once("vendor/autoload.php");
global $PAGE, $OUTPUT, $CFG, $USER;

if (is_siteadmin()) {

    $cfg_cdo = get_config("local_cdo");

    $PAGE->set_context(context_system::instance());
    $title = get_string('thiesis', 'local_cdo');
    $PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/@mdi/font@4.x/css/materialdesignicons.min.css"));
    $PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.min.css"));
    // $PAGE->requires->css(new moodle_url("style.css"));
    $PAGE->requires->js(new moodle_url("src/master_thiesis.js"));
    //$PAGE->requires->js(new moodle_url($CFG->wwwroot."/comment/comment.js"));
    $PAGE->set_title($title);
    $PAGE->set_url('/local/cdo/portfolio/master_thiesis.php');
    $PAGE->set_heading($title);
    $PAGE->set_pagelayout('base');
    echo $OUTPUT->header();

    /* $options = new stdClass();
     $options->area = "vkr";
     $options->context = context_system::instance();
     $options->itemid  = 0;
     $options->component = 'local_cdo';
   //  $options->showcount = true;
     $comment = new comment($options);

 $a = $comment->add("asdlfjkas;dlfjka;ldfkjadlfkjasdfkjasd;lfkjasd;laksdjf");
 var_dump($a);*/
    // $comment->output(false);

    ?>

    <div id="app">
        <v-app id="thiesis">
            <v-row>
                <v-col cols="3">
                    <v-treeview
                            :active.sync="active"
                            :open.sync="open"
                            open-on-click
                            activatable
                            transition
                            :items="vkr"
                    ></v-treeview>
                </v-col>
                <v-divider vertical></v-divider>
                <v-col cols="3">
                    <v-list v-if="selected">
                        <v-list-item-group
                                v-model="selectedItem"
                                color="primary"
                        >
                            <v-list-item
                                    v-for="(item) in selected.users"
                                    :key="item.file_id"
                            >
                                <v-list-item-icon>
                                    <v-icon v-text="item.icon"></v-icon>
                                </v-list-item-icon>
                                <v-list-item-content>
                                    <v-list-item-title v-text="item.fullname"></v-list-item-title>
                                </v-list-item-content>
                            </v-list-item>
                        </v-list-item-group>
                    </v-list>

                </v-col>
                <v-divider vertical></v-divider>
                <v-col cols="6" v-if="selectedItem >= 0">

                    <h2 class="d-flex">Файл с присланной ВКР:
                        <a class="d-flex ml-2" :href=`${selected.users[selectedItem].file_link}`>
                            <img :src=`${selected.users[selectedItem].icon}`>
                            {{selected.users[selectedItem].file_id}}
                        </a>
                    </h2>
                    <h2>Дополнительные файлы: </h2>
                    <template v-for="(item) in added_files">
                        <a :href=`${item.link}` target="_blank">
                            <v-chip close @click:close="deleteFile(item.file_id_added)">
                                <!--<a class="d-flex ml-2" :href=`${item.link}`>-->
                                {{item.filename}}
                                <!--</a>-->
                            </v-chip>
                        </a>
                    </template>
                    <v-divider></v-divider>
                    <h3>Добавить файлы:</h3>
                    <v-file-input
                            v-model="files_to_add"
                            counter
                            truncate-length="15"
                            chips
                            multiple
                    ></v-file-input>
                    <v-btn @click="sendFiles">Отправить</v-btn>
                </v-col>
            </v-row>

        </v-app>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.x/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.15/lodash.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <?php
    echo $OUTPUT->footer();

}
