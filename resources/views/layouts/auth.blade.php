<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="description" content="IDSpeaker - {{ __('main.Sign_In') }}">

	<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/images/icon.png') }}">
	<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/icon.png') }}">

	<link href="https://fonts.googleapis.com/css?family=Work+Sans:400,500,600,700&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css">
	<link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}" type="text/css">
	<link rel="stylesheet" href="{{ asset('assets/css/custom-global.css') }}" type="text/css">

	<title>{!! option('SiteTitle', 'IDSpeaker') !!} - {{ __('main.Sign_In') }}</title>

	@yield('css')
</head>
<body class="page-login @yield('body_class')">
	@yield('content')

	<script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
	<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
	@yield('scripts')
</body>
</html>
