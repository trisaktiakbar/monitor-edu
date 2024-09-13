<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MonitorEduSystem</title>

    <meta name="description" content="" />

    <link rel="icon" type="image/x-icon" href="/assets/student/img/favicon/favicon.ico" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="/assets/student/vendor/fonts/boxicons.css" />

    <link rel="stylesheet" href="/assets/student/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="/assets/student/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="/assets/student/css/demo.css" />

    <link rel="stylesheet" href="/assets/student/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="/assets/student/vendor/libs/apex-charts/apex-charts.css" />

    <link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />

    <script src="/assets/student/vendor/js/helpers.js"></script>

    <script src="/assets/student/js/config.js"></script>
</head>

<body>

    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <x-student.sidebar></x-student.sidebar>

            <div class="layout-page">

                <x-student.navbar></x-student.navbar>

                <div class="content-wrapper">

                    <div class="container-xxl flex-grow-1 container-p-y">
                        {{ $slot }}
                    </div>

                    <x-student.footer></x-student.footer>
                    <x-student.logout-modal></x-student.logout-modal>


                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <x-student.btn-to-top></x-student.btn-to-top>

    <script src="/assets/student/vendor/libs/jquery/jquery.js"></script>
    <script src="/assets/student/vendor/libs/popper/popper.js"></script>
    <script src="/assets/student/vendor/js/bootstrap.js"></script>
    <script src="/assets/student/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="/assets/student/vendor/js/menu.js"></script>

    <script src="/assets/student/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="/assets/student/vendor/libs/dropzone/dropzone-min.js"></script>

    <script src="/assets/student/js/main.js"></script>

    <script src="/assets/student/js/dashboards-analytics.js"></script>

    <script async defer src="https://buttons.github.io/buttons.js"></script>

    <script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
    <script src="/assets/student/js/initialize-dropzone.js"></script>

</body>

</html>
