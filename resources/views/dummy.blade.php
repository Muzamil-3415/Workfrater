<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- links and scripts -->


    <title>Dummy | Workfrater</title>

    <meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
    <link rel="stylesheet" href="css/kefa_fileupload.css">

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

    <section class="construction-section" style="background-image:url('images/construction.jpg')">
        <div class="container py-5">
            <div class="row flex-column-reverse flex-md-row">
                <div class="col-md-4 col-xl-3">
                    <div class="logo-box mx-md-0 mx-auto">
                        <img src="logos/header-logo2.png" alt="logo" />
                    </div>
                </div>
                <div class="col-md-8 col-xl-9 text-md-start text-center">
                    <h2 class="mb-md-0 mb-4">This is the dummy page</h2>
                </div>
            </div>
        </div>
    </section>

    <!-- Site Footer -->
    @include('footer')
</body>

</html>
