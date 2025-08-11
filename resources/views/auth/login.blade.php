<html lang="en"
    class="wf-publicsans-n3-active wf-publicsans-n7-active wf-publicsans-n5-active wf-publicsans-n6-active wf-publicsans-n4-active wf-simplelineicons-n4-active wf-fontawesome5solid-n4-active wf-fontawesome5regular-n4-active wf-fontawesome5brands-n4-active wf-active">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login Admin Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport">
    <link rel="icon" href="assets/img/kaiadmin/favicon.ico" type="image/x-icon">

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Public+Sans:300,400,500,600,700" media="all">
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.min.css') }}" media="all">
    <script>
        WebFont.load({
            google: {
                "families": ["Public Sans:300,400,500,600,700"]
            },
            custom: {
                "families": ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands",
                    "simple-line-icons"
                ],
                urls: ['assets/css/fonts.min.css']
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}">
</head>

<body class="login">

    <div class="wrapper wrapper-login wrapper-login-full p-0">
        <div
            class="login-aside w-50 d-flex flex-column align-items-center justify-content-center text-center bg-secondary-gradient">
            <img src="{{ asset('assets/img/logo_PLN-01.png') }}" alt="" style="width: 20%" srcset=""
                class="rounded mx-auto d-block">
            <h1 class="title fw-bold text-white mb-3">PT PLN Nusantara Power Unit Pembangkitan Minahasa | PT PLN NP UP
                Minahasa | UPMH</h1>
            <p class="subtitle text-white op-7">"Listrik Untuk Kehidupan Yang Lebih Baik"</p>
        </div>
        <div class="login-aside w-50 d-flex align-items-center justify-content-center bg-white">
            <div class="container container-login container-transparent animated fadeIn" style="display: block;">
                <h3 class="text-center">Login Aplikasi Inventaris <br>PT PLN Nusantara Power Unit Pembangkitan Minahasa
                </h3>
                <form action="{{ route('login') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="login-form">
                        <div class="form-group">
                            <label for="username"><b>Email</b></label>
                            <input name="email" type="text" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror" required="">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password"><b>Password</b></label>
                            {{-- <a href="#" class="link float-end">Forget Password ?</a> --}}
                            <div class="position-relative">
                                <input name="password" type="password"
                                    class="form-control  @error('password') is-invalid @enderror" required="">
                                <div class="show-password">
                                    <i class="icon-eye"></i>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group form-action-d-flex mb-3">

                            <button type="submit" class="btn btn-secondary w-100 float-end mt-3 mt-sm-0 fw-bold">Sign
                                In</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>

    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

</body>

</html>
