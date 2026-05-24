<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>404 Not Found</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('template/src/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/src/assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('template/src/assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('template/src/assets/vendors/font-awesome/css/font-awesome.min.css') }}">

    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('template/src/assets/css/style.css') }}">

    <!-- favicon -->
    <link rel="shortcut icon" href="{{ asset('template/src/assets/images/favicon.png') }}" />
</head>

<body>

<div class="container-scroller">

    <div class="container-fluid page-body-wrapper full-page-wrapper">

        <div class="content-wrapper d-flex align-items-center text-center error-page bg-danger">

            <div class="row flex-grow">

                <div class="col-lg-7 mx-auto text-white">

                    <div class="row align-items-center d-flex flex-row">

                        <div class="col-lg-6 text-lg-right pr-lg-4">
                            <h1 class="display-1 mb-0">404</h1>
                        </div>

                        <div class="col-lg-6 error-page-divider text-lg-left pl-lg-4">
                            <h2>SORRY!</h2>

                            <h3 class="font-weight-light">
                                The page you’re looking for was not found.
                            </h3>
                        </div>

                    </div>

                    <div class="row mt-5">

                        <div class="col-12 text-center mt-xl-2">

                            <a href="{{ url('/') }}"
                               class="text-white font-weight-medium">

                                Back to home
                            </a>

                        </div>

                    </div>

                    <div class="row mt-5">

                        <div class="col-12 mt-xl-2">

                            <p class="text-white font-weight-medium text-center">
                                Copyright &copy; {{ date('Y') }} All rights reserved.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- plugins:js -->
<script src="{{ asset('template/src/assets/vendors/js/vendor.bundle.base.js') }}"></script>

<!-- inject:js -->
<script src="{{ asset('template/src/assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('template/src/assets/js/misc.js') }}"></script>
<script src="{{ asset('template/src/assets/js/settings.js') }}"></script>
<script src="{{ asset('template/src/assets/js/todolist.js') }}"></script>
<script src="{{ asset('template/src/assets/js/jquery.cookie.js') }}"></script>

</body>
</html>