
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Explore') | Seriescope</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous">

    <link
        rel="stylesheet"
        href="{{ asset('css/seriescope.css') }}">

</head>

<body>

    <header class="site-navbar">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center">

                <a
                    class="brand"
                    href="{{ route('serial.index') }}">

                    Series<span>cope.</span>

                </a>

                <a
                    class="nav-item-link"
                    href="{{ route('serial.index') }}">

                    Explore

                </a>

            </div>

        </div>
    </header>

    <main class="container">

        @yield('content')

    </main>

    <footer class="site-footer">

        <div class="container py-4">

            <div class="row align-items-center g-3">

                <div class="col-md-6">

                    <div class="brand fs-5 mb-1">
                        Series<span>cope.</span>
                    </div>

                    <p class="mb-0">
                        Discover Your Next Series.
                    </p>

                </div>

                <div class="col-md-6 text-md-end">

                    <p class="mb-1">

                        Data provided by

                        <a href="https://www.tvmaze.com/">
                            TVmaze
                        </a>

                    </p>

                    <p class="mb-1">

                        Licensed under

                        <a href="https://creativecommons.org/licenses/by-sa/4.0/">
                            CC BY-SA 4.0
                        </a>

                    </p>

                    <p class="mb-0">
                        TVmaze data displayed for educational purposes.
                    </p>

                </div>

            </div>

        </div>

    </footer>

</body>
</html>
