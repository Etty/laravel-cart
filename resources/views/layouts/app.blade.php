<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{$title ?? 'Online Store'}}</title>
    <meta name="description" content="{{$description ?? 'Online Store'}}"/>
    <meta name="keywords" content="{{$keywords ?? 'store, online, buy stuff'}}"/>

    <!-- Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.4.0/css/font-awesome.min.css" rel='stylesheet'
          type='text/css'>
    <link href="https://fonts.googleapis.com/css?family=Lato:100,300,400,700" rel='stylesheet' type='text/css'>

    <!-- Styles -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Lato';
        }

        .fa-btn {
            margin-right: 6px;
        }
    </style>
</head>
<body id="app-layout">
<nav class="navbar navbar-default">
    <div class="container">
        <div class="navbar-header">
            <!-- Collapsed Hamburger -->
            <button type="button" class="navbar-toggle collapsed"
                    data-toggle="collapse"
                    data-target="#spark-navbar-collapse">
                <span class="sr-only">Toggle Navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>

            <!-- Branding Image -->
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ URL::to('images/logo.png') }}" alt="Online Store" style="max-height: 30px;">
            </a>
        </div>

        <div class="collapse navbar-collapse" id="spark-navbar-collapse">
            <!-- Right Side Of Navbar -->
            <ul class="nav navbar-nav navbar-right">
                <!-- Minicart -->
                @include('layouts.minicart')

                <!-- Authentication Links -->
                @guest
                    <li><a href="{{ url('/mock-login') }}">Login with Test User</a></li>
                @endguest

                @auth
                    <li><a href="#">Welcome, {{ auth()->user()->name }}</a></li>
                    <li>
                        <a href="{{ url('/logout') }}">
                            <i class="fa fa-btn fa-sign-out"></i> Logout
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(Session::has('message'))
    <div class="container">
        <div class="alert alert-info">
            {{ Session::get('message') }}
        </div>
    </div>
@endif

@yield('content')

<!-- JavaScripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

@stack('scripts')
@yield('scripts')
</body>
</html>
