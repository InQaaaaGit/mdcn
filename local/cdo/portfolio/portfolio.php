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
$PAGE->requires->js(new moodle_url("src/portfolio.js"));
$PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/@mdi/font@4.x/css/materialdesignicons.min.css"));
$PAGE->requires->css(new moodle_url("https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.min.css"));
$PAGE->requires->css(new moodle_url("style.css"));
echo $OUTPUT->header();
#$isOwnerPortfolio = true;

?>
    <div id="app">
        <v-app id="inspire">
            <div v-if="!integrationError">

                <div class="d-flex justify-end mb-6">
                    <v-row justify="space-around">
                        <v-col align-self="right" v-show="<?php echo $isOwnerPortfolio ?>">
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
                        <v-tab>Учебная деятельность</v-tab>
                        <v-tab>Практики и стажировки</v-tab>
                        <v-tab>Научно-исследовательская деятельность</v-tab>
                        <v-tab>Спортивные достижения</v-tab>
                        <v-tab>Общественная деятельность и деятельность в сфере культуры</v-tab>
                        <v-tab-item>
                            <v-row>
                                <v-col cols="6">
                                    <v-card
                                            class="mx-auto my-12"
                                            max-width="350"
                                    >
                                        <v-img v-if="!userInfo.photo || userInfo.photo.length>0"
                                               contain
                                               height="50%"
                                               :src="setBackgroundImage(userInfo.photo)"
                                        ></v-img>

                                        <v-card-title>{{userInfo.FIO}}</v-card-title>

                                        <v-card-text>
                                            <v-row
                                                    align="center"
                                                    class="mx-0"
                                            >

                                            </v-row>

                                            <div class="my-4 subtitle-1">
                                                Предыдущие образования:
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
                            <v-row>
                                <v-col cols="12">
                                    <v-tabs color="primary" grow>
                                        <v-tab>
                                            Российская система
                                        </v-tab>
                                        <v-tab>
                                            Британская система
                                        </v-tab>
                                        <v-tab>
                                            Мои работы
                                        </v-tab>
                                        <v-tab-item>
                                            <v-tabs color="primary" grow>
                                                <v-tab v-for="progress in userInfo.edu_progress.russian"
                                                       :key="progress.semester">
                                                    {{progress.semester_name}}
                                                </v-tab>
                                                <v-tab-item v-for="progress in userInfo.edu_progress.russian"
                                                            :key="progress.semester">
                                                    <table class="w-100 portfolio-table">
                                                        <thead>
                                                        <tr>
                                                            <th class="p-2">Дисциплина</th>
                                                            <th class="p-2">Дата</th>
                                                            <th class="p-2">Оценка</th>
                                                            <th class="p-2">С пересдачей</th>
                                                            <th class="p-2">Преподаватель</th>
                                                            <th class="p-2">Вид контроля</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr v-for="att in progress.attestation"
                                                            :key="att.discipline.id">
                                                            <td>
                                                                {{att.discipline.name}}
                                                            </td>
                                                            <td>
                                                                {{att.date}}
                                                            </td>
                                                            <td>
                                                                {{att.mark}}
                                                            </td>
                                                            <td>
                                                                <v-icon v-if="att.retake">mdi-bookmark-check</v-icon>

                                                            </td>
                                                            <td>
                                                                <template v-for="teacher in att.teacher">
                                                                    {{teacher.name}} <br>
                                                                </template>
                                                            </td>
                                                            <td>
                                                                {{att.type_control}}
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                    <!--<div > {{edu.discipline}} {{edu.grade}} </div>-->
                                                </v-tab-item>
                                            </v-tabs>
                                        </v-tab-item>
                                        <v-tab-item>
                                            <v-tabs color="primary" grow>
                                                <v-tab v-for="progress in userInfo.edu_progress.british"
                                                       :key="progress.code">
                                                    {{progress.name}}
                                                </v-tab>

                                                <v-tab-item v-for="progress in userInfo.edu_progress.british"
                                                            :key="progress.code">
                                                    <table class="w-100 portfolio-table">
                                                        <thead>
                                                        <tr>
                                                            <th class="p-2">Дисциплина</th>
                                                            <th class="p-2">Контроль</th>
                                                            <th class="p-2">BASE</th>
                                                            <th class="p-2">D</th>
                                                            <th class="p-2">Ext</th>
                                                            <th class="p-2">end</th>
                                                            <th class="p-2">theme</th>
                                                            <th class="p-2">date</th>
                                                            <th class="p-2">commet teacher</th>
                                                            <th class="p-2">grade</th>
                                                            <th class="p-2">file</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <template v-for="edu in progress.list">
                                                            <tr>

                                                                <td rowspan="3" class="p-2">{{edu.discipline}}</td>
                                                                <td class="p-2">{{edu.report1}}</td>
                                                                <td class="p-2">{{edu.base1}}</td>
                                                                <td>{{edu.doublemark1}}</td>
                                                                <td>{{edu.externalExaminer1}}</td>
                                                                <td>{{edu.end1}}</td>
                                                                <td>{{edu.themeReport1}}</td>
                                                                <td>{{edu.dateReport1}}</td>
                                                                <td>{{edu.commentary1}}</td>
                                                                <td rowspan="3">{{edu.grade}}</td>
                                                                <td>
                                                                    <a :href=`/CDO/lib_ver1.php?API=download_control_file_by_id&file_id=${edu.file1}`>{{edu.file1}}</a>
                                                                </td>

                                                            </tr>
                                                            <tr>

                                                                <td class="p-2">{{edu.report2}}</td>
                                                                <td class="p-2">{{edu.base2}}</td>
                                                                <td>{{edu.doublemark2}}</td>
                                                                <td>{{edu.externalExaminer2}}</td>
                                                                <td>{{edu.end2}}</td>
                                                                <td>{{edu.themeReport2}}</td>
                                                                <td>{{edu.dateReport2}}</td>
                                                                <td>{{edu.commentary2}}</td>
                                                                <td>{{edu.file2}}</td>

                                                            </tr>
                                                            <tr>

                                                                <td class="p-2">{{edu.report3}}</td>
                                                                <td class="p-2">{{edu.base3}}</td>
                                                                <td>{{edu.doublemark3}}</td>
                                                                <td>{{edu.externalExaminer3}}</td>
                                                                <td>{{edu.end3}}</td>
                                                                <td>{{edu.themeReport3}}</td>
                                                                <td>{{edu.dateReport3}}</td>
                                                                <td>{{edu.commentary3}}</td>
                                                                <td>{{edu.file3}}</td>

                                                            </tr>
                                                        </template>
                                                        </tbody>
                                                    </table>
                                                    <!--<div > {{edu.discipline}} {{edu.grade}} </div>-->
                                                </v-tab-item>
                                            </v-tabs>
                                        </v-tab-item>
                                        <v-tab-item>
                                            у
                                        </v-tab-item>

                                    </v-tabs>


                                </v-col>
                            </v-row>
                        </v-tab-item>
                        <v-tab-item>

                        </v-tab-item>
                        <v-tab-item>
                            <v-container fluid>
                                <v-row>
                                    <v-col cols="12" clas="border border-dark">
                                        <v-card v-for="NIR in filteredFilesByNIR"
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
                                                        <span v-else-if="NIR.status===1" class="rounded-pill"
                                                              color="green">Статус: Принято </span>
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
                        <v-tab-item>
                            <v-container fluid>
                                <v-row>
                                    <v-col cols="12" clas="border border-dark">
                                        <v-card v-for="NIR in filteredFilesBySPORT"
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
                                                        <span v-else-if="NIR.status===1" class="rounded-pill"
                                                              color="green">Статус: Принято </span>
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
                        <v-tab-item>
                            <v-container fluid>
                                <v-row>
                                    <v-col cols="12" clas="border border-dark">
                                        <v-card v-for="NIR in filteredFilesByCULTURE"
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
                                                        <span v-else-if="NIR.status===1" class="rounded-pill"
                                                              color="green">Статус: Принято </span>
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
            </div>
            <div v-else>
                <h2>Интеграция с сервисами получения данных нарушена! <br>
                    Обратитесь к администрации.
                </h2>
            </div>
        </v-app>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.x/dist/vue.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vuetify@2.x/dist/vuetify.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lodash.js/4.17.15/lodash.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- <script src="src/portfolio.js"></script>-->
<?php

echo $OUTPUT->footer();
