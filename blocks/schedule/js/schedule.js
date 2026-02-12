require(['core/ajax'], function (ajax) {

    $('#download_attendance').on('click', function (e){

        window.location = '/blocks/schedule/ajax_lib.php?' +
            'VersionStatement=ФормаДляПреподавателя&API=attendance_teacher' +
            '&Semester='+$('#group_period').val()+'&edu_year='+$('#edu_year').val();

    });
    $('#download_attendance_stud').on('click', function (e){

        window.location = '/blocks/schedule/ajax_lib.php?' +
            'VersionStatement=ФормаДляСтудента&API=attendance_student' +
            '&Semester='+$('#group_period').val() +'&edu_year='+$('#edu_year').val();

    });
    $('#download_attendance_admin').on('click', function (e){

        window.location = '/blocks/schedule/ajax_lib.php?' +
            'VersionStatement=ФормаДляАдминистратора&API=attendance_admin' +
            '&Semester='+$('#group_period').val() +'&edu_year='+$('#edu_year').val();

    });
})