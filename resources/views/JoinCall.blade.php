<?php
$chanelId=null;
if(isset($_GET['channelId'])){
    $chanelId=$_GET['channelId'];
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- links and scripts -->
    <title>Workfrater</title>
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
    <link rel="stylesheet" href="css/utils.css">
    <link rel="stylesheet" href="css/ui-elements.css">
    <link rel="stylesheet" href="css/bootstrap-overrides.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/responsive.css">

    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>

    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>
    <script>
        function openaditionalInformation() {

            window.location.href = "aditionalInformation.php";

        }
    </script>
</head>

<body>
    @include('header')
    <section class="initial-screen py-4 bg-cover-center" style="background-image:url('images/home-banner.jpg')">
        <div class="container">
            <div class="form-box mx-auto">
                <div class="text-center mb-5">
                    <img src="logos//logo1.png" class="img-fluid" alt="Responsive image" style="max-width:150px;">
                </div>
                <form action="{{route('joinVideoCallByUrlNormalMeeting')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="form-group row">
                            <label class="text-mini">{{ getJsonLocalization('signup', 'Email') }}: <span
                                    class="text-danger">*</span></label>
                            <input type="text" autocomplete="off" class="form-control" name="email_address" id="email_address" required
                                placeholder="Enter Email ID">
                        </div>
                        <div class="form-group row mt-1">
                            <label class="text-mini">{{ getJsonLocalization('signup', 'fullName') }}: <span
                                    class="text-danger">*</span></label>
                            <input type="text" autocomplete="off" class="form-control" name="full_name" id="full_name" required
                                placeholder="Enter Name">
                        </div>


                        <div class="form-group row mt-1">
                            <label
                                class="text-mini">1.{{ getJsonLocalization('signup', 'Add a profile picture') }}:</label>
                            <input type="file" accept=".png,.jpg,.jpeg" class="form-control" id="customFile"
                                name="customFile" onchange="PreviewImage();" required />
                        </div>
                       <input type="hidden" name="chanelId" value="{{$chanelId}}">
                        <div class="form-group row mt-3">
                            <button type="submit"
                                class="wf-btn wf-btn-primary">Join Video Call</button>
                        </div>
                        @if(isset($message))
                        <div class="form-group row mt-3">
                            <button type="button"
                                class="wf-btn wf-btn-danger">{{ $message }}</button>
                        </div>
                        @endif
                    </div>
                </div>
                </form>
            </div>
    </section>


</body>

</html>