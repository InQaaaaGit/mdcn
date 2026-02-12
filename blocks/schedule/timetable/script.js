function init() {
    
    scheduler.config.xml_date = "%Y-%m-%d %H:%i";
    scheduler.config.prevent_cache = true;
    scheduler.config.readonly = true;
    scheduler.config.mark_now = true;
    scheduler.config.multi_day = true;

    scheduler.xy.bar_height = 75;

    scheduler.config.lightbox.sections = [
        {name: "description", height: 130, map_to: "text", type: "textarea", focus: true},
        {name: "location", height: 43, type: "textarea", map_to: "details"},
        {name: "time", height: 72, type: "time", map_to: "auto"}
    ];
    scheduler.config.first_hour = 8;
    scheduler.config.last_hour = 19;

    scheduler.config.limit_time_select = true;
    scheduler.locale.labels.section_location = "Location";
    scheduler.config.hour_size_px = 150;
    

    //scheduler.config.separate_short_events = true;
    scheduler.templates.week_date_class = function (start, today) {

        if (start.getDay() == 0 || start.getDay() == 6)

            return "weekday";

        return "";
    };
    scheduler.templates.month_date_class = function (date) {

        if (date.getDay() == 0 || date.getDay() == 6)

            return "weekday_month";

        return "";
    };

/*     scheduler.createTimelineView({
        //...
        x_step: 1,
        x_size: 12,
        //...
      }); */
    scheduler.templates.event_class = function (start, end, event) {
        var css = "";

        if (event.subject) // if event has subject property then special class should be assigned
            css += "event_" + event.subject;

        if (event.id == scheduler.getState().select_id) {
            css += " selected";
        }
        return css; // default return
    };

    var subject = [
        {key: '', label: 'Appointment'},
        {key: 'practice', label: 'Practice'}
    ];

    /*require(['core/config'], function(mdlcfg) {
            console.log(mdlcfg.wwwroot); // outputs the wwwroot of moodle to console

    });*/
    scheduler.config.show_loading = true;
    scheduler.init('scheduler_here', new Date(), "week");
    scheduler.load("/blocks/schedule/timetable/handler.php", "json");
    /*var dp = new dataProcessor("https://wp2.ssla.ru/blocks/schedule/timetable/handler.php");
    dp.init(scheduler);
    dp.enableDebug(true);
    dp.attachEvent("onAfterUpdate", function(id, action, tid, response){
        alert(response);
        console.log(response);
        if(action == "error"){
           //alert(a);
        }
    });*/

}
