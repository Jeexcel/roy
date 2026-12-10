<!doctype html>
<html lang="en">
@include('layouts.navbar.guest')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        .terms-content {
            padding: 80px 0;
            color: #000000; /* Black text */
        }
        .terms-content h2 {
            margin-top: 30px;
            margin-bottom: 15px;
            color: #000000; /* Black text */
        }
        .terms-content p, .terms-content li {
            color: #000000; /* Black text */
            margin-bottom: 15px;
        }
    </style>

    <!-- TERMS AND CONDITIONS -->
    <section id="terms" class="terms-content">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center" data-aos="fade-down">
                    <div class="section-title">
                        <h1 class="display-4 fw-semibold">Terms and Conditions</h1>
                        <div class="line"></div>
                        <p class="lead">Last Updated: June 2023</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <h2>1. Acceptance of Terms</h2>
                    <p>By accessing or using Daudsusu Bank's services, you agree to be bound by these Terms and Conditions.</p>

                    <h2>2. Account Terms</h2>
                    <ul>
                        <li>You must be at least 18 years old to open an account</li>
                        <li>You are responsible for maintaining the confidentiality of your account credentials</li>
                        <li>You must provide accurate and complete information</li>
                    </ul>

                    <h2>3. Services</h2>
                    <p>Daudsusu Bank provides banking services including but not limited to:</p>
                    <ul>
                        <li>Savings and current accounts</li>
                        <li>Loans and credit facilities</li>
                        <li>Money transfer services</li>
                        <li>Online banking services</li>
                    </ul>

                    <h2>4. Fees and Charges</h2>
                    <p>All applicable fees and charges will be disclosed to you before you use a service. We reserve the right to modify fees with prior notice.</p>

                    <h2>5. Limitation of Liability</h2>
                    <p>Daudsusu Bank shall not be liable for any indirect, incidental, or consequential damages arising from the use of our services.</p>

                    <h2>6. Amendments</h2>
                    <p>We may modify these terms at any time. Continued use of our services constitutes acceptance of the modified terms.</p>

                    <h2>7. Governing Law</h2>
                    <p>These terms shall be governed by and construed in accordance with the laws of Ghana.</p>

                    <h2>8. Contact Information</h2>
                    <p>For questions about these terms, please contact us at support@daudsusu.com or visit any of our branches.</p>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script> 
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @include('layouts.footer')
