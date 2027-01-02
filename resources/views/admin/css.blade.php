
@php
    $adminPath = asset('admin_css');
@endphp

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Dark Bootstrap Admin</title>

    <meta name="description" content="Admin Dashboard">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ $adminPath }}/vendor/bootstrap/css/bootstrap.min.css">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="{{ $adminPath }}/vendor/font-awesome/css/font-awesome.min.css">

    <!-- Custom Font Icons -->
    <link rel="stylesheet" href="{{ $adminPath }}/css/font.css">

    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Muli:300,400,700">

    <!-- Theme Stylesheet -->
    <link rel="stylesheet" href="{{ $adminPath }}/css/style.default.css" id="theme-stylesheet">

    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="{{ $adminPath }}/css/custom.css">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ $adminPath }}/img/favicon.ico">

    <!-- Browser Compatibility -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
