$(function() {
    $('.js-iswitch').on('change', function() {
        axios({
            method: 'POST',
            url: $(this).data('action'),
            data: {
                value: $(this).is(':checked') ? $(this).val() : null
            }
        }).then(function(res) {
            if (res.data.reload) {
                window.location.reload();
                return;
            }
        })
    })

    $('#js-checkAll').on('click', function() {
        const checked = $(this).is(':checked');
        $('.row-checkbox').prop('checked', checked);
        toggleActionButtons();
    })

    $('.row-checkbox').on('click', function() {
        toggleActionButtons();
        const allChecked = $('.row-checkbox').length === $('.row-checkbox:checked').length;
        $('#js-checkAll').prop('checked', allChecked);
    });

    $('.js-delete-btn').on('click', function() {
        const ids = $('.row-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        const action = $(this).data('action')
        AppAlert.confirm('Are you sure you want to delete?', () => {
            axios.post(action, { ids })
            .then(res => {
                if (res.data.data) {
                    AppAlert.success('Delete successful!', 'Noti', () => {
                        window.location.reload();
                    });
                } else {
                    AppAlert.error('An error occurred while deleting!');
                }
            })
            .catch(err => {
                console.error(err);
                AppAlert.error('An error occurred while deleting!');
            });
        });
    })

    function toggleActionButtons() {
        const anyChecked = $('.row-checkbox:checked').length > 0;

        if (anyChecked) {
            $('#actionBtn').hide();
            $('.js-delete-btn').show();
        } else {
            $('#actionBtn').show();
            $('.js-delete-btn').hide();
        }
    }
})
