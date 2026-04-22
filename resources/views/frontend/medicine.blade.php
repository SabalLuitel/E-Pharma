<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Report</title>

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('frontend/assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/animate.css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('frontend/assets/css/style.css') }}" rel="stylesheet">
    {{-- Toaster --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css"
        integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .header {
            font-size: 28px;
            color:
        }
    </style>
</head>

<body>

    <section>
        <div class="container border border -dark border-2 rounded-3 p-3 shadow">
            <div class="header text-center">
                <h2>DigiPharma</h2>
            </div>
            <div class="body">

                <h5>Appointment Of:
                    <span>{{ $report['name'] }}</span>
                </h5>
                <h5>Age:<span>{{ $report['age'] }}</span></h5>
                <h5>Gender:<span>{{ $report['gender'] }}</span></h5>
                <hr>
                <h4 class="mt-2">Test Report</h4>

                @if (isset($report['test']))
                    <h5>Test:

                        <span>{{ $report['test'] }}</span>

                    </h5>
                    <h5>Result:

                        <span>{{ $report['result'] }}</span>

                    </h5>
                    <h5>Ref_range:

                        <span>{{ $report['ref_range'] }}</span>

                    </h5>
                @endif
                <hr>
                @if (isset($report['diagnosis']))
                    <h4 class="mt-2">Prescriptions</h4>
                    <h5>Diagnosed:

                        <span style="font-style: italic;"> {{ $report['diagnosis'] }}</span>

                    </h5>
                    <h5>Medications:

                        <span>{{ $report['medication'] }}</span>

                    </h5>
                    <h5>Instructions:

                        <span>{{ $report['instruction'] }}</span>

                    </h5>
                @endif

            </div>
        </div>
    </section>



    <div id="preloader"></div>
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        @if (session('success'))
            toastr.success('{{ session('success') }}')
        @endif
        @if (session('error'))
            toastr.error('{{ session('error') }}')
        @endif
    </script>
    <!-- Vendor JS Files -->
    <script src="{{ asset('frontend/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('frontend/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/vendor/php-email-form/validate.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('frontend/assets/js/main.js') }}"></script>

</body>

</html>
