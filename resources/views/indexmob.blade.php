<?php
function isMobile() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
$isMobile="false";
if(isMobile()){
    $isMobile="true";
    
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/utils.css">
    <link rel="stylesheet" href="css/ui-elements.css">
    <link rel="stylesheet" href="css/bootstrap-overrides.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/responsive.css">

    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>

    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>
    <style>
ul#menu li {
  display:inline;
}

/* footer of landing page  */
.footer{
  background: url(https://workfrater.com/ProfileImages/Images/footer-bg.jpeg) no-repeat ;
  background-position: center;
  background-size: cover;
}
.footer .footer-content .footer-content-container{
  display: flex;
  flex: row;
  margin: 7rem 5rem 4rem 5rem;
  gap: 50px;
  flex-wrap: wrap;
}

.footer .footer-content .footer-content-container ul li{
  list-style: none;
  margin-top: 30px;
  margin-bottom: 30px;
}
.footer .footer-content .footer-content-container ul li a{
  text-decoration: none;
  font-size: 1.25rem;
  padding-left: 4.5rem;
  padding-right: 4.5rem;
  padding-top: 1rem;
  padding-bottom: 1rem;
  color: black;
  background: #c0beb9;
  border: 2px solid black;
  border-radius: 50px;
  transition: all 0.5s ease-in-out;

  background: linear-gradient(to left, #c0beb9 50%, #f0ad4e 50%) right;
  background-size: 200% 100%;
}

.footer .footer-content .footer-content-container ul li a:hover{
  background-position: left;
  color: white;
}
.footer .footer-content .footer-content-container ul li.footer-list-head{
  font-weight: 800;
  font-size: 2.5rem;
  color: #f0ad4e;;
}
.logo-text-cont{
  background: url(https://workfrater.com/logos//test.gif) no-repeat;
  background-position: center;
}
</style>
</head>
<body style="background-color:#f4f4f4;">

<nav class="navbar navbar-inverse">
    
  <div class="container-fluid">
      
              
 
      
    <div class="navbar-header">

      <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      
      
	   <div class="navbar-header">
      <!--<a class="navbar-brand" style="color: white;margin-left:4px;" href="#">Workfrater</a>-->
      
        <img src="logos//logo4.png" alt="" width="70" height="70"> 
      
	  </div>
	 
	   
    </div>

  
  
    <div class="collapse navbar-collapse" id="myNavbar">
	  	 <form class="navbar-form navbar-left">
      <!--<div class="form-group">-->
      <!--<input type="text" id="search_data" placeholder="Enter Student name..." autocomplete="off" class="form-control input-lg" />-->
      <!--</div>-->

    </form>
      <ul class="nav navbar-nav">
        

     
     <li ><a href="#">Find a Person</a></li>
      <li><a href="#">Job Offers</a></li>
      <li><a href="#">Find an Organisation</a></li>
	   <li><a href="#">Hire</a></li>

      </ul>
     
	    <ul class="nav navbar-nav navbar-right">
        <li><a href="{{route('signup')}}" style="color:#f0ad4e"><span class="glyphicon glyphicon-user"></span> Sign Up</a></li>
        <li><a href="{{route('index')}}" style="color:#f0ad4e"><span class="glyphicon glyphicon-log-in"></span> Login</a></li>
      </ul>
    </div>
   
  </div>
</nav>



<!--<div class="container-fluid" >-->
<!--    	   <div class="navbar-header" style="background-color:  orange;width:130px;">-->
<!--      <a class="navbar-brand" style="color: white;margin-left:4px;" href="#">Workfrater</a>-->
<!--    </div>-->
<!-- </div>-->

<!--<br>-->
<!--<br>-->
<!--<ul id="menu">-->
<!--  <li style="font-size:18px"> <a href="#" >person</a></li>-->
<!--    <li style="margin-left:20px;">|</li>-->
<!--  <li style="font-size:18px;margin-left:10px;"><a href="#" >org</a></li>-->
<!--   <li style="margin-left:20px;">|</li>-->
<!--  <li style="font-size:18px;margin-left:10px;"><a href="#" >hire</a></li>-->
<!--   <li style="margin-left:20px;">|</li>-->
<!--  <li style="font-size:18px;margin-left:10px;"><a href="#" >jobs</a></li>-->
<!--</ul>  -->











































<div>
      <div class="row flex-nowrap logo-text-cont">

    <div class="col-sm-6" style=" text-align: left;">
	<img src="logos//logo4.png" class="img-fluid" style="width:140px;height:140px">

	</div>
	
		 <div class="row flex-nowrap">
		     <div class="col-sm-6" style=" text-align: center;">
           
            <h1><b style="color: #f6bc09   ;">Workfrater</b></h1>
	      </div>
		     </div>
		     	 <div class="row flex-nowrap">
		     <div class="col-sm-6" style=" text-align: center;">
           
             <lavel style="font-size:25px;">join and connect to a <br/> diversity centered<br/>professional network. </lavel>
	      </div>
		     </div>
  </div>

<div class="container" >

  
		     
	 <div class="row">
	     <br>
  <div class="col-sm-6">


  
   <!--<div class="col-sm-10 loginPanel" style='background-image: url("logos//test.gif");'>-->
   <div class="col-sm-10 loginPanel" >
 <br>
 
    <!-- Custom Addition -->
    @if(session()->has('success'))
    <div class="alert alert-success" role="alert">
      {{ session()->get('success') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    @endif
    @if(session()->has('failed'))
    <div class="alert alert-danger" role="alert">
      {{ session()->get('failed') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    @endif
    <!-- Custom Addition -->

	  <br>
  <form action="{{route('action_login_webmob')}}" method="POST">
	        @csrf
   <input type="text" class="form-control input-lg" placeholder="email or phone"  name="login_email" id="login_email">
   <br>
    <input type="password" class="form-control input-lg" placeholder="password" name="login_pass" id="login_pass">
    <br>
	<div style=" text-align: center;">
  <button type="submit" class="btn btn-warning" style="color: white;width:100%;height:50px;margin-top:5px;">Login</button><br><br>
</form>
<a href="#"  class="text-warning" style="color : f0ad4e; text-decoration: underline;">Forgot login credentials</a><br>

 <hr style="width:100%;text-align:left;margin-left:0">
<a type="button" href="{{route('signup')}}"  class="btn btn-warning" style="color: white;height:50px; padding-top:15px;">Create a new account</a><br><br>
	</div>
 <br>

    
<div>

	</div>
	
  </div>
    <div class="landing-page-social-logos-list">
        <ul class="" style="display:flex; justify-content: center;">
          <li><a href="https://www.facebook.com/Workfrater"><img src="{{URL::to('/')}}/logos/Social/Facebook/Facebook-PNG.png" width="40px" height="40px" class="img-responsive" alt=""></a></li>
          <li><a href="https://www.instagram.com/workfrater/"><img src="{{URL::to('/')}}/logos/Social/Instagram/instagram-PNG.png" width="40px" height="40px" class="img-responsive" alt=""></a></li>
          <li><a href="https://www.youtube.com/@workfrater/"><img src="{{URL::to('/')}}/logos/Social/Youtube/youtube-PNG-01.png" width="40px" height="40px" class="img-responsive" alt=""></a></li>
          <li><a href="https://www.tiktok.com/@workfrater"><img src="{{URL::to('/')}}/logos/Social/tiktok/Tiktok-PNG-01.png" width="40px" height="40px" class="img-responsive" alt=""></a></li>
          <li><a href="https://twitter.com/workfrater"><img src="{{URL::to('/')}}/logos/Social/Twitter/Twitter-PNG-01.png" width="40px" height="40px" class="img-responsive" alt=""></a></li>
        </ul>    
     </div>
    <br>
    <h1 class="text-center"><b style="color: #f6bc09   ; font-size:45px">Our mission:</b></h1>
    <br>
        <div class="embed-responsive embed-responsive-16by9" style="border-radius:25px;">
          <iframe class="embed-responsive-item" src="{{URL::to('/')}}/videos//singn-in-video.mp4?autoplay=1" sandbox></iframe>
        </div>
        
    
    <br>


</div>

<div class="footer">
      <div class="footer-content">
        <div class="d-flex footer-content-container">
            <div class="about footer-list-sect">
              <ul>
                <li class="footer-list-head">About us:</li>
                <li><a href="#">Goals and culture</a></li>
                <li><a href="#">Our team</a></li>
                <li><a href="#">Contact us</a></li>
                <li><a href="#">Join our team</a></li>
              </ul>
            </div>
            <div class="contact footer-list-sect">
              <ul>
                <li class="footer-list-head">Contact us:</li>
                <li><a href="#">General inquiries</a></li>
                <li><a href="#">Tech support</a></li>
                <li><a href="#">Billing</a></li>
                <li><a href="#">Customer Service</a></li>
                <li><a href="#">Join us on social medias</a></li>
              </ul>
            </div>
            <div class="service footer-list-sect">
              <ul>
                <li class="footer-list-head">Our services:</li>
                <li><a href="#">Job offers hiring</a></li>
                <li><a href="#">Staffing</a></li>
                <li><a href="#">Service for entrepreneurs</a></li>
                <li><a href="#">T.I exams</a></li>
                <li><a href="#">Interviews</a></li>
              </ul>
            </div>
            
            <div class="faq footer-list-sect">
              <ul>
                <li class="footer-list-head">FAQ:</li>
                <li><a href="#">General faq</a></li>
                <li><a href="#">Questions on job/offers</a></li>
                <li><a href="#">Questions on staffing</a></li>
                <li><a href="#">Questions exams</a></li>
                <li><a href="#">Questions on Interviews</a></li>
                <li><a href="#">Questions on premium account</a></li>
              </ul>
            </div>
        </div>
      </div>
  </div>

</body>
</html>
