var ts_editor_schedule = {};
ts_editor_schedule.elem = {
    "mode": jQuery("#ero_schedule_mode"),
    "interval_value": jQuery("#ero_schedule_interval"),
    "interval_value_parent": jQuery("#ero_schedule_interval").parent().parent(),
    "manual_value": jQuery(".mbsc-manual-value"),
    "manual_value_parent": jQuery(".mbsc-manual-value").parent().parent().parent().parent(),
}
ts_editor_schedule.hide_interval_value = function(){
    this.elem.interval_value_parent.hide();
}
ts_editor_schedule.show_interval_value = function(){
    this.elem.interval_value_parent.show();
}
ts_editor_schedule.hide_manual_value = function(){
    this.elem.manual_value_parent.hide();
}
ts_editor_schedule.show_manual_value = function(){
    this.elem.manual_value_parent.show();
}
ts_editor_schedule.events = function(){
    this.elem.mode.on('change', function(){
        var value = ts_editor_schedule.elem.mode.val();
        if(value == "interval"){
            ts_editor_schedule.hide_manual_value();
            ts_editor_schedule.show_interval_value();
        }else if(value == "manual"){
            ts_editor_schedule.hide_interval_value();
            ts_editor_schedule.show_manual_value();
        }else{
            ts_editor_schedule.hide_interval_value();
            ts_editor_schedule.hide_manual_value();
        }
    });
    this.elem.mode.trigger('change');
}

ts_editor_schedule.hide_interval_value();
ts_editor_schedule.hide_manual_value();
ts_editor_schedule.events();