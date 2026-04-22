<!-- ======= Footer ======= -->
<footer id="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 col-md-6">
                    <div class="footer-info">
                        <h3>DigiPharma</h3>
                        <p>Your trusted healthcare & pharmacy partner.</p>
                        <p>
                            Chauthe, Pokhara <br>
                            Nepal<br><br>
                            <strong>Phone:</strong> +977 61-123456<br>
                            <strong>Email:</strong> info@digipharma.com<br>
                        </p>
                        <div class="social-links mt-3">
                            <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
                            <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
                            <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
                            <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ url('/') }}">Home</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ url('/about') }}">About Us</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ url('/shop') }}">Shop</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ url('/department') }}">Departments</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ url('/doctor') }}">Doctors</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6 footer-links">
                    <h4>Services</h4>
                    <ul>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ url('/appointment') }}">Appointments</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ url('/shop') }}">Medicine</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 footer-links">
                    <h4>About DigiPharma</h4>
                    <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem; line-height: 1.7;">
                        DigiPharma combines healthcare appointments with an online pharmacy,
                        making it easy for patients to book appointments, get prescriptions,
                        and purchase medicines all in one place.
                    </p>
                </div>

            </div>
        </div>
    </div>

    <div class="container">
        <div class="copyright">
            &copy; {{ date('Y') }} <strong><span>DigiPharma</span></strong>. All Rights Reserved
        </div>
    </div>
</footer><!-- End Footer -->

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
