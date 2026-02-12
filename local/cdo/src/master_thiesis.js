console.log(M.cfg.wwwroot);

const app = new Vue({

    el: '#app',
    vuetify: new Vuetify(),
    data: () => ({
        loading: false,
        active: [],
        open: [],
        textError: '',
        snackbar: false,
        test: {},
        vkr: [],
        items: [],
        selectedItem: -1,
        files_to_add: [],
        added_files: []
    }),
    created() {
        this.get_tree_thesis();
    },
    watch: {
        selectedItem: function (val, oldVal) {
            if (val !== undefined)
            this.getFilesAddedToThesis();
        }
    },
    computed: {
        selected() {
            if (!this.active.length) return undefined;
            let l = {name: ""};
            const id = this.active[0];
            this.vkr.forEach(el => {
                el.children.forEach(el1 => {
                    el1.children.forEach(el2 => {
                        el2.children.forEach(el3 => {
                            if (el3.id === this.active[0])
                            l = el3;
                        })
                    })
                });
            });
            return l;
            //return this.findById(this.vkr, id);
        },
    },
    methods: {
        findById(data, id) {
            for (var i = 0; i < data.length; i++) {
                if (data[i].id === id) {
                    console.log(data[i]);
                    return data[i];
                } else if (data[i].children && data[i].children.length && typeof data[i].children === "object") {
                    this.findById(data[i].children, id);
                }
            }
            return data[i];
        },
        get_tree_thesis() {
            const vm = this;
            require(['core/ajax', 'core/config', 'core/notification'],
                function (ajax, mdlcfg, notification) {

                    var tree = ajax.call([
                        {
                            methodname: 'local_cdo_get_tree_thesis',
                            args: {}
                        }
                    ]);

                    tree[0].done((response) => {
                        console.log(response);
                        vm.vkr = response;
                    }).fail(function (ex) {
                        notification.exception(ex);
                    });

                });
        },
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
        },
        getFilesAddedToThesis() {
            const this_ = this;
            let file_id = this.selected.users[this.selectedItem].file_id;

            require(['core/ajax', 'core/notification'], function (ajax, notification) {
                var promises = ajax.call([
                    {
                        methodname: 'local_cdo_get_files_added_to_thesis',
                        args: {
                            file_id: file_id
                        }
                    }
                ]);

                promises[0].done((response) => {
                    console.log(response);
                    this_.added_files = response;
                    this_.loading = false;
                }).fail(function (ex) {
                    notification.exception(ex);
                });
            });
        },
        deleteFile(file_id) {
            const this_ = this;
            require(['core/ajax', 'core/config', 'core/notification'],
                function (ajax, mdlcfg, notification) {

                    var tree = ajax.call([
                        {
                            methodname: 'local_cdo_delete_file_from_plugin',
                            args: {
                                file_id: file_id
                            }
                        }
                    ]);

                    tree[0].done((response) => {
                        console.log(response);
                        if (response) {
                            this_.added_files = this_.added_files.filter(
                                el => el.file_id_added != file_id
                            );
                        }
                    }).fail(function (ex) {
                        notification.exception(ex);
                    });

                });
        },
        async sendFiles() {
            let array_files_to_send = [];
            let this_ = this;
            for (const file of this.files_to_add) {
                let promise = this_.getBase64(file);
                let obj = {};
                obj.filebase64 = await promise;
                obj.filename = file.name;
                array_files_to_send.push(obj);
            }
            let file_id_to_add = this.selected.users[this.selectedItem].file_id;
            require(['core/ajax', 'core/notification'], function (ajax, notification) {
                // window.btoa()
                var promises = ajax.call([
                    {
                        methodname: 'local_cdo_add_files_to_thesis',
                        args: {
                            files: array_files_to_send,
                            file_id: file_id_to_add

                        }
                    }
                ]);

                promises[0].done((response) => {
                    console.log(response);
                    this_.loading = false;
                }).fail(function (ex) {
                    notification.exception(ex);
                });
            });
        },
    }


})
