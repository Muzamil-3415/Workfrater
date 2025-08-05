<?php
use App\Models\Education;
use App\Models\Follower;
use App\Models\FollowerCount;
use App\Models\Individual;
use App\Models\Organisation;
use App\Models\WorkingExperience;
use App\Models\diploma_education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;


$languages = Config::get('languages');
$session_emailId = Session::get('emailId');
$emailIds = [];
foreach ($SuggestionsData as $dataArray) {

    $emailIds[] = $dataArray['email_id']; //

}
   ?>

<header id="workfrater-header" class="workfrater-header-after-login">
    <style>
        .responsive-div {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5000;
            background-color: rgba(255, 255, 255, 0.5);
            border-radius: 40px;
            width: 30%;
            margin-bottom: 5px;
            max-width: 450px;
            border: 1px solid #dee2e6;
        }


        /* Media Query for mobile view */
        @media (max-width: 768px) {
            .responsive-div {
                width: 100%;
                left: 0;
                transform: none;
                margin: 0;
            }
        }
    </style>
    <script>
        savedUserId = 0;
    </script>
    <div class="container-fluid app-wrapper-container px-3">
        <div class="header-inner">
            <div class="header-left">
                <a href="{{route('home')}}" class="navbar-brand"><img src="logos/header-logo2.png" alt="img" width="60"
                        style="cursor: pointer;" /></a>
                <form class="search-form">
                    <input type="search" id="search_data" placeholder="Enter name..." autocomplete="off"
                        class="form-control" style="width:120px;" />
                </form>
            </div>
            <div class="header-center">
                <nav class="mob">
                    <ul class="header-list-after-login">

                        @if($userAccountType == 'org')
                            <li class="d-lg-block d-none">
                                <div>
                                    <a href="{{'PostJob'}}">

                                        <div class="nav-icon"><img src="logos//postjob.png" alt="jacket" /></div>
                                        {{ getJsonLocalization('homeheader', 'post job')}}
                                    </a>
                                </div>
                            </li>
                        @endif
                        <li>
                            <div>
                                <a href="{{route('viewjobs')}}">
                                    <div class="nav-icon"><img src="logos//2.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'jobs')}}

                                </a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <!-- <a href="{{route('videocallnewguiclassroom')}}"> -->
                                <a href="{{route('exams')}}">
                                    <div class="nav-icon"><img src="logos//3.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'exams')}}
                                </a>
                            </div>
                        </li>
                        <li class="d-lg-block d-none">
                            <div>
                                <a href="{{route('interview')}}">
                                    <div class="nav-icon"><img src="logos//interview.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'interview')}}
                                </a>
                            </div>
                        </li>
                        <li class="d-lg-block d-none">
                            <div>
                                <a href="{{route('entrepreneur')}}">
                                    <div class="nav-icon"><img src="logos//entrepreneur.png" alt="Entrepreneur icon" />
                                    </div>
                                    {{ getJsonLocalization('header', 'entrepreneur')}}
                                </a>
                            </div>
                        </li>
                        <!-- <li>
                     <div>
                        <a href="#">
                           <div class="nav-icon"><img src="logos//2.png" alt="jacket" /></div>
                           {{ getJsonLocalization('homeheader', 'job offers')}}
                        </a>
                     </div>
                  </li> -->
                        {{-- <li>
                            <div>
                                <a href="{{route('cc.cc')}}">
                                    <div class="nav-icon">
                                        <span id="showMessageCount"
                                            class="count"><?php echo Session::get('messagCount'); ?></span><img
                                            src="logos//4.png" alt="jacket" />
                                    </div>{{ getJsonLocalization('homeheader', 'messages')}}
                                </a>
                            </div>
                        </li> --}}
                        <li>
                            <div>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                    <div class="nav-icon"><img src="logos//10.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'alert')}}
                                </a>
                            </div>
                        </li>
                           <li>
                            <div>
                                <a href="{{'inboxmessages'}}">
                                    <div class="nav-icon">
                                        <span id="showMessageCount"
                                            class="count"><?php echo Session::get('messagCount'); ?></span><img
                                            src="logos//4.png" alt="jacket" />
                                    </div>{{ getJsonLocalization('homeheader', 'messages')}}
                                </a>
                            </div>
                        </li>
                            {{-- <li><x-chatify-popup /></li> --}}
                        <!-- only on user profile page video and audio icon  will appear -->
                        <?php

function isMobile()
{
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}

if (isset($isUserProfilePic)) {
    if (isMobile()) {

                          ?>

                        <li>
                            <div>
                                <a href="#"
                                    onclick="OpenVideoChatDialog('<?php        echo $profile_imageProfile;?>','<?php        echo $myFullName;?>','<?php        echo $myFullName;?>','<?php        echo $email_ID_Visiter;?>','<?php        echo $userInfo['entreprise_name'];?>','<?php        echo $userInfo['acountType'];?>','Video');">
                                    <div class="nav-icon"><img src="logos//videocam.png" alt="jacket"
                                            style="height:20px;" /></div>
                                    {{ getJsonLocalization('homeheader', 'videocall')}}
                                </a>
                            </div>
                        </li>
                        <li>
                            <div>
                                <a href="#"
                                    onclick="OpenVideoChatDialog('<?php        echo $profile_imageProfile;?>','<?php        echo $myFullName;?>','<?php        echo $myFullName;?>','<?php        echo $email_ID_Visiter;?>','<?php        echo $userInfo['entreprise_name'];?>','<?php        echo $userInfo['acountType'];?>','Audio');">
                                    <div class="nav-icon"><img src="logos//mic.png" alt="jacket" /></div>
                                    {{ getJsonLocalization('homeheader', 'audiocall')}}
                                </a>
                            </div>
                        </li>

                        <?php
    }
}

                        ?>

                        <!-- ................................................................... -->
                    </ul>


                </nav>
            </div>
            <div class="header-right">
                <div class="user-profile-dropdown-btn ms-auto">
                    <div class="text-white d-lg-block d-none">

                        <?php echo $userProfileData['first_name'] . ' ' . $userProfileData['second_name'] ?>
                    </div>
                    <div class="dropdown"><img src="ProfileImages\Images\{{$userProfileData['profile_picture']}}"
                            style="object-fit:cover; border-radius:50%;" class="dropdown-toggle cursor-pointer"
                            data-bs-toggle="dropdown" width="50" height="50" alt="profile image">

                        <div class="dropdown-menu dropdown-menu-end p-3" style="width:280px;background-color:white;">
                            <div class="profile-avatar-box">
                                <div class="img-box">
                                    <img class="user-img"
                                        src="ProfileImages\Images\{{$userProfileData['profile_picture']}}"
                                        alt="user image...">
                                </div>
                                <div class="user-info-box">
                                    <h6 class="fw-bold mb-1">
                                        <?php  echo $userProfileData['first_name'] . ' ' . $userProfileData['second_name']; ?>
                                    </h6>
                                    <p class="mb-0 text-mini"><?php echo $userProfileData['status']; ?></p>
                                    <p class="mb-0 text-mini">
                                        <?php echo $userProfileData['city_name'] . ' ' . $userProfileData['city_name']; ?>
                                    </p>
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
                                    <div class="inner1"><img class="object-fit-cover" src="logos//5.png" alt="jacket">
                                    </div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'account')}}
                                    </div>
                                </a>
                                <a href="javascript:void(0)" class="profile-dropdown-item">
                                    <div class="inner1"><img class="object-fit-cover" src="logos//6.png" alt="jacket">
                                    </div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'setting')}}
                                    </div>
                                </a>
                                <a href="javascript:void(0)" class="profile-dropdown-item">
                                    <div class="inner1"><img class="object-fit-cover" src="logos//7.png" alt="jacket">
                                    </div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'privacy')}}
                                    </div>
                                </a>
                                <a href="javascript:void(0)" class="profile-dropdown-item">
                                    <div class="inner1"><img class="object-fit-cover" src="logos//help.png"
                                            alt="jacket"></div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'help and support')}}
                                    </div>
                                </a>
                                <a href="{{url('/Logout')}}" class="profile-dropdown-item">
                                    <div class="inner1"><img class="object-fit-cover" src="logos//8.png" alt="jacket">
                                    </div>
                                    <div class="inner2">
                                        {{ getJsonLocalization('homeheader', 'logout')}}
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- <div class="hamburger d-lg-none d-block ms-auto">
                    <div class="line line1"></div>
                    <div class="line line2"></div>
                    <div class="line line3"></div>
                </div> -->

            </div>
        </div>
    </div>


</header>


<body>

    <form id="submitSearchRecord" method="GET" action="UserProfile">
        @csrf
        <input type="hidden" value="" name="profileUserEmailID" id="profileUserEmailID">
    </form>
    <script>
        var emailArray = <?php echo json_encode($emailIds); ?>;
        function navigateSearchProfile(userEmail, Session_Email) {
            document.getElementById('profileUserEmailID').value = userEmail;

            document.getElementById('submitSearchRecord').submit();

        }


        setInterval(function () {

            console.log('Trying to Find the Incomming messages...........');
            $.ajax({
                type: 'POST',
                url: "{{ route('countUnreadMessaageCount.post')}}",
                data: { 'emailArrayList': emailArray },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (data) {
                    var obj = JSON.parse(data);
                    if (document.getElementById("showMessageCount")) {
                        document.getElementById("showMessageCount").innerHTML = obj.msgCount;
                    }
                    var emailArrays = obj.emailStatus;

                    // Using for...in loop to iterate through the object


                    for (var email in emailArrays) {
                        if (emailArrays.hasOwnProperty(email)) {
                            var status = emailArrays[email];

                            var selector = '[id="islive:' + email + '"]';
                            var clientStatusElement = document.querySelectorAll(selector);
                            // var clientStatus = document.getElementById("islive:" + email);

                            let profile_img = document.getElementById("profile_img:" + email);



                            if (status == 1) {
                                clientStatusElement.forEach(function (element) {
                                    element.style.backgroundColor = '#0acd22'; // Change to the desired color
                                });
                                //clientStatus.style.backgroundColor = '#0acd22';
                                if (profile_img) {
                                    // If the element is found, perform actions here
                                    profile_img.title = 'Online';
                                    // You can manipulate the element or perform other actions
                                }


                            } else {
                                clientStatusElement.forEach(function (element) {
                                    element.style.backgroundColor = 'red'; // Change to the desired color
                                });
                                //clientStatus.style.backgroundColor = 'red';
                                if (profile_img) {
                                    // If the element is found, perform actions here
                                    profile_img.title = 'Offline';
                                    // You can manipulate the element or perform other actions
                                }

                            }
                            // alert("Email: " + email + ", Status: " + status);
                        }
                    }


                }, error: function (xhr, status, error) {
                    //  alert(xhr.responseText);
                }
            });

        }, 4000);

    </script>

    <!-- Modal -->
    <!-- <div class="responsive-div">
        <div class="row align-items-center m-0">
            <div class="col-3 ps-0">
                <img src="logos/watermark.png">
            </div>
            <div class="col-9 py-2">
                <h5>This is only a beta version of the site. the site is not ready yet.</h5>
            </div>
        </div>
    </div> -->

</body>
