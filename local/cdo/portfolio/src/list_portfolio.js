//import lib/require/lib
//import require from "\lib\requirejs\moodle-config.js"
/*require(['core/ajax'], function(ajax) {

});*/

const app = new Vue({

    el: '#app',
    vuetify: new Vuetify(),
    data: () => ({
        loading: false,
        selection: 1,
        headersListPortfolio:
            [
                {text: 'Студент', value: 'name'},
                {text: '', value: 'actions'},
            ],
        listProfiles: [],
        textError: '',
        snackbar: false,
        timeout: 12000
    }),
    created() {
        this.get_list_profiles();
    },
    methods: {
        whichType(type) {
            console.log(type);
            return type == "ППС" ? "portfolio_worker" : "portfolio";
        },
        setBackgroundImage(base64) {
            return `data:image/jpeg;base64,${base64.replace(new RegExp("\\r?\\n", "g"), "")}`
        },

        reserve() {
            this.loading = true;
            setTimeout(() => (this.loading = false), 2000);
        },
        get_list_profiles() {
            this.loading = true;
            let this_ = this; // PUNCH LIME
            require(['core/ajax'], function (ajax) {
                var promises = ajax.call([
                    {methodname: 'local_cdo_get_list_students_from_1c', args: {typelk: ''}}
                ]);

                promises[0].done((response) => {
                    console.log(response);
                    this_.listProfiles = response;
                    this_.loading = false;
                }).fail(function (ex) {

                    this_.loading = false;
                    this_.snackbar = true;
                    this_.textError = ex.message;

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
