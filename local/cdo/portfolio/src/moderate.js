const app = new Vue({

    el: '#app',
    vuetify: new Vuetify(),
    data: () => ({
        loading: false,
        selection: 1,
        textError: '',
        snackbar: false,
        timeout: 12000,
        listFiles:[],
        showOnlyNotAccept: false,
        headers:[
            {
                text:'Наименование',
                value:'name'
            },
            {
                text:'Описание',
                value:'description'
            },
            {
                text:'Пользователь',
                value:'fullname'
            },
            {
                text:'Файл',
                value:'file'
            },
            {
                text:'Раздел',
                value:'type_language'
            },
            {
                text:'',
                value: 'changes'
            },
            {
                text:'Статус',
                value: 'status'
            }



        ]

    }),
    created() {

        this.r();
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
        setBackgroundImage(base64) {
            if (base64 !== null)
                return `data:image/jpeg;base64,${base64.replace(new RegExp("\\r?\\n", "g"), "")}`
            return "";
        },
        acceptRejectFile(status, file_id) {
            let this_ = this; // PUNCH LIME

            require(['core/ajax', 'core/config', 'core/notification'],
                function (ajax, mdlcfg, notification) {

                    var files = ajax.call([
                        {
                            methodname: 'local_cdo_change_status_file',
                            args: {
                                status:status,
                                file_id: file_id
                            }
                        }
                    ]);
                    files[0].done((response) => {
                        if (response)
                        this_.listFiles[_.findIndex(this_.listFiles, function(o) { return o.id == file_id; })].status = status;
                    }).fail(function (ex) {
                        notification.exception(ex);
                    });

                });
        },
        r() {
            this.loading = true;
            let this_ = this; // PUNCH LIME

            require(['core/ajax', 'core/config', 'core/notification'],
                function (ajax, mdlcfg, notification) {

                var NIR = ajax.call([
                    {
                        methodname: 'local_cdo_get_files_by_type_and_user_id',
                        args: {
                            getall: true,
                            user_id: '',
                            type: ''
                        }
                    }
                ]);
                NIR[0].done((response) => {

                    console.log(response);
                    this_.listFiles = response;
                    this_.loading = false;
                }).fail(function (ex) {
                    notification.exception(ex);
                });

            });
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
