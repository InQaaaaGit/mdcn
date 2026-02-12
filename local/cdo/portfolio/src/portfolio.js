const app = new Vue({

    el: '#app',
    vuetify: new Vuetify(),
    data: () => ({
        loading: false,
        selection: 1,
        userInfo: {
            photo: '',
            error: true,
            edu_progress: {
                british: []
            }
        },
        integrationError: false,
        textError: '',
        snackbar: false,
        timeout: 12000,
        currentPortfolioID: 0,
        currentType: '',
        file_NIR: [],
        workerInfo: {},
        currentNIR: [],
        formNIRname: '',
        formNIRdescription: '',
        optionsForSendForm: [
            {id: 'NIR', name: 'Научно-исследовательская деятельность'},
            {id: 'SPORT', name: 'Спортивные достижения'},
            {id: 'CULTURE', name: 'Общественная деятельность и деятельность в сфере культуры'},
        ],
        chosenCategory: 'NIR'
    }),
    created() {
        this.currentPortfolioID = +this.findGetParameter('id');
        this.currentType = this.findGetParameter('type');
        this.r();
    },
    computed: {
        filteredFilesByNIR() {
            return this.currentNIR.filter(el => el.type === "NIR");
        },
        filteredFilesBySPORT() {
            return this.currentNIR.filter(el => el.type === "SPORT");
        },
        filteredFilesByCULTURE() {
            return this.currentNIR.filter(el => el.type === "CULTURE");
        },

    },
    methods: {
        getBase64(file) {
            return new Promise(function (resolve, reject) {
                var reader = new FileReader();
                reader.onload = function () {
                    resolve(reader.result);
                };
                reader.onerror = reject;
                reader.readAsDataURL(file);
            });
        },
        async sendPortfolio(type) {
            var promise = this.getBase64(this.file_NIR[0]);
            let filebase64 = await promise;
            let this_ = this;
            require(['core/ajax', 'core/notification'], function (ajax, notification) {
                // window.btoa()
                var promises = ajax.call([
                    {
                        methodname: 'local_cdo_send_file',
                        args: {
                            filebase64: filebase64,
                            filename: this_.file_NIR[0].name,
                            name: this_.formNIRname,
                            description: this_.formNIRdescription,
                            type: type,
                            user_id: this_.currentPortfolioID
                        }
                    }
                ]);

                promises[0].done((response) => {
                    this_.loading = false;
                    this_.r();
                }).fail(function (ex) {
                    notification.exception(ex);
                    /*  this_.loading = false;
                      this_.snackbar = true;
                      this_.textError = ex.message;*/
                });
            });
        },
        setBackgroundImage(base64) {
            if (base64 !== null)
                return `data:image/jpeg;base64,${base64.replace(new RegExp("\\r?\\n", "g"), "")}`
            return "";
        },

        r() {
            this.loading = true;
            let this_ = this; // PUNCH LIME

            require(['core/ajax', 'core/config', 'core/notification'], function (ajax, mdlcfg, notification) {
                console.log(mdlcfg);

                let methodname = "local_cdo_get_user_info";

                if (this_.currentType == "ППС") {
                    methodname = "local_cdo_get_user_info_workers"; //Структуры ответов от 1с абсолютно разные, поэтому два сервиса
                }

                var promises = ajax.call([
                    {
                        methodname: methodname,
                        args: {user_id: this_.currentPortfolioID}
                    }
                ]);

                promises[0].done((response) => {
                    this_.userInfo = response;
                    //this_.workerInfo = response;
                    console.log(response);
                    this_.loading = false;
                }).fail(function (ex) {
                    this_.integrationError = true;
                    this_.loading = false;
                    this_.snackbar = true;
                    this_.textError = ex.message;

                });

                var NIR = ajax.call([
                    {
                        methodname: 'local_cdo_get_files_by_type_and_user_id',
                        args: {
                            user_id: this_.currentPortfolioID,
                            type: 'NIR',
                            getall: false
                        }
                    }
                ]);
                NIR[0].done((response) => {

                    console.log(response);
                    this_.currentNIR = response;

                }).fail(function (ex) {
                    notification.exception(ex);
                });

            });
        },
        reserve() {
            this.loading = true

            setTimeout(() => (this.loading = false), 2000)
        },
        findGetParameter(parameterName) {
            var result = null,
                tmp = [];
            location.search
                .substr(1)
                .split("&")
                .forEach(function (item) {
                    tmp = item.split("=");
                    if (tmp[0] === parameterName) result = decodeURIComponent(tmp[1]);
                });
            return result;
        }

    }


})
