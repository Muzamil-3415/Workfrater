<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- links and scripts -->


    <title>E-commerce Platforms | Workfrater</title>

    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
        integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/animate.css">    
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/slick-theme.css">
    <link rel="stylesheet" href="css/utils.css">
    <link rel="stylesheet" href="css/ui-elements.css">
    <link rel="stylesheet" href="css/bootstrap-overrides.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/responsive.css">

    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js"
        integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous">
    </script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>

    <script type="text/javascript" src="js/wow.min.js"></script>
    <script type="text/javascript" src="js/slick.min.js"></script>
    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>

</head>

<body>

    @include('header')

    <!-- Banner Section -->
    <section class="online-test-banner-section section-padding bg-white position-relative text-white">
        <div class="bg-video-layer">
            <video src="videos/coding-video.mp4" autoplay="" loop="" muted=""></video>
        </div>
        <div class="container">
            <div class="w-100 mb-5 pb-5">
                <h1 class="text-center mb-5">E-commerce platforms</h1>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h3 class="mb-0">
                            <span class="text-secondary">{{ getJsonLocalization('e-commerce-platforms', 'number_of_exams') }}</span> 0
                        </h3>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h4 class="mb-0">
                            <span class="text-secondary">{{ getJsonLocalization('e-commerce-platforms', 'most_popular_exam') }}</span> E-commerce platforms
                        </h4>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h3 class="mb-0">
                            <span class="text-secondary">{{ getJsonLocalization('e-commerce-platforms', 'users_who_tries') }}</span> 0
                        </h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <h3 class="mb-0">
                            <span class="text-secondary">{{ getJsonLocalization('e-commerce-platforms', 'number_of_job_offers') }}</span> 0
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="slider-box">
            <div class="wf-logo-slider">
                <div class="slider-slide">
                    <div class="logo-box">
                        <img src="images/icons/tech-icons/bigcommerce.png" class="single-logo" alt="img" />
                        <h6>BigCommerce</h6>
                    </div>
                </div>
                <div class="slider-slide">
                    <div class="logo-box">
                        <img src="images/icons/tech-icons/ecwid.png" class="single-logo" alt="img" />
                        <h6>Ecwid</h6>
                    </div>
                </div>
                <div class="slider-slide">
                    <div class="logo-box">
                        <img src="images/icons/tech-icons/magento.png" class="single-logo" alt="img" />
                        <h6>Magento</h6>
                    </div>
                </div>
                <div class="slider-slide">
                    <div class="logo-box">
                        <img src="images/icons/tech-icons/shopify.png" class="single-logo" alt="img" />
                        <h6>Shopify</h6>
                    </div>
                </div>
                <div class="slider-slide">
                    <div class="logo-box">
                        <img src="images/icons/tech-icons/squarespace.png" width="100" class="single-logo" alt="img" />
                        <h6>Squarespace</h6>
                    </div>
                </div>
                <div class="slider-slide">
                    <div class="logo-box">
                        <img src="images/icons/tech-icons/weebly.png" width="100" class="single-logo" alt="img" />
                        <h6>Weebly</h6>
                    </div>
                </div>
                <div class="slider-slide">
                    <div class="logo-box">
                        <img src="images/icons/tech-icons/wix.png" width="100" class="single-logo" alt="img" />
                        <h6>Wix</h6>
                    </div>
                </div>
                <div class="slider-slide">
                    <div class="logo-box">
                        <img src="images/icons/tech-icons/woocommerce.png" width="100" class="single-logo" alt="img" />
                        <h6>WooCommerce</h6>
                    </div>
                </div>
                <div class="slider-slide">
                    <div class="logo-box">
                        <img src="images/icons/tech-icons/zyro.png" width="100" class="single-logo" alt="img" />
                        <h6>Zyro</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container">
            <div class="section-title-area text-center mx-auto">
                <h2 class="text-center stylish-heading wow fadeIn" data-wow-delay="0s" data-wow-duration="1s">
                    {{ getJsonLocalization('e-commerce-platforms', 'e_commerce_platforms') }}
                </h2>
            </div>
            <div class="mb-5">
                <p>{{ getJsonLocalization('e-commerce-platforms', 'page_description') }}</p>
                <ol>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'fast_setup_process') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'fast_setup_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'customization_flexibility') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'customization_flexibility_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'security') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'security_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'community_support') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'community_support_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'multi_channel_selling') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'multi_channel_selling_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'user_friendly_interfaces') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'user_friendly_interfaces_description') }}</li>
                </ol>
                <p>{{ getJsonLocalization('e-commerce-platforms', 'popular_platforms_description') }}</p>
                <p>{{ getJsonLocalization('e-commerce-platforms', 'recommendation_for_exam') }}</p>
                <p>{{ getJsonLocalization('e-commerce-platforms', 'exam_monitoring_description') }}</p>
                <h4>{{ getJsonLocalization('e-commerce-platforms', 'methods_for_sending_exams') }}</h4>
                <p>{{ getJsonLocalization('e-commerce-platforms', 'methods_for_sending_exams_description') }}</p>

                <ol>
                    <li>
                        <b>{{ getJsonLocalization('e-commerce-platforms', 'job_offer') }}</b>: {{ getJsonLocalization('e-commerce-platforms', 'job_offer_description') }}
                    </li>
                    <li>
                        <b>{{ getJsonLocalization('e-commerce-platforms', 'email') }}</b>: {{ getJsonLocalization('e-commerce-platforms', 'email_description') }}
                    </li>
                    <li>
                        <b>{{ getJsonLocalization('e-commerce-platforms', 'direct_messaging') }}</b>: {{ getJsonLocalization('e-commerce-platforms', 'direct_messaging_description') }}
                    </li>
                </ol>
                <p>{{ getJsonLocalization('e-commerce-platforms', 'exam_link_info_part1') }} <a href="http://workfrater.phill/search-an-online-test" class="no-decoration text-secondary">{{ getJsonLocalization('e-commerce-platforms', 'exam_link_info_link') }}</a>. {{ getJsonLocalization('e-commerce-platforms', 'exam_link_info_part2') }}</p>
                <h4>{{ getJsonLocalization('e-commerce-platforms', 'exam_structure') }}</h4>
                <p>{{ getJsonLocalization('e-commerce-platforms', 'exam_structure_description') }}</p>
                <p>{{ getJsonLocalization('e-commerce-platforms', 'real_questions') }}</p>
                <ol class="mb-4">
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'store_setup') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'store_setup_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'product_management') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'product_management_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'payment_checkout') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'payment_checkout_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'order_customer_management') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'order_customer_management_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'seo_marketing') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'seo_marketing_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'security2') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'security_description2') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'plugins_extensions') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'plugins_extensions_description') }}</li>
                    <li><b>{{ getJsonLocalization('e-commerce-platforms', 'analytics_reporting') }}</b> – {{ getJsonLocalization('e-commerce-platforms', 'analytics_reporting_description') }}</li>
                </ol>
                <h4>{{ getJsonLocalization('e-commerce-platforms', 'ecommerce_fundamentals_section') }}</h4>
                <p>{{ getJsonLocalization('e-commerce-platforms', 'ecommerce_fundamentals_section_description') }}</p>
                <ul class="mb-4 ps-4">
                    <li>{{ getJsonLocalization('e-commerce-platforms', 'product_listings') }}</li>
                    <li>{{ getJsonLocalization('e-commerce-platforms', 'pricing_strategies') }}</li>
                    <li>{{ getJsonLocalization('e-commerce-platforms', 'shopping_cart') }}</li>
                    <li>{{ getJsonLocalization('e-commerce-platforms', 'customer_engagement') }}</li>
                    <li>{{ getJsonLocalization('e-commerce-platforms', 'sales_analytics') }}</li>
                </ul>
                <p>{{ getJsonLocalization('e-commerce-platforms', 'recommendation_for_ecommerce_test_part1') }} <b>{{ getJsonLocalization('e-commerce-platforms', 'strongly_recommend') }}</b> {{ getJsonLocalization('e-commerce-platforms', 'recommendation_for_ecommerce_test_part2') }} <b>{{ getJsonLocalization('e-commerce-platforms', 'basic_ecommerce_assessment') }}</b> {{ getJsonLocalization('e-commerce-platforms', 'recommendation_for_ecommerce_test_part3') }}</p>

            </div>
            <div class="wow fadeIn" data-wow-delay="0s" data-wow-duration="1s">
                <video src="videos/technologies-videos.mp4" class="w-100" autoplay="" loop="" muted=""></video>
            </div>
        </div>
    </section>

    <!-- Exams Icons section -->
    <section class="section-padding bg-white border-top overflow-hidden bg-lightgrey">
        <div class="container">
            <div class="container-medium px-0">
                <form id="searchjobs" class="mb-4 mb-md-5 wow fadeIn" data-wow-delay="0s" data-wow-duration="1s" action="{{ route('viewjobs') }}" method="get">
                    <div class="position-relative">
                        <input type="text" class="form-select exam_search" id="exam_search" name="exam_search" placeholder="{{ getJsonLocalization('index', 'search-an-exam') }}" onkeyup="suggestSearch(this.value)" />
                        <div id="result" class="list-group suggested-search position-absolute w-100"></div>
                    </div>
                </form>
            </div>
            <div class="services-boxes-container mx-auto">
                <a href="/exam-big-commerce" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/bigcommerce.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">BigCommerce</h6>
                </a>
                <a href="/exam-ecwid" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/ecwid.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Ecwid</h6>
                </a>
                <a href="/exam-magento" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/magento.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Magento</h6>
                </a>
                <a href="/exam-shopify" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/shopify.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Shopify</h6>
                </a>
                <a href="/exam-squarespace" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/squarespace.png" width="100" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Squarespace</h6>
                </a>
                <a href="/exam-weebly" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/weebly.png" width="100" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Weebly</h6>
                </a>
                <a href="/exam-wix" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/wix.png" width="100" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Wix</h6>
                </a>
                <a href="/exam-woocommerce" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/woocommerce.png" width="100" class="service-icon" alt="img" />
                    <h6 class="service-box-title">WooCommerce</h6>
                </a>
                <a href="/exam-zyro" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/zyro.png" width="100" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Zyro</h6>
                </a>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container">
            <div class="section-title-area text-center mx-auto">
            <h2 class="text-center wow fadeIn" data-wow-delay="0s" data-wow-duration="1s">
                {{ getJsonLocalization('e-commerce-platforms', 'use_our_automatic_exams_part1') }}<br/>
                {{ getJsonLocalization('e-commerce-platforms', 'use_our_automatic_exams_part2') }}
            </h2>
            </div>
            <div class="wow fadeIn" data-wow-delay="0s" data-wow-duration="1s">
                <video src="videos/workfrater-1.mp4" controls class="w-100"></video>
            </div>
        </div>
    </section>

    <!-- Our most popular exams section -->
    <section class="section-padding bg-white overflow-hidden">
        <div class="container">
            <div class="section-title-area text-center mx-auto">
                <h2 class="text-center mb-3 wow fadeInRight" data-wow-delay="0s" data-wow-duration="1s">{{ getJsonLocalization('index', 'our most popular tests') }}</h2>
                <div class="description wow fadeInRight" data-wow-delay="0s" data-wow-duration="1s">
                    <p>{{ getJsonLocalization('index', 'our most popular tests - desc') }}</p>
                </div>
            </div>
            <div class="services-boxes-container mx-auto">
                <a href="/exam-python" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/python.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Python</h6>
                </a>
                <a href="/exam-javascript" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/javascript.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Javascript</h6>
                </a>
                <a href="/exam-html" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/html.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">HTML</h6>
                </a>
                <a href="/exam-css" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/css.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">CSS</h6>
                </a>
                <a href="/exam-php" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/php.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">PHP</h6>
                </a>
                <a href="/exam-c-sharp" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/c-sharp.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">C Sharp</h6>
                </a>
                <a href="/exam-java" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/java.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">JAVA</h6>
                </a>
                <a href="/exam-c-plus" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/c++.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">C++</h6>
                </a>
                <a href="/exam-swift" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/swift.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Swift</h6>
                </a>
                <a href="/exam-ruby" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/ruby.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Ruby</h6>
                </a>
                <a href="/exam-dart" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/dart.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Dart</h6>
                </a>
                <a href="/exam-go" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/go.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Go</h6>
                </a>
                <a href="/exam-kotlin" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/kotlin.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Kotlin</h6>
                </a>
                <a href="/exam-maya" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/maya.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Maya</h6>
                </a>
                <a href="/exam-unreal-engine" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/unreal-engine4.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Unreal Engine</h6>
                </a>
                <a href="/exam-blender" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/blender.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Blender</h6>
                </a>
                <a href="/exam-java" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/java.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Java</h6>
                </a>
                <a href="/exam-mysql" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/mysql.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">MySQL</h6>
                </a>
                <a href="/exam-rest-api" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/rest-api.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Rest API</h6>
                </a>
                <a href="/exam-typescript" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/typescript.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Tyscript</h6>
                </a>
            </div>
        </div>
    </section>

    <!-- Auth Section -->
    <section id="auth-section" class="auth-section section-padding">
        <div class="container">
            <div class="section-title-area text-center mx-auto">
                <h2 class="text-center wow fadeIn" data-wow-delay="0s" data-wow-duration="1s">{{ getJsonLocalization('index', 'do_you_have_an_account') }}</h2>
                <div class="description wow fadeIn" data-wow-delay="0s" data-wow-duration="1s">
                    <p>{{ getJsonLocalization('index', 'sign_in_exclusive_benefits') }}</p>
                </div>
            </div>
            <div class="form-box box-shadow mx-auto">
                <div class="text-center">
                    <img src="logos//logo1.png" class="logo-image mb-4" alt="img" width="150px">
                </div>
                <h2>{{ getJsonLocalization('index', 'signin') }}</h2>
                <p class="mb-4">{{ getJsonLocalization('index', 'new user') }} <a
                        class="no-decoration text-secondary text-mini"
                        href="{{ route('signup') }}">{{ getJsonLocalization('index', 'create account') }}</a>
                </p>
                <div class="loginPanel">
                    <!-- Custom Addition -->
                    @if (session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session()->get('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @if (session()->has('failed'))
                        <div class="alert alert-danger" role="alert">
                            {{ session()->get('failed') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    <!-- Custom Addition -->

                    <form action="{{ route('action_login') }}" method="POST">
                        @csrf
                        <input type="text" class="form-control mb-2"
                            placeholder="{{ getJsonLocalization('index', 'email or phone') }}" id="login_email"
                            name="login_email">
                        <input type="password" class="form-control mb-2"
                            placeholder="{{ getJsonLocalization('index', 'password') }}" id="login_pass"
                            name="login_pass">
                        <button type="submit"
                            class="wf-btn wf-btn-secondary w-100">{{ getJsonLocalization('index', 'signin') }}</button>
                    </form>
                    <div class="d-flex flex-wrap justify-content-between mt-2">
                        <div class="px-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value=""
                                    id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">
                                    {{ getJsonLocalization('index', 'remember me') }}
                                </label>
                            </div>
                        </div>
                        <div class="px-2">
                            <a href="#"
                                class="text-secondary text-mini"><i>{{ getJsonLocalization('index', 'forgot credentials') }}</i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    @include('contactSection')

    <!-- Site Footer -->
    @include('footer')
</body>

<script>
    /* Toggle the text of show more/less button of themes on login page  */
    function toggleText(e) {
        let txt = e.innerText;
        e.innerText = txt == 'Show More...' ? 'Show Less...' : 'Show More...';
    }
    /* ----------------------------------------------------------- */



    /* ------------------ Suggest search ------------------------ */
    var people = [
        'Java level1',
        'C++ level1',
        'Python level1',
        'C# level1',
        'Javascript level1',
        'Go level1',
        'Sql level1',
        'kotlin level1',
        'Ruby level1',
        'Swift level1',
        'C level1',
        'Typescript level1',
        'Html /css level1',
        'Excel level1',
        'Word level1',
        'Powerpoint level1',
        'Skype level1',
        'Photoshop level1',
        'Illustrator level1',
        'Lightroom level1',
        'Fresco level1',
        'Aero level1',
        'Figma level1',
        'Blender level1',
        'Unreal engine 4 level1',
        'Unity level1',
        'Cryengine level1',
        'Maya level1',
        '3ds max level1',
        'Amazon web services level1',
        'Azure level1',
        'Google cloud level1',
        'Alibaba cloud level1',
        'Oracle cloud level1',
        'IBM cloud level1',
        'Matlab level1',
        'Mathematica level1',
        'Autocad 2d level1',
        'Autocad 3d level1',
        'Fusion 360 level1',
        'Vue.js level1',
        'Angular.js level1',
        'Jquery level1',
        'Next level1',
        'Bootstrap level1',
        'React native level1',
        'Ember.js level1',
        'Node.js level1',
        'Express level1',
        'Laravel code igniter level1',
        'Symphony level1'
    ];

    function matchPeople(input) {
        var reg = new RegExp(input.split("").join("\\w*").replace(/\W/, ""), "i");
        var res = [];
        if (input.trim().length === 0) {
            return res;
        }
        for (var i = 0, len = people.length; i < len; i++) {
            if (people[i].match(reg)) {
                res.push(people[i]);
            }
        }
        return res;
    }

    function suggestSearch(val) {
        var autoCompleteResult = matchPeople(val);
        document.getElementById("result").innerHTML = "";
        for (var i = 0, limit = 10, len = autoCompleteResult.length; i < len && i < limit; i++) {
            document.getElementById("result").innerHTML +=
                "<a class='list-group-item list-group-item-action' href='javascript:void(0);' onclick='setSearch(\"" +
                autoCompleteResult[i] + "\")'>" + autoCompleteResult[i] + "</a>";
        }
    }


    function setSearch(value) {
        document.getElementById('exam_search').value = value;
        document.getElementById("result").innerHTML = "";
        return 0;
    }
    /* ---------------------------------------------------------------------- */

    function searchByTheme(e) {
        e.preventDefault();
        let job_field = e.target.dataset.theme;
        let url = '/viewjobs?job_field=' + job_field;
        window.location.href = url;
    }
</script>

</html>
