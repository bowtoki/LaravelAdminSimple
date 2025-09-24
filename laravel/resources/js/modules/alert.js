import Swal from 'sweetalert2';

window.AppAlert = {
    success(message = 'Success!', title = 'Noti', callback = null) {
        Swal.fire({
            title: title,
            text: message,
            icon: 'success',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed && typeof callback === 'function') {
                callback();
            }
        });
    },

    error(message = 'An error occurred.!', title = 'Noti') {
        Swal.fire({
            title: title,
            text: message,
            icon: 'error',
            confirmButtonText: 'Close'
        });
    },

    confirm(message = 'Are you sure??', callback) {
        Swal.fire({
            title: 'Confirm',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oke',
            cancelButtonText: 'Exit'
        }).then((result) => {
            if (result.isConfirmed && typeof callback === "function") {
                callback();
            }
        });
    }
};
