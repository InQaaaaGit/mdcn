require(['jquery'], function ($) {
    $(document).ready(function () {

        $('#gradebook').change(function () {
            e.preventDefault();
            let sendStruct = {};
            sendStruct.API = "changeGB";
            sendStruct.gb = $(this).val();
            $.ajax({
                url: "../lib.php",
                cache: false,
                data: sendStruct,
                method: "GET",
                success: function (answer) {

                    if (answer) {
                        // console.log(answer)
                        //$(select).closest("tr").css({'backgroundColor' : '#bafaa5'});
                        //ocation.reload();
                        //location.reload();
                    } else {
                        alert("произошла ошибка!");
                    }
                }
            });
        });

        $('#typelk').change(function () {

            let sendStruct_ = {};
            sendStruct_.API = "changeType_lk";
            sendStruct_.lk = $(this).val();
            //console.log((sendStruct_));
            $.ajax({
                url: "/blocks/buttons/ajax.php",
                cache: true,
                data: sendStruct_,
                method: "GET",
                success: function (answer) {
                    console.log(answer);
                    if (answer) {
                        location.reload();
                    } else {
                        alert("произошла ошибка!");
                    }
                }
            });

        })
    });
})