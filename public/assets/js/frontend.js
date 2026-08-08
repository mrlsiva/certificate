$(function () {
    if (window.flashMessages) {
        window.flashMessages.forEach(function (message) {
            Swal.fire({
                icon: message.type,
                title: message.text,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        });
    }
});
