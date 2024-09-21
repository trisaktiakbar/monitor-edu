<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MonitorEduSystem</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />


    <!-- Favicons -->
    <link href="/assets/{{ Auth::user()->role }}/img/favicon.png" rel="icon">
    <link href="/assets/{{ Auth::user()->role }}/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="/assets/{{ Auth::user()->role }}/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/{{ Auth::user()->role }}/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/{{ Auth::user()->role }}/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="/assets/{{ Auth::user()->role }}/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="/assets/{{ Auth::user()->role }}/vendor/quill/quill.bubble.css" rel="stylesheet">
    <link href="/assets/{{ Auth::user()->role }}/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="/assets/{{ Auth::user()->role }}/vendor/simple-datatables/style.css" rel="stylesheet">
    <link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />

    <!-- Template Main CSS File -->
    <link href="/assets/{{ Auth::user()->role }}/css/style.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <x-admin-teacher.shared.navbar></x-admin-teacher.shared.navbar>

    <x-admin-teacher.shared.sidebar></x-admin-teacher.shared.sidebar>


    <main id="main" class="main">
        {{ $slot }}
    </main>

    <x-admin-teacher.shared.footer></x-admin-teacher.shared.footer>
    <x-admin-teacher.shared.logout-modal></x-admin-teacher.shared.logout-modal>
    <x-admin-teacher.shared.btn-to-top></x-admin-teacher.shared.btn-to-top>



    <script src="/assets/{{ Auth::user()->role }}/vendor/apexcharts/apexcharts.min.js"></script>
    <script src="/assets/{{ Auth::user()->role }}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/{{ Auth::user()->role }}/vendor/chart.js/chart.umd.js"></script>
    <script src="/assets/{{ Auth::user()->role }}/vendor/echarts/echarts.min.js"></script>
    <script src="/assets/{{ Auth::user()->role }}/vendor/quill/quill.js"></script>
    <script src="/assets/{{ Auth::user()->role }}/vendor/simple-datatables/simple-datatables.js"></script>
    <script src="/assets/{{ Auth::user()->role }}/vendor/tinymce/tinymce.min.js"></script>
    <script src="/assets/{{ Auth::user()->role }}/vendor/php-email-form/validate.js"></script>
    <script src="/assets/{{ Auth::user()->role }}/vendor/dropzone/dropzone-min.js"></script>
    <script src="/assets/{{ Auth::user()->role }}/js/initialize-dropzone.js"></script>

    <script src="/assets/{{ Auth::user()->role }}/js/main.js"></script>


</body>

</html>
