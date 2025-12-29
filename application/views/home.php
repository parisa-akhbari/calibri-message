<?php if ($show_change_password_notification): ?>
    <script>
        function openChangePasswordTab() {
            add_tab('تغییر کلمه عبور',"<?= $change_password_url ?>")
        }
        $(document).ready(function (){

            let url = "<a href='#' onclick='openChangePasswordTab()'>تغییر کلمه عبور</a>"
            $.growl({
                message: 'از آخرین باری که رمز عبور خود را تغییر داده اید، بیش از ' + <?= $expire_password_time ?> + ' روز گذشته است ' + url
            }, {
                type: 'warning',
                allow_dismiss: true,
                label: 'Cancel',
                className: 'btn-xs btn-inverse',
                placement: {
                    from: 'bottom',
                    align: 'right'
                },
                delay: 30 * 1000,
                animate: {
                    enter: 'animated fadeInRight',
                    exit: 'animated fadeOutRight'
                },
                offset: {
                    x: 30,
                    y: 30
                }
            });
        })
    </script>
<?php endif ?>
