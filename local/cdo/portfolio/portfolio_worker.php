<?php

use \local_cdo\integration_1c_general;

require_once("../../../config.php");
require_once("../classes/general_1c_integration.php");
require_once("../vendor/autoload.php");
require_once("../externallib.php");

global $PAGE, $OUTPUT, $CFG, $USER;
$cfg_cdo = get_config("local_cdo");
///---- front
$user_id = optional_param("id", "", PARAM_TEXT);
$isOwnerPortfolio = $USER->id === $user_id;
$PAGE->set_context(context_system::instance());
$title = get_string("portfolio", "local_cdo");
/*$_GET['id'] = $USER->id;*/
$PAGE->set_title($title);
$PAGE->set_url('/local/cdo/portfolio/portfolio.php?id=' . $USER->id);
$PAGE->set_heading($title);
$PAGE->set_pagelayout('base');
$PAGE->requires->js(new moodle_url("src/portfolio_worker.js"));
$PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/@mdi/font@4.x/css/materialdesignicons.min.css"));
$PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.min.css"));
$PAGE->requires->css(new moodle_url("style.css"));
echo $OUTPUT->header();
$isOwnerPortfolio = true;
?>
    <div id="app">
        <v-app id="inspire">
            <div class="d-flex justify-end mb-6">
                <v-row justify="space-around">
                    <v-col align-self="right"  v-show="<?php echo $isOwnerPortfolio ?>">
                        <v-dialog
                                transition="dialog-bottom-transition"
                                max-width="600"
                        >
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn
                                        color="primary"
                                        v-bind="attrs"
                                        v-on="on"
                                >Добавить достижение
                                </v-btn>
                            </template>
                            <template v-slot:default="dialog">
                                <v-card>
                                    <v-toolbar
                                            color="primary"
                                            dark
                                    >Форма отправки достижения
                                    </v-toolbar>
                                    <v-card-text>
                                        <form id="NIR">
                                            <div class="form-group">
                                                <label for="name_NIR">Наименование</label>
                                                <input v-model="formNIRname" class="form-control" id="name_NIR"
                                                       aria-describedby="name_NIR_desc" placeholder="">
                                                <small id="name_NIR_desc" class="form-text text-muted">отображаемое
                                                    наименование достижения для всех</small>
                                            </div>

                                            <div class="form-group">
                                                <label for="exampleInputPassword1">Краткое описание
                                                    достижения</label>
                                                <textarea v-model="formNIRdescription" class="form-control"
                                                          id="NIR_describe"
                                                          rows="3"></textarea>
                                            </div>
                                            <v-select
                                                    :items="optionsForSendForm"
                                                    label="Выбор"
                                                    item-text="name"
                                                    item-value="id"
                                                    v-model="chosenCategory"
                                            ></v-select>
                                            <v-file-input
                                                    v-model="file_NIR"
                                                    small-chips
                                                    multiple
                                                    label="Прикрепите достижение"
                                            ></v-file-input>
                                            <v-btn @click="sendPortfolio(chosenCategory)" v-show="file_NIR.length"
                                                   class="btn btn-primary">
                                                Отправить
                                            </v-btn>
                                        </form>
                                    </v-card-text>
                                    <v-card-actions class="justify-end">
                                        <v-btn
                                                text
                                                @click="dialog.value = false"
                                        >Закрыть
                                        </v-btn>
                                    </v-card-actions>
                                </v-card>
                            </template>
                        </v-dialog>
                    </v-col>
                </v-row>
            </div>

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
            <v-sheet v-if="!loading">
                <v-tabs
                    grow
                    background-color="primary accent-4"
                    centered
                    dark
                    icons-and-text
                >
                    <v-tab>Личная информация</v-tab>
                    <v-tab>Педагогическая деятельность</v-tab>
                    <v-tab>Научно-исследовательская деятельность</v-tab>
                    <v-tab>Отличия и награды</v-tab>

                    <v-tab-item>
                        <v-row>
                            <v-col cols="6">
                                <v-card
                                        class="mx-auto my-12"
                                        max-width="450"
                                >
                                    <v-img v-if="!userInfo.photo || userInfo.photo.length>0"
                                           contain
                                           height="50%"
                                           :src="setBackgroundImage(userInfo.photo)"
                                    ></v-img>

                                    <v-card-title>{{userInfo.fullname}}</v-card-title>

                                    <v-card-text>
                                        <v-row
                                                align="center"
                                                class="mx-0"
                                        >

                                        </v-row>

                                        <div class="my-4 subtitle-1">
                                            Ученое звание: {{userInfo.academic_rank?.academic_rank}}
                                        </div>
                                        <div class="my-4 subtitle-1">
                                            Ученая степень: {{userInfo.academic_degree?.academic_degree}}
                                        </div>
                                        <div class="my-4 subtitle-1">
                                            Стаж работы в месяцах: {{userInfo.work_experience_m}}
                                        </div>

                                        <div v-for="edu in userInfo.educations" :key="edu.number">
                                            {{edu.organization}} <!--{{edu.view}}--> {{edu.type}} ({{edu.serial}}
                                            {{edu.number}})
                                        </div>
                                    </v-card-text>

                                    <v-divider class="mx-4"></v-divider>

                                </v-card>
                            </v-col>
                            <v-col cols="6">
                                <v-card
                                        max-width="550"
                                        max-height="550"
                                        class="mx-auto my-12"
                                        elevation="2"
                                >
                                    <v-card-title>Программа обучения:</v-card-title>
                                    <v-divider class="mx-1"></v-divider>
                                    <v-card-text>
                                        <v-row v-for="info in userInfo.edu_info" :key="info.gb">
                                            <v-col cols="12">
                                                <v-list-item two-line>
                                                    <v-list-item-content>
                                                        <v-list-item-title>Зачетная книга: {{info.gb}}
                                                        </v-list-item-title>
                                                        <v-list-item-subtitle>
                                                            Факультет: {{info.faculty}}<br>
                                                            Уровень образования: {{info.level_edu}}<br>
                                                            Специальность: {{info.specialization}}<br>
                                                            Форма обучения: {{info.form_edu}}<br>
                                                            Курс: {{info.course_study}} <br>
                                                        </v-list-item-subtitle>
                                                    </v-list-item-content>
                                                </v-list-item>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-tab-item>

                    <v-tab-item>

                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Дисциплина</th>
                                <th scope="col">Форма обучения</th>
                                <th scope="col">Специальность</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="item in userInfo.work_progress">
                                <th scope="row">1</th>
                                <td>{{item.discipline}}</td>
                                <td>{{item.forms}}</td>
                                <td>{{item.specialty}}</td>
                            </tr>

                            </tbody>
                        </table>

                    </v-tab-item>

                    <v-tab-item>
                    </v-tab-item>

                    <v-tab-item>
                        <v-container fluid>
                            <v-row>
                                <v-col cols="12" clas="border border-dark">
                                    <v-card v-for="NIR in filteredFilesByAWARD"
                                            width="100%"
                                            class="mb-3"
                                            elevation="2"
                                    >
                                        <v-card-title>{{NIR.name}}</v-card-title>

                                        <v-divider class="mx-3"></v-divider>

                                        <v-card-text>
                                            <v-row>
                                                <v-col class="h3" cols="12">
                                                    <span v-if="NIR.status===0" class="rounded-pill" color="orange">Статус: Загружено </span>
                                                    <span v-else-if="NIR.status===1" class="rounded-pill" color="green">Статус: Принято </span>
                                                    <span v-else-if="NIR.status===2"
                                                          color="red">Статус: Отклонено </span>
                                                </v-col>
                                            </v-row>
                                            <v-row>
                                                <v-col cols="8">
                                                    {{NIR.description}}
                                                </v-col>
                                                <v-col cols="4">
                                                    <a :href="NIR.downloadlink" download>
                                                        <v-img
                                                                max-height="150"
                                                                max-width="250"
                                                                :src="NIR.link"
                                                        ></v-img>
                                                    </a>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-card>
                                </v-col>
                            </v-row>
                        </v-container>
                    </v-tab-item>

                </v-tabs>
            </v-sheet>
        </v-app>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.x/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.15/lodash.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- <script src="src/portfolio.js"></script>-->
<?php

echo $OUTPUT->footer();
