define(['jquery'], function ($) {
    $(document).ready(function () {

        $("select").change(function () {
            let sendStruct = {};
            /*sendStruct.GUIDSheet = $(this).prev().val();
            sendStruct.GUIDStudent = $(this).next().val();*/
            sendStruct.GUIDSheet = $(this).attr('attr-guid-sheet');
            sendStruct.GUIDStudent = $(this).attr('attr-guid-student');
            sendStruct.GUIDGrade = $(this).val();
            sendStruct.API = "updateGrade";
            let select = $(this);

            $.ajax({
                url: "ajax_lib.php",
                cache: false,
                data: sendStruct,
                method: "GET",
                success: function (answer_json) {
                    var answer = JSON.parse(answer_json);
                    if (answer.success) {
                        $(select).closest("tr").css({'backgroundColor': '#bafaa5'});
                        //alert("Успешно передано!");
                    } else {
                        $(select).val("");
                        alert("произошла ошибка! " + answer.error);
                        $(select).closest("tr").css({'backgroundColor': '#e31735'});
                    }
                }
            });
        });

        $('.btn.btn-success').click(function () {
            let sendStruct = {};
            sendStruct.API = "endSheet";
            sendStruct.GUIDSheet = $(this).val();
            //console.log(sendStruct);
            $.ajax({
                url: "ajax_lib.php",
                cache: false,
                data: sendStruct,
                method: "GET",
                success: function (answer, status) {
                    answerDecode = JSON.parse(answer);
                    if (!answerDecode) {
                        alert("Не все оценки заполнены!");
                    } else
                        location.reload();
                    /*if (answer) {
                      alert("Успешно!");  location.reload();
                    } else {
                      alert("произошла ошибка!");
                    }*/
                }
            })
        });

        $('.btn.btn-dark.p').click(function () {
            // alert(1);
            var agreed = confirm("Согласовать?");
            if (agreed) {
                let sendStruct = {};
                sendStruct.API = "insertAgreed";
                sendStruct.GUIDSheet = $(this).val();

                $.ajax({
                    url: "ajax_lib.php",
                    cache: false,
                    data: sendStruct,
                    method: "GET",
                    success: function (answer, status) {
                        answerDecode = JSON.parse(answer);
                        if (!answerDecode.success) {
                            alert(answerDecode.error);
                        } else {
                            location.reload();
                        }
                        // alert();
                        //location.reload();
                        //alert(answer);
                    }
                })
            }
        });

        $('.send_coursework').click(function () {
            // console.log(this);
            const el = $(this);
            let sendStruct = {};
            sendStruct.API = "send_coursework";
            /*        sendStruct.GUIDSheet = $(this).closest("td").prev().prev().find('input[type=hidden]')[0].value;
                    sendStruct.GUIDStudent = $(this).closest("td").prev().prev().find('input[type=hidden]')[1].value;*/
            sendStruct.GUIDSheet = $(this).attr('attr-guid-sheet');
            sendStruct.GUIDStudent = $(this).attr('attr-guid-student');
            sendStruct.course_topic = ($('#c_' + $(this).val()).val());
            $.ajax({
                contentType: "application/x-www-form-urlencoded; charset=UTF-8",
                url: "ajax_lib.php",
                cache: false,
                data: sendStruct,
                method: "POST",
                success: function (answer, status) {
                    const answerDecode = JSON.parse(answer);
                    if (!answerDecode.success) el.closest('td').css('background-color', '#98101026');
                    else el.closest('td').css('background-color', '#10981026');

                }
            })
        })

    });
});