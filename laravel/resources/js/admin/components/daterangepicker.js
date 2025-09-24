$('.daterange-btn').each(function() {
    const $input = $(this);
    const format = $input.data('format') || 'YYYY/MM/DD';

    $input.daterangepicker({
        autoUpdateInput: false,
        timePicker: true,
        timePicker24Hour: true,
        timePickerSeconds: true,
        locale: {
            format: format,
            cancelLabel: 'Clear'
        },
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    });

    $input.attr("placeholder", "choose time");

    $input.on('apply.daterangepicker', function(ev, picker) {
        $(this).val(`${picker.startDate.format(format)} - ${picker.endDate.format(format)}`);
    });

    $input.on('cancel.daterangepicker', function() {
        $(this).val('');
    });
});
