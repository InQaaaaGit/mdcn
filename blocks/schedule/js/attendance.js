require(['core/ajax'], function (ajax) {
    $(document).ready(function () {

        $('#get_prev').on('click', function (e) {
            e.preventDefault();
            let data = {};
            data.attendance = !!($(this).is(':checked'));
            data.API = 'get_previous_attendance';
            data.guid_doc = $('#doc_attendance').val();
            $.ajax({
                url: 'ajax_lib.php',
                cache: false,
                data: data,
                method: 'GET',
                success: function (answer) {

                    answer = JSON.parse(answer);

                    if (answer) {
                        for (var i=0; i < answer.list_students.length; i++) {
                            console.log(answer.list_students[i]);
                            // $('input[name=' + answer.list_students[i].stud_guid +']').prop('checked', answer.list_students[i].attendance);
                            $('#a_' + answer.list_students[i].stud_guid).prop('checked', answer.list_students[i].attendance);
                            api('#a_' + answer.list_students[i].stud_guid);
                        }
                        /*answer.list_students.each(function (student) {

                            $('input[name]=' + student.stud_guid).prop('checked', student.attendance);

                        });*/
                    } else {
                        alert('произошла ошибка!');
                    }
                }
            });

        });

     /*   $('#doc_attendance').on('change', function (e) {

            let data = {};
            data.attendance = !!($(this).is(':checked'));
            data.API = 'get_previous_attendance';
            data.guid_doc = $('#doc_attendance').val();
            $.ajax({
                url: 'ajax_lib.php',
                cache: false,
                data: data,
                method: 'GET',
                success: function (answer) {

                    answer = JSON.parse(answer);

                    if (answer) {
                        for (var i=0; i < answer.list_students.length; i++) {
                            console.log(answer.list_students[i]);
                           // $('input[name=' + answer.list_students[i].stud_guid +']').prop('checked', answer.list_students[i].attendance);
                            $('#a_' + answer.list_students[i].stud_guid).prop('checked', answer.list_students[i].attendance);
                        }
                        /!*answer.list_students.each(function (student) {

                            $('input[name]=' + student.stud_guid).prop('checked', student.attendance);

                        });*!/
                    } else {
                        alert('произошла ошибка!');
                    }
                }
            });
            e.preventDefault();
        });*/
        function api(gh) {
            let data = {};
            data.attendance = !!($(gh).is(':checked'));
            data.API = 'set_attendance';
            data.guid_doc = $('#guid_doc').val();
            data.uid_student = $(gh).attr('attr-uid');
            $.ajax({
                url: 'ajax_lib.php',
                cache: false,
                data: data,
                method: 'GET',
                success: function (answer) {
                    // console.log(answer);
                    if (answer) {
                        //location.reload();
                    } else {
                        alert('произошла ошибка!');
                    }
                }
            });


        }


        $('input[type=checkbox]').on('change', function (e) {

            console.log(this);
            let data = {};
            data.attendance = !!($(this).is(':checked'));
            data.API = 'set_attendance';
            data.guid_doc = $('#guid_doc').val();
            data.uid_student = $(this).attr('attr-uid');
            $.ajax({
                url: 'ajax_lib.php',
                cache: false,
                data: data,
                method: 'GET',
                success: function (answer) {
                    // console.log(answer);
                    if (answer) {
                        //location.reload();
                    } else {
                        alert('произошла ошибка!');
                    }
                }
            });
            e.preventDefault();

        });

        $('#send_end').click(function () {
            let sendStruct = {};
            sendStruct.API = 'endSheet';
            sendStruct.GUIDSheet = $(this).val();
            //console.log(sendStruct);
            $.ajax({
                url: 'ajax_lib.php',
                cache: false,
                data: sendStruct,
                method: 'GET',
                success: function (answer, status) {
                    answerDecode = JSON.parse(answer);
                    console.log(answerDecode);
                    if (!answerDecode.closed) {
                        alert('Не все оценки заполнены!');
                    } else
                        location.reload();
                }
            })
        });

    })
})