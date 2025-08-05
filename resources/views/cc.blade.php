<?php
session_start();

use App\Models\Education;
use App\Models\FollowerCount;
use App\Models\Individual;
use App\Models\Organisation;
use App\Models\PostData;
use App\Models\PostLike;
use App\Models\Follower;
use App\Models\PostJob;
use App\Models\comments_adds;
use App\Models\social_media_link;
use App\Models\profile_images;
use App\Models\diploma_education;
use App\Models\WorkingExperience;
use App\Models\profile_image_change_record;

$collapserCounter = 0;

$viewJobPost = Session::get('viewjobpost');
if ($viewJobPost == 'yes') {
    Session::put('viewjobpost', '');
}

// Remove Query here and paste it on home controller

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
    <link rel="stylesheet" href="css/videocall.css">
    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>
  

    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>
  <style>
  	@media screen and (max-width: 767px) {
  		.mob {
    		display: none !important;
  		}
	}
  </style>
</head>

<script>
    var isScroll = false;
    window.addEventListener("wheel", event => {
        if (isScroll == true) {
            return;
        }
        if (event.deltaY < 0) {
            console.log('scrolling up');

            document.getElementById('iam').scrollTop -= 30;
        } else if (event.deltaY > 0) {
            console.log('scrolling down');
            document.getElementById('iam').scrollTop += 30;
        }



    });

    function mouseEnter() {

        isScroll = true;
    }

    function mouseOut() {
        isScroll = false;
    }

    function mouseEnterChatBox() {

        isScroll = true;
    }


    function clickOnJobViewPage() {
        var jobPosted = "<?php echo $viewJobPost; ?>";
        if (jobPosted == 'yes') {

            document.getElementById("viewJobPageWithFilter").click();
        }
    }

    function scrollToBottomAuto() {

        var refreshIntervalId = setInterval(function() {
            //resizeComponents();

            var sc = document.getElementById('MessageHistory1');
            sc.scrollTop = sc.scrollHeight;
            sc = document.getElementById('MessageHistory2');
            sc.scrollTop = sc.scrollHeight;
            sc = document.getElementById('MessageHistory1');
            sc.scrollTop = sc.scrollHeight;
            const element = document.getElementById('ChatModel1');

            element.scrollTop = element.scrollHeight;



            clearInterval(refreshIntervalId);

        }, 1000);
    }
</script>

<body>

<?php
    $acountType = auth()->user()->role;
if ($acountType == "organization") {
?>
@include('homedesktopheaderorg')
<?php
} else {
?>
@include('homedesktopheader')
<?php
}

?>

<div class="container-fluid app-wrapper-container">
    <iframe style="width: 100%; height: 550px; margin-top: 10px" src="{{url('chatify')}}"></iframe>
</div>

<!-- HEADER SIDEBAR -->

</body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script type="text/javascript" src="js//url.js"></script>




<script>
    chatDialogBox = "false";
    chatOnInbox = "false";
</script>

@include('messageAjaxHomePage')


</html>
