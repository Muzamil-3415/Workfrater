<?php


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
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
            <h4>{{ getJsonLocalization('signup', 'About:') }}</h4>
            <p>{{ getJsonLocalization('signup', 'tell us about yourself:') }}</p>


            <div class="diplomas-box" id="myDIV"> </div>
            <fieldset>
                  <form action="{{route('action_aboutus')}}" method="POST">
                     @csrf
                     <textarea class="form-control"  rows="4" name="aboutus" id="aboutus" style="resize: none;"></textarea>
                     <labe class="text-danger" id="workdsCountMessage"><b>100 words minimum</b></labe>
                     <br>
                   <div class="row">
                        <div class="col-6">
                           <a href="{{route('workexperience')}}" type="button" class="wf-btn wf-btn-secondary">{{ getJsonLocalization('signup', 'Go Back') }}</a>
                        </div>

                        <div class="col-6 text-end">
                           <button type="submit" class="wf-btn wf-btn-secondary" disabled id="submitButton">{{ getJsonLocalization('signup', 'Next') }}</button>
                        </div>
                     </div>
                     </form>
            </fieldset>

         </div>
   </section>
   <script>

   $(document).ready(function(){
      sendCode();
      $("textarea").keyup(function(){
        sendCode();
       });
       });

      function sendCode(){
       var textData=document.getElementById("aboutus").value;
         if( textData.length>100){
              document.getElementById("submitButton").disabled = false;
              document.getElementById("workdsCountMessage").style.display="none";
         }
      }



   </script>
</body>

</html>