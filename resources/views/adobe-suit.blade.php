<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- links and scripts -->


    <title>Adobe Suit | Workfrater</title>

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
                <h1 class="text-center mb-5">Adobe Suit</h1>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h3 class="mb-0"><span class="text-secondary">{{ getJsonLocalization('adobe-suit', 'number_of_exams') }}</span> 0</h3>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h4 class="mb-0"><span class="text-secondary">{{ getJsonLocalization('adobe-suit', 'most_popular_exam') }}</span> Adobe Suit</h4>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h3 class="mb-0"><span class="text-secondary">{{ getJsonLocalization('adobe-suit', 'users_who_tries') }}</span> 0</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <h3 class="mb-0"><span class="text-secondary">{{ getJsonLocalization('adobe-suit', 'number_of_job_offers') }}</span> 0</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="slider-box">
                    <div class="wf-logo-slider">
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-ar.png" class="single-logo" alt="img" />
                                <h6>Adobe Aero</h6>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-after-effect.png" class="single-logo" alt="img" />
                                <h6>Adobe After Effect</h6>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-dreamweaver.png" class="single-logo" alt="img" />
                                <h6>Adobe Dreamweaver</h6>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-fr.png" class="single-logo" alt="img" />
                                <h6>Adobe Fresco</h6>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-illustrator.png" width="100" class="single-logo" alt="img" />
                                <h6>Adobe Illustrator</h6>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-indesign.png" width="100" class="single-logo" alt="img" />
                                <h6>Adobe InDesign</h6>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-lightroom.png" class="single-logo" alt="img" />
                                <h6>Adobe Lightroom</h6>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-photoshop.png" class="single-logo" alt="img" />
                                <h6>Adobe Photoshop</h6>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-premiere-pro.png" class="single-logo" alt="img" />
                                <h6>Adobe Premiere Pro</h6>
                            </div>
                        </div>
                        <div class="slider-slide">
                            <div class="logo-box">
                                <img src="images/icons/tech-icons/adobe-xd.png" class="single-logo" alt="img" />
                                <h6>Adobe XD</h6>
                            </div>
                        </div>
                    </div>
                </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container">
        <div class="section-title-area text-center mx-auto">
    <h2 class="text-center stylish-heading wow fadeIn" data-wow-delay="0s" data-wow-duration="1s">
        {{ getJsonLocalization('adobe-suit', 'adobe_suite_title') }}
    </h2>
</div>
<div class="mb-5">
    <p>{{ getJsonLocalization('adobe-suit', 'workfrater_access') }}
        <b>{{ getJsonLocalization('adobe-suit', 'photoshop') }}</b>, 
        <b>{{ getJsonLocalization('adobe-suit', 'premiere_pro') }}</b>, 
        <b>{{ getJsonLocalization('adobe-suit', 'after_effects') }}</b>
        {{ getJsonLocalization('adobe-suit', 'and_more') }}
        {{ getJsonLocalization('adobe-suit', 'exam_access_info') }}
    </p>
    <p>{{ getJsonLocalization('adobe-suit', 'exams_categories') }}</p>
    <ol>
        <li><b>{{ getJsonLocalization('adobe-suit', 'video_editing') }}</b>: {{ getJsonLocalization('adobe-suit', 'video_editing_description') }}</li>
        <li><b>{{ getJsonLocalization('adobe-suit', 'image_editing') }}</b>: {{ getJsonLocalization('adobe-suit', 'image_editing_description') }}</li>
    </ol>
    <p>{{ getJsonLocalization('adobe-suit', 'exam_integrity') }}</p>
    <p>{{ getJsonLocalization('adobe-suit', 'ai_performance_analysis') }}</p>
    <h4 class="mb-3">{{ getJsonLocalization('adobe-suit', 'ways_to_send_exams') }}</h4>
    <ol class="mb-4 ps-4">
        <li><b>{{ getJsonLocalization('adobe-suit', 'job_offer_exam') }}</b>: {{ getJsonLocalization('adobe-suit', 'job_offer_exam_desc') }}</li>
        <li><b>{{ getJsonLocalization('adobe-suit', 'email_exam') }}</b>: {{ getJsonLocalization('adobe-suit', 'email_exam_desc') }}</li>
        <li><b>{{ getJsonLocalization('adobe-suit', 'direct_messaging_exam') }}</b>: {{ getJsonLocalization('adobe-suit', 'direct_messaging_exam_desc') }}</li>
    </ol>
    <p>{{ getJsonLocalization('adobe-suit', 'access_all_exams') }}
        <a href="http://workfrater.phill/search-an-online-test" class="text-secondary no-decoration">
            {{ getJsonLocalization('adobe-suit', 'workfrater_online_tests') }}
        </a>.
    </p>
    <p>{{ getJsonLocalization('adobe-suit', 'multiple_choice_questions') }}</p>
    <h4 class="mb-3">{{ getJsonLocalization('adobe-suit', 'adobe_suite_exam_topics') }}</h4>
    <p>{{ getJsonLocalization('adobe-suit', 'exam_topics_intro') }}</p>
    <ol class="mb-4 ps-4">
        <li><b>{{ getJsonLocalization('adobe-suit', 'navigation_and_workspace') }}</b>: {{ getJsonLocalization('adobe-suit', 'navigation_and_workspace_desc') }}</li>
        <li><b>{{ getJsonLocalization('adobe-suit', 'core_tools_and_features') }}</b>: {{ getJsonLocalization('adobe-suit', 'core_tools_and_features_desc') }}</li>
        <li><b>{{ getJsonLocalization('adobe-suit', 'setup_and_management') }}</b>: {{ getJsonLocalization('adobe-suit', 'setup_and_management_desc') }}</li>
        <li><b>{{ getJsonLocalization('adobe-suit', 'design_principles') }}</b>: {{ getJsonLocalization('adobe-suit', 'design_principles_desc') }}</li>
        <li><b>{{ getJsonLocalization('adobe-suit', 'output_and_export') }}</b>: {{ getJsonLocalization('adobe-suit', 'output_and_export_desc') }}</li>
        <li><b>{{ getJsonLocalization('adobe-suit', 'plugins_and_extensions') }}</b>: {{ getJsonLocalization('adobe-suit', 'plugins_and_extensions_desc') }}</li>
    </ol>
    <p>{{ getJsonLocalization('adobe-suit', 'evaluate_candidates') }}</p>
</div>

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

                <a href="/exam-adobe-aero" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-ar.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adobe Aero</h6>
                </a>
                <a href="/exam-adobe-after-effect" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-after-effect.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adobe After Effect</h6>
                </a>
                <a href="/exam-adobe-dreamweaver" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-dreamweaver.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adobe Dreamweaver</h6>
                </a>
                <a href="/exam-adobe-fresco" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-fr.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adobe Fresco</h6>
                </a>
                <a href="/exam-adobe-illustrator" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-illustrator.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adobe Illustrator</h6>
                </a>
                <a href="/exam-adobe-indesign" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-indesign.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adone InDesign</h6>
                </a>
                <a href="/exam-adobe-lightroom" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-lightroom.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adobe Lightroom</h6>
                </a>
                <a href="/exam-adobe-photoshop" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-photoshop.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adobe Photoshop</h6>
                </a>
                <a href="/exam-adobe-premiere-pro" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-premiere-pro.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adobe Premiere Pro</h6>
                </a>
                <a href="/exam-adobe-xd" class="single-service-box wow fadeIn" data-wow-delay="0s" data-wow-duration="1.5s">
                    <img src="images/icons/tech-icons/adobe-xd.png" class="service-icon" alt="img" />
                    <h6 class="service-box-title">Adobe XD</h6>
                </a>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container">
            <div class="section-title-area text-center mx-auto">
                <h2 class="text-center wow fadeIn" data-wow-delay="0s" data-wow-duration="1s">
                    {{ getJsonLocalization('adobe-suit', 'automatic_exams_title_part1') }} <br/>
                    {{ getJsonLocalization('adobe-suit', 'automatic_exams_title_part2') }}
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
