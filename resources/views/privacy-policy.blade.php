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
        .privacy-content {
            padding: 80px 0;
        }
        .privacy-content h2 {
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .privacy-content p {
            margin-bottom: 15px;
        }
    </style>

    <!-- PRIVACY POLICY -->
    <section id="privacy" class="privacy-content">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center" data-aos="fade-down">
                    <div class="section-title">
                        <h1 class="display-4 fw-semibold">Privacy Policy</h1>
                        <div class="line"></div>
                        <p class="lead">Last Updated: June 2023</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <h2>1. Introduction</h2>
                    <p>Daudsusu Bank ("we", "our", "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or use our services.</p>

                    <h2>2. Information We Collect</h2>
                    <p>We may collect personal information including but not limited to:</p>
                    <ul>
                        <li>Name, contact details, and identification documents</li>
                        <li>Financial information and transaction history</li>
                        <li>Device and usage data when you access our digital services</li>
                    </ul>

                    <h2>3. How We Use Your Information</h2>
                    <p>We use your information to:</p>
                    <ul>
                        <li>Provide and improve our banking services</li>
                        <li>Verify your identity and prevent fraud</li>
                        <li>Comply with legal and regulatory requirements</li>
                        <li>Communicate with you about your accounts and services</li>
                    </ul>

                    <h2>4. Data Security</h2>
                    <p>We implement robust security measures including encryption, access controls, and regular security audits to protect your personal information.</p>

                    <h2>5. Your Rights</h2>
                    <p>You have the right to:</p>
                    <ul>
                        <li>Access and request copies of your personal data</li>
                        <li>Request correction of inaccurate information</li>
                        <li>Object to certain processing activities</li>
                        <li>Request deletion of your data where applicable</li>
                    </ul>

                    <h2>6. Changes to This Policy</h2>
                    <p>We may update this policy periodically. The updated version will be indicated by a new "Last Updated" date.</p>

                    <h2>7. Contact Us</h2>
                    <p>For questions about this policy or your personal data, contact our Data Protection Officer at dpo@daudsusu.com or visit any of our branches.</p>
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
