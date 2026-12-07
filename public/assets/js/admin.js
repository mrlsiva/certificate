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

    // Delegated so rows DataTables draws later are covered too.
    $(document).on('submit', '.js-delete-form', function (e) {
        e.preventDefault();
        var form = this;

        Swal.fire({
            title: 'Are you sure?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it',
            confirmButtonColor: '#dc3545',
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    $(document).on('change', '.js-toggle-status', function () {
        var url = $(this).data('url');
        var checkbox = $(this);

        $.ajax({
            url: url,
            method: 'POST',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: res.status ? 'Activated' : 'Deactivated',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                });
            },
            error: function () {
                checkbox.prop('checked', !checkbox.prop('checked'));
                Swal.fire('Error', 'Unable to update status.', 'error');
            },
        });
    });

    $('#sidebarToggle').on('click', function () {
        $('.admin-sidebar').toggleClass('show');
    });
});

function initCKEditor(selector) {
    document.querySelectorAll(selector).forEach(function (el) {
        if (el.dataset.ckeditorInitialized) {
            return;
        }
        el.dataset.ckeditorInitialized = 'true';
        ClassicEditor.create(el, { licenseKey: 'GPL' }).catch(function (error) {
            console.error(error);
        });
    });
}
