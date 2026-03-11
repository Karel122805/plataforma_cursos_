<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>deei</title>

    <link rel="stylesheet" href="{{ asset('css/inicio/main.css') }}">
</head>
<body class="index">
    <div id="page-wrapper">
        <header id="header" class="alt">
            <h1 id="logo">
                <a href="{{ url('/') }}">
                    <span>deei</span>
                </a>
            </h1>

            <nav id="nav">
                <ul>
                    @include('partials.navigations.'.\App\User::navigation())
                </ul>
            </nav>
        </header>

        <section id="banner">
            <div class="inner">
                <header>
                    <h2>deei</h2>
                </header>
            </div>
        </section>

        @include('partials.footer')
    </div>

    <script src="{{ asset('js/inicio/jquery.min.js') }}"></script>
    <script src="{{ asset('js/inicio/jquery.dropotron.min.js') }}"></script>
    <script src="{{ asset('js/inicio/jquery.scrolly.min.js') }}"></script>
    <script src="{{ asset('js/inicio/jquery.scrollgress.min.js') }}"></script>
    <script src="{{ asset('js/inicio/skel.min.js') }}"></script>
    <script src="{{ asset('js/inicio/util.js') }}"></script>
    <script src="{{ asset('js/inicio/main.js') }}"></script>
</body>
</html>