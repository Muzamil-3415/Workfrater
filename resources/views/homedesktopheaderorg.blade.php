<?php

use Illuminate\Support\Facades\Session;
use App\Models\Organisation;
use Illuminate\Support\Facades\Config;

$userInfo = Session::get('userInfo');


?>
<?php

$emailID = Session::get('emailId');

$result = Organisation::where(['email_id' => $emailID])->get();
$profile_image = "";
$fullName = "";
$firstName = "";
$secondName = "";
$cityName = "";
$countryName = "";
$statusDes = "";
$cityCountryName = "";

if ($result) {
    foreach ($result as $row) {
        $profile_image = $row["profile_picture"];
        $firstName = $row["first_name"];
        $secondName = $row["second_name"];
        $cityName = $row["city_name"];
        $countryName = $row["country_name"];
        $statusDes = $row["status"];
        $fullName = $firstName . ' ' . $secondName;
        $profile_image = 'ProfileImages/Images/' . $profile_image;
        $cityCountryName = $cityName . ' ' . $countryName;
    }
}

$languages = Config::get('languages');
?>

<header id="workfrater-header" class="workfrater-header-after-login">
    <div class="container-fluid app-wrapper-container px-3">
        <div class="header-inner">
            <div class="header-left">
                <a href="{{route('home')}}" class="navbar-brand"><img src="logos/header-logo2.png" alt="img" width="60" style="cursor: pointer;" /></a>
                <form class="search-form">
                    <input type="search" id="search_data" placeholder="Enter name..." autocomplete="off" class="form-control" style="width:120px;" />
                </form>
            </div>
            <div class="header-center">
                <nav class="mob">
                    <ul class="header-list-after-login">
                        <li  class="d-lg-none d-block">
                            <div>
                                <a href="{{'home'}}?POSTJOB='yes'">
                                    <div class="nav-icon"><img src="logos/home-icon.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'home')}}
                                </a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <a href="{{'home'}}?POSTJOB='yes'">
                                    <div class="nav-icon"><img src="logos/postjob.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'post job')}}
                                </a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <a href="#">
                                    <div class="nav-icon"><img src="logos/2.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'jobs')}}

                                </a>
                            </div>
                        </li>
                        <li class="d-lg-block d-none">
                            <div>
                                <a href="{{route('exams')}}">
                                    <div class="nav-icon"><img src="logos/3.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'exams')}}
                                </a>
                            </div>
                        </li>
                        <li class="d-lg-block d-none">
                            <div>
                                <a href="{{route('interview')}}">
                                    <div class="nav-icon"><img src="logos/interview.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'interview')}}
                                </a>
                            </div>
                        </li>
                        <li class="d-lg-block d-none">
                            <div>
                                <a href="{{route('entrepreneur')}}">
                                    <div class="nav-icon"><img src="logos/entrepreneur.png" alt="Entrepreneur icon" />
                                    </div>
                                    {{ getJsonLocalization('header', 'entrepreneur')}}
                                </a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <a href="{{'inboxmessages'}}">
                                    <div class="nav-icon">
                                        <span id="showMessageCount" class="count"><?php echo  Session::get('messagCount'); ?></span><img src="logos/4.png" alt="jacket" />
                                    </div>{{ getJsonLocalization('homeheader', 'messages')}}
                                </a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                    <div class="nav-icon"><img src="logos/10.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'alert')}}
                                </a>
                            </div>
                        </li>
                        <li><x-chatify-popup /></li>
                        <li class="d-lg-none d-block show-vertical-navbar">
                            <div>
                                <a href="javascript:void(0)">
                                    <div class="nav-icon"><img src="logos/menu-icon.png" alt="Entrepreneur icon" />
                                    </div>
                                    {{ getJsonLocalization('header', 'more')}}
                                </a>
                            </div>
                        </li>

						  <!-- only on user profile page video and audio icon  will appear -->
                                  <?php

                          function isMobile() {
                            return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
                          }

                          if(isset($isUserProfilePic)){
                         if(isMobile()){

                          ?>

                        <li>
                            <div>
                                <a href="#"  onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $myFullName;?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Video');">
                                    <div class="nav-icon"><img src="logos/videocam.png" alt="jacket" style="height:20px;" /></div>
                                    {{ getJsonLocalization('homeheader', 'videocall')}}
                                </a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <a href="#" onclick="OpenVideoChatDialog('<?php echo $profile_imageProfile;?>','<?php echo $myFullName;?>','<?php echo $myFullName;?>','<?php echo $email_ID_Visiter;?>','<?php echo $userInfo['entreprise_name'];?>','<?php echo $userInfo['acountType'];?>','Audio');">
                                    <div class="nav-icon"><img src="logos/mic.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'audiocall')}}
                                </a>
                            </div>
                        </li>

                        <?php
                          }
                          }

                        ?>


                    </ul>
                </nav>

                <script>
                    $(document).ready(function(){
                        $(".show-vertical-navbar").click(function(){
                            $(".right-vertical-navbar").toggle();
                        })
                    })
                </script>
                <nav class="right-vertical-navbar">
                    <ul>
                        <li>
                            <div>
                                <a href="{{route('exams')}}">
                                    <div class="nav-icon"><img src="logos/3.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'exams')}}
                                </a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <a href="{{route('interview')}}">
                                    <div class="nav-icon"><img src="logos/interview.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'interview')}}
                                </a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <a href="{{route('entrepreneur')}}">
                                    <div class="nav-icon"><img src="logos/entrepreneur.png" alt="Entrepreneur icon" />
                                    </div>
                                    {{ getJsonLocalization('header', 'entrepreneur')}}
                                </a>
                            </div>
                        </li>
						
                    </ul>
                </nav>
            </div>
            <div class="header-right">
                <div class="user-profile-dropdown-btn ms-auto">
                    <div class="text-white d-lg-block d-none">
                        <?php echo $fullName; ?>
                    </div>
                    <div class="dropdown">
                        <div class="dropdown-toggle cursor-pointer border box-rounded-50px" data-bs-toggle="dropdown">
                            <img src="logos/img.png"  alt="profile image" />
                        </div>
                        <div class="dropdown-menu dropdown-menu-end p-3" style="width:280px;background-color:white;">
                            <div class="profile-avatar-box">
                                <div class="img-box">
                                    <img class="user-img" src="{{$profile_image}}" alt="user image...">
                                </div>
                                <div class="user-info-box">
                                           <h6 class="fw-bold mb-1"><?php echo $fullName; ?></h6>
                                       <p class="mb-0 text-mini"><?php echo $statusDes; ?></p>
                                       <p class="mb-0 text-mini"><?php echo $cityCountryName; ?></p>
                                </div>
                            </div>
                            <div class="border-top mt-1 mb-3"></div>
                            <div class="profile-dropdown-menu">
                                <div class="d-flex">
                                    <div class="ms-auto me-4">
                                        @foreach ($languages as $lang => $language)
                                        <a class="btn p-1 shadow-none" href="{{ route('lang.switch', $lang) }}">
                                            <img src="{{ URL::to('/') }}/images/flags/{{ $lang }}-flag.jpg" alt=""
                                                width="25" height="20">
                                        </a>
                                        @endforeach
                                    </div>
                                </div>
                                <a href="javascript:void(0)" class="profile-dropdown-item">
                                    <div class="inner1"><img class="object-fit-cover" src="logos/5.png" alt="jacket">
                                    </div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'account')}}
                                    </div>
                                </a>
                                <a href="javascript:void(0)" class="profile-dropdown-item">
                                    <div class="inner1"><img class="object-fit-cover" src="logos/6.png" alt="jacket">
                                    </div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'setting')}}
                                    </div>
                                </a>
                                <a href="javascript:void(0)" class="profile-dropdown-item">
                                    <div class="inner1"><img class="object-fit-cover" src="logos/7.png" alt="jacket">
                                    </div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'privacy')}}
                                    </div>
                                </a>
                                <a href="javascript:void(0)" class="profile-dropdown-item">
                                    <div class="inner1"><img class="object-fit-cover" src="logos/help.png"
                                            alt="jacket"></div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'help and support')}}
                                    </div>
                                </a>
                                <a href="{{url('/Logout')}}" class="profile-dropdown-item">
                                    <div class="inner1"><img class="object-fit-cover" src="logos/8.png" alt="jacket">
                                    </div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'logout')}}
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</header>

<body>

    <form id="submitSearchRecord" method="POST" action="UserProfile">
        @csrf
        <input type="hidden" value="" name="email_ID_Visiter" id="email_ID_Visiter_Search">
        <input type="hidden" value="" name="email_ID_User" id="email_ID_User_Search">

    </form>
    <script>
        function navigateSearchProfile(userEmail, Session_Email) {
            document.getElementById('email_ID_Visiter_Search').value = userEmail;
            document.getElementById('email_ID_User_Search').value = Session_Email;
            document.getElementById('submitSearchRecord').submit();

        }
    </script>
</body>
