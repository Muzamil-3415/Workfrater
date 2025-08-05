<?php
$Session_Email_id = Session::get("emailId");
$messageDateHistory = null;
$myProfilePic = "";
$receiver_email = "";
$chat_group_iD = null;
$startRouten = false;
if (isset($chat_group_id)) {
    $chat_group_iD = $chat_group_id;
    $startRouten = true;
}
$isMobile = preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);



?>
<!DOCTYPE html>
<html lang="en">

<head>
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
    <link rel="stylesheet" href="https://unpkg.com/@yaireo/tagify/dist/tagify.css">
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/responsive.css">
    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="stylesheet" href="css/videocall.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="js/countrypicker.js"></script>
    <script type="text/javascript" src="https://unpkg.com/@yaireo/tagify"></script>
    <script src="js//top_user_search.js" data-search-url="{{ route('searchResult.get') }}"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://unpkg.com/gijgo@1.9.14/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.14/css/gijgo.min.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>


    <style>
        .profile-image-container {
            position: relative;
            width: 120px;
            height: 120px;
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        #uploadButton {
            width: 30px;
            height: 30px;
            padding: 0;
            background-color: #007bff;
            border: none;
            font-size: 18px;
            color: white;
            text-align: center;
        }

        #uploadButton:hover {
            background-color: #0056b3;
        }

        .record-button {
            position: relative;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 10px 20px;
            background-color: #28a745;
            /* Green background */
            color: white;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .record-button:hover {
            background-color: #218838;
            /* Darker green on hover */
        }

        .record-button .circle {
            position: absolute;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: red;
            display: inline-block;
            margin-right: 10px;
            /* Space the circle from the text */
        }


        .lobby-modal {
            max-width: 55%;
        }

        /* Media query for mobile screens (max-width: 767px) */
        @media (max-width: 900px) {
            .lobby-modal {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    @include('homedesktopheader')
    <div class="container-fluid">
        <div class="chat-container mt-4">
            <div class="chat-row">
                <div class="chat-sidebar">
                    <div class="chat-sidebar-header">


                        <div class="user-avatar"
                            style="width: 50px;height: 50px;overflow: hidden;border-radius: 50%;display: inline-block;border: 2px solid #ccc;">
                            <img src="ProfileImages\Images\{{$userProfileData['profile_picture']}}" alt="user img"
                                style="width: 100%;height: 100%;object-fit: cover;">
                        </div>
                        <div class="d-flex gap-2">
                            <div class="box-rounded-30px overflow-visible cursor-pointer bg-lightgrey me-5 mb-2">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#createClassRoom">+Classroom</button>
                            </div>
                        </div>
                    </div>
                    <div class="px-3 py-2">
                        <input class="form-control" autocomplete="off" id="search" type="text" placeholder="Search...">
                    </div>
                    <div class="chat-contacts">
                        @foreach ($meetingLinksList as $meetingLinksEntry)
                                        <div class="single-contact active">
                                            @if($Session_Email_id == $meetingLinksEntry->email_id)
                                                                @if($meetingLinksEntry->link_type == "ClassRoomStudy")
                                                                                    <div class="all-avatars">
                                                                                        <?php

                                                                    $counter = 0;
                                                                    $className = GetStudentsProfilePic::getClassName($meetingLinksEntry->generated_link);
                                                                    $profileArray = GetStudentsProfilePic::getStudentsProfilePic($meetingLinksEntry->generated_link);
                                                                    if (count($profileArray) > 0) {
                                                                        if (count($profileArray) <= 3) {
                                                                            foreach ($profileArray as $profilePic) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         ?>

                                                                                        <div class="contact-avatar" style="cursor: pointer;">
                                                                                            <img src="ProfileImages/Images/{{$profilePic}}" alt="avatar">

                                                                                        </div>
                                                                                        <?php
                                                                            }
                                                                        } else {
                                                                            foreach ($profileArray as $profilePic) {
                                                                                $counter++

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        ?>
                                                                                        @if($counter <= 3)
                                                                                            <div class="contact-avatar" style="cursor: pointer;">
                                                                                                <img src="ProfileImages/Images/{{$profilePic}}" alt="avatar">
                                                                                            </div>
                                                                                        @endif


                                                                                        <?php
                                                                            }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        ?>
                                                                                        @if($counter > 3)
                                                                                            <div class="contact-avatar">
                                                                                                +{{$counter - 3}}
                                                                                            </div>
                                                                                        @endif

                                                                                        <?php

                                                                        }

                                                                    }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        ?>
                                                                                    </div>

                                                                @else


                                                                    <div class="contact-avatar mt-3">
                                                                        <img src="ProfileImages\Images\{{$meetingLinksEntry->participant_profile_pic}}"
                                                                            alt="avatar">

                                                                    </div>
                                                                @endif

                                                                <div class="dropdown single-contact-options">
                                                                    <button class="more-icon dropdown-toggle me-3" type="button" id="dropdownMenuButton2"
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="fa fa-ellipsis-v ps-1" aria-hidden="true"></i>
                                                                    </button>
                                                                    <div aria-labelledby="dropdownMenuButton2"
                                                                        class="custom-dropdown-menu dropdown-menu dropdown-menu-end"
                                                                        aria-labelledby="dropdownMenuButton2" style="wdith:20px;">
                                                                        <a href="{{ route('deleteMeetingLink') }}?generatedLink=<?php        echo $meetingLinksEntry->generated_link;?>"
                                                                            style="wdith:20px;" class="single-item">
                                                                            <div class="icon-box ms-2">
                                                                                <i class="fa fa-user" aria-hidden="true"></i>
                                                                            </div>
                                                                            <div class="content-box">
                                                                                <div><b>Delete Link</b></div>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="contact-short-chat">
                                                                    <div class="inner1">
                                                                        <div class="text-mini line-clamp1">Type: {{$meetingLinksEntry->link_type}}</div>
                                                                        <div class="text-mini line-clamp1">

                                                                            @if (isset($className))
                                                                                Name: {{$className}}
                                                                            @endif


                                                                        </div>
                                                                        <div class="text-mini line-clamp1">Date:
                                                                            <span>{{$meetingLinksEntry->meeting_date}}</span>
                                                                        </div>
                                                                        <div class="text-mini line-clamp1">Time:
                                                                            <span>{{$meetingLinksEntry->meeting_time}}</span>
                                                                        </div>
                                                                        <div class="text-mini ">
                                                                            <p class="pb-0 mb-2"><a href="javascript:void(0);"
                                                                                    onclick="copyVideoLink('https\://www.workfrater.com/joincall?channelId=<?php        echo $meetingLinksEntry->generated_link;?>');"><b>Copy
                                                                                        Video Call Link</b></a></p>
                                                                            @if($meetingLinksEntry->link_type == "ClassRoomStudy")

                                                                                <a href="javascript:void(0);"
                                                                                    onclick="OpenVideoChatDialog('<?php            echo $meetingLinksEntry->generated_link;?>');">
                                                                                    <h6>Start Class</h6>
                                                                            @else

                                                                                <a href="javascript:void(0);"
                                                                                    onclick="OpenVideoChatDialog('<?php            echo $meetingLinksEntry->generated_link;?>' );">
                                                                                    <h6>Start Meeting</h6>
                                                                            @endif

                                                                                </a>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                            @else

                                                <div class="contact-avatar mt-3">
                                                    <img src="ProfileImages\Images\{{$meetingLinksEntry->caller_profile_pic}}" alt="avatar">
                                                </div>
                                                <div class="contact-short-chat">
                                                    <div class="inner1">
                                                        <div class="text-mini line-clamp1">Type: {{$meetingLinksEntry->link_type}}</div>
                                                        <div class="text-mini line-clamp1">Name: {{$meetingLinksEntry->caller_name}}
                                                        </div>
                                                        <div class="text-mini line-clamp1">Date:
                                                            <span>{{$meetingLinksEntry->meeting_date}}</span>
                                                        </div>
                                                        <div class="text-mini line-clamp1">Time:
                                                            <span>{{$meetingLinksEntry->meeting_time}}</span>
                                                        </div>
                                                        <div class="text-mini "> <a href="javascript:void(0);"
                                                                onclick="OpenVideoChatDialogMeeting('<?php        echo $meetingLinksEntry->generated_link;?>');">
                                                                <h6>Join Meeting</h6>
                                                            </a></div>

                                                    </div>
                                                </div>
                                            @endif






                                        </div>
                        @endforeach
                    </div>

                </div>
                <div class="main-chat-box">
                    <div class="main-chat-box-header">
                        <div class="inner1">
                            <div class="contact-avatar">
                                <img src="Images/join-school-image4.png" alt="avatar" style="display:none;">
                            </div>
                            <div class="contact-info">
                                <div class="user-name text-mini" style="display:none;">John Doe</div>
                                <div class="user-status" style="display:none;">Online</div>
                            </div>
                        </div>

                    </div>
                    <div class="main-chat-box-body">
                        <div class="users-conversation" style="height:100vh;">
                            <div class="row">
                                <div class="col-md-2 ps-md-5 pt-2"><b>Join Meeting:</b></div>
                                <div class="col-md-8 col-10"> <input type="text" autocomplete="off" class="form-control"
                                        id="exampleInputEmail1" aria-describedby="emailHelp"
                                        placeholder="Past Meeting URL">
                                </div>
                                <div class="col-2"> <button type="submit" class="btn btn-primary">Go</button></div>
                            </div>


                            <div class="row mt-5 d-flex justify-content-center align-items-center">
                                <div class="col-md-3 col-12 pt-2 border offset-md-2 me-md-5" style="border-radius:20%;">
                                    <div class="row">
                                        <div class="col-12 d-flex justify-content-center align-items-center mt-3 mb-3">
                                            <img src="images/join-school-image4.png"
                                                style="height:140px;weight:140px;border-radius:50%;">
                                            <button onclick="scheduleMetting('Normal');"
                                                class="btn btn-primary position-absolute bottom-0 end-0 translate-middle"
                                                style="width: 40px; height: 40px; border-radius: 50%;    display: flex;justify-content: center;align-items: center; padding: 0;font-size: 1.5rem; font-weight: bold;">
                                                +</button>
                                        </div>
                                    </div>
                                    <div class="row pt-0 mt-0">
                                        <div style="font-family: Arial, sans-serif; font-size: 20px; font-weight: bold;"
                                            class="col-12 d-flex justify-content-center align-items-center mt-1 mb-1">
                                            Normal Meeting</div>
                                    </div>
                                </div>

                                <div class="col-md-6 d-flex justify-content-center align-items-center">A normal video
                                    call with a presenter and an audience. The call can be recorded. </div>
                            </div>



                            <div class="row mt-3 d-flex justify-content-center align-items-center">
                                <div class="col-md-3 col-12 pt-2 border" style="border-radius:20%;">
                                    <div class="row">
                                        <div class="col-12">
                                            <div
                                                class="col-12 d-flex justify-content-center align-items-center mt-3 mb-3">
                                                <img src="images/join-school-image4.png"
                                                    style="height:140px;weight:140px;border-radius:50%;">
                                                <button  onclick="scheduleMetting('Job');"
                                                    class="btn btn-primary position-absolute bottom-0 end-0 translate-middle"
                                                    style="width: 40px; height: 40px; border-radius: 50%;    display: flex;justify-content: center;align-items: center; padding: 0;font-size: 1.5rem; font-weight: bold;">
                                                    +</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row pt-0 mt-0">
                                        <div style="font-family: Arial, sans-serif; font-size: 16px; font-weight: bold;"
                                            class="col-12 d-flex justify-content-center align-items-center mt-1 mb-1">
                                            Job Interview Meeting</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-12 pt-2 border ms-md-2" style="border-radius:20%;">
                                    <div class="row">
                                        <div class="col-12">
                                            <div
                                                class="col-12 d-flex justify-content-center align-items-center mt-3 mb-3">
                                                <img src="images/join-school-image4.png"
                                                    style="height:140px;weight:140px;border-radius:50%;">
                                                <button data-bs-toggle="modal" data-bs-target="#scheduleClassRoom"
                                                    class="btn btn-primary position-absolute bottom-0 end-0 translate-middle"
                                                    style="width: 40px; height: 40px; border-radius: 50%;    display: flex;justify-content: center;align-items: center; padding: 0;font-size: 1.5rem; font-weight: bold;">
                                                    +</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row pt-0 mt-0">
                                        <div style="font-family: Arial, sans-serif; font-size: 16px; font-weight: bold;"
                                            class="col-12 d-flex justify-content-center align-items-center mt-1 mb-1">
                                            Classroom</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-12 pt-2 border border ms-md-2" style="border-radius:20%;">
                                    <div class="row">
                                        <div class="col-12">
                                            <div
                                                class="col-12 d-flex justify-content-center align-items-center mt-3 mb-3">
                                                <img src="images/join-school-image4.png"
                                                    style="height:140px;weight:140px;border-radius:50%;">
                                                <button
                                                    class="btn btn-primary position-absolute bottom-0 end-0 translate-middle"
                                                    style="width: 40px; height: 40px; border-radius: 50%;    display: flex;justify-content: center;align-items: center; padding: 0;font-size: 1.5rem; font-weight: bold;">
                                                    +</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row pt-0 mt-0">
                                        <div style="font-family: Arial, sans-serif; font-size: 16px; font-weight: bold;"
                                            class="col-12 d-flex justify-content-center align-items-center mt-1 mb-1">
                                            Test/Exam</div>
                                    </div>
                                </div>
                            </div>


                            <div class="row d-flex justify-content-center align-items-center mt-2">
                                <div class="col-md-3 col-12" style="border-radius:20%;">
                                    <div class="row">
                                        <div class="col-12">
                                            A simple job interview meeting between two peoples.
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-3 col-12  ms-md-2" style="border-radius:20%;">
                                    <div class="row">
                                        <div class="col-12">
                                            a virtual classroom where a teacher presents a course to multiple students.
                                            The teacher can record the screen and the webcam of each
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-3 col-12    ms-md-2" style="border-radius:20%;">
                                    <div class="row">
                                        <div class="col-12">
                                            A classroom where a teacher can offer tests to do to students their screen
                                            and their webcam will be recorded inside a video
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>


    </div>






    <div class="modal fade" id="createClassRoom" tabindex="-1" aria-labelledby="blockUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="blockUserModalLabel">Create Class Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                @csrf
                <div class="modal-body">
                    <div class="text-center">
                        <div class="row">
                            <div class="col-4">Classroom Name</div>
                            <div class="col-6">
                                <input type="text" autocomplete="off" id="setClassName" name="setClassName"
                                    class="form-control" list="mylist">
                                <datalist id="mylist">
                                    @foreach ($studentClassInfo as $rowClassName)
                                        <option value="{{$rowClassName['class_name']}}">
                                    @endforeach
                                </datalist>
                            </div>
                        </div>


                        <div class="row mt-1">
                            <div class="col-md-4"></div>
                            <div class="col-md-2">
                                <input type="text" autocomplete="off" class="form-control" id="searchUser"
                                    onkeyup="searchResultForCreatingClass(this.value)" placeholder="Search User"
                                    style="width:220px;" autocomplete="off">
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <b>Student Added:</b><label id="student_count" style="margin-left:10px;"> 0 </label>
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-md-12" style="overflow-y: auto;" id="UserAppendsListForClassroom">

                                @foreach ($recordOrganisation as $indRow)
                                    @if($Session_Email_id != $indRow['email_id'])
                                        <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                            <div class="col-2 d-flex justify-content-center align-items-center custom-height">
                                                <img src="ProfileImages\Images\{{$indRow['profile_picture']}}"
                                                    style="width:50px;height:50px;border-radius:50%;">
                                            </div>
                                            <div class="col-4">
                                                <p style="padding:0px;margin:0px;">
                                                    {{$indRow['first_name'] . '  ' . $indRow['second_name']}}
                                                </p>
                                                <p style="padding:0px;margin:0px;font-size:12px;"> {{$indRow['email_id']}}
                                                </p>
                                            </div>
                                            <div class="col-2 d-flex justify-content-center align-items-center custom-height">
                                                Org</div>
                                            <div class="col-4 d-flex justify-content-center align-items-center custom-height">
                                                <button type="button" onclick="addStudentToClass('{{$indRow['email_id']}}')"
                                                    class="btn " style="color:blue;border:1px solid #EEEAE9;">Add To
                                                    Class</button>
                                            </div>
                                        </div>
                                    @endif

                                @endforeach
                                @foreach ($recordIndividual as $indRow)
                                    @if($Session_Email_id != $indRow['email_id'])
                                        <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                            <div class="col-2 d-flex justify-content-center align-items-center custom-height">
                                                <img src="ProfileImages\Images\{{$indRow['profile_picture']}}"
                                                    style="width:50px;height:50px;border-radius:50%;">
                                            </div>
                                            <div class="col-4">
                                                <p style="padding:0px;margin:0px;">
                                                    {{$indRow['first_name'] . '  ' . $indRow['second_name']}}
                                                </p>
                                                <p style="padding:0px;margin:0px;font-size:12px;"> {{$indRow['email_id']}}
                                                </p>
                                            </div>
                                            <div class="col-2 d-flex justify-content-center align-items-center custom-height">
                                                Ind</div>
                                            <div class="col-4 d-flex justify-content-center align-items-center custom-height">
                                                <button type="button"
                                                    onclick="addStudentToClass('{{$indRow['email_id']}}','{{$indRow['first_name']}}','{{$indRow['second_name']}}','{{$indRow['profile_picture']}}')"
                                                    class="btn " style="color:blue;border:1px solid #EEEAE9;">Add To
                                                    Class</button>
                                            </div>
                                        </div>
                                    @endif

                                @endforeach

                                @foreach ($recordEdu as $indRow)
                                    @if($Session_Email_id != $indRow['email_id'])
                                        <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                            <div class="col-2 d-flex justify-content-center align-items-center custom-height">
                                                <img src="ProfileImages\Images\{{$indRow['profile_picture']}}"
                                                    style="width:50px;height:50px;border-radius:50%;">
                                            </div>
                                            <div class="col-4">
                                                <p style="padding:0px;margin:0px;">
                                                    {{$indRow['first_name'] . '  ' . $indRow['second_name']}}
                                                </p>
                                                <p style="padding:0px;margin:0px;font-size:12px;"> {{$indRow['email_id']}}
                                                </p>
                                            </div>
                                            <div class="col-2 d-flex justify-content-center align-items-center custom-height">
                                                Edu</div>
                                            <div class="col-4 d-flex justify-content-center align-items-center custom-height">
                                                <button type="button" onclick="addStudentToClass('{{$indRow['email_id']}}')"
                                                    class="btn " style="color:blue;border:1px solid #EEEAE9;">Add To
                                                    Class</button>
                                            </div>
                                        </div>
                                    @endif

                                @endforeach
                            </div>
                        </div>

                        <br>


                    </div>
                </div>

            </div>
        </div>
    </div>




    <div class="modal fade" id="normalMeetingDialog" tabindex="-1" aria-labelledby="blockUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="blockUserModalLabel">Schedule Normal Metting </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('generateNormalMeeting')}}" method="POST" id="submitNormalMeetingForm"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="text-center">
                            <div class="row">
                                <div class="col-3">Pick Date:</div>
                                <div class="col-6">
                                    <input id="datepicker" width="220" name="datepicker" />
                                    <script>
                                        $('#datepicker').datepicker({
                                            uiLibrary: 'bootstrap5'
                                        });
                                    </script>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">Pick Time:</div>
                                <div class="col-6">
                                    <div class="cs-form">
                                        <input type="time" class="form-control" value="10:05 AM" name="meetingTime" />
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-4">Pick Participant:</div>
                                <div class="col-6">
                                    <button type="button" class="wf-btn wf-btn-danger text-mini" data-bs-dismiss="modal"
                                        data-bs-toggle="modal" data-bs-target="#searchUserModal">Pick</button>
                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-2 me-0 offset-md-2"><img src=""
                                        style="width:60px;height:60px;border-radius:50%;display:none"
                                        id="normalMeetingPersonProfileImage"></div>
                                <div class="col-4 d-flex justify-content-center align-items-center ms-0">
                                    <h4 id="normalMeetingPersonName"></h4>
                                </div>
                                <div class="col-4 "><label id="normalMeetingPersonAccountType"></label></div>
                            </div>
                            <input type="hidden" name="participentEmailNormalMeeting"
                                id="participentEmailNormalMeeting">
                            <input type="hidden" name="fullNameNormalMeeting" id="fullNameNormalMeeting">
                            <input type="hidden" name="profilePicNormalMeeting" id="profilePicNormalMeeting">
                            <input type="hidden" name="link_typeNormalMeeting" id="link_typeNormalMeeting" value="NormalMeeting">
                            <input type="hidden" class="form-control" id="name_of_the_meeting_submit"
                                name="name_of_the_meeting_submit" style="display: none;" />
                            <input type="file" id="logyProfilePic" name="logyProfilePic" style="display: none;"
                                class="d-none" accept="image/*" onchange="previewImage(event)" />
                            <input type="file" id="backgroun_img" name="backgroun_img" style="display: none;"
                                accept="image/*" onchange="previewImage2(event)" />
                            <input type="hidden" name="withoutAnAccountJoinForSubmit" id="withoutAnAccountJoinForSubmit"
                                value="no">
                            <input type="hidden" name="directEntryToLobyVideoForSubmit"
                                id="directEntryToLobyVideoForSubmit" value="no">
                            <input type="hidden" value="no" name="doYouWantTickerTextForSubmit"
                                id="doYouWantTickerTextForSubmit">
                            <input type="hidden" name="Ticker_TextTextForSubmit" id="Ticker_TextTextForSubmit">
                            <input type="hidden" value="no" name="doYouWantTickerTextVideoCallingForSubmit"
                                id="doYouWantTickerTextVideoCallingForSubmit">
                            <input type="hidden" name="Ticker_TextTextVideoCallingForSubmit"
                                id="Ticker_TextTextVideoCallingForSubmit">
                            <input type="hidden" value="no" name="allowChatPanelTextForSubmit"
                                id="allowChatPanelTextForSubmit">
                            <input type="hidden" value="no" name="canPeopleSeeWaitingLobbyForSubmit"
                                id="canPeopleSeeWaitingLobbyForSubmit">
                            <input type="file" id="introductionVideo" name="introductionVideo" style="display: none;"
                                accept="video/*" onchange="handleVideoSelection(event)" />
                            <input type="hidden" name="uploadIntroductionVideoFileName"
                                id="uploadIntroductionVideoFileName" value="no_file">
                            <input type="hidden" name="canUserJoinUsingCellPhoneForSubmit"
                                id="canUserJoinUsingCellPhoneForSubmit" value="no">
                            <br>
                            <div class="d-flex gap-1 justify-content-center">
                                <button type="button" onclick="submitMeetingForm();"
                                    class="wf-btn wf-btn-danger text-mini">Generate Call Link</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>








    <!-- Model 1 for getting information about meeting....................................... -->
    <div class="modal" id="NormalMeetingBasicInfo" tabindex="-1" aria-labelledby="blockUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog lobby-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="label1">Create a Normal Metting </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center">
                        <div class="row">
                            <div class="col-12">
                                <h3>Basic Information</h3>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-12">Name of the Meeting</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12"> <input type="text" autocomplete="off" class="form-control"
                                            id="name_of_the_meeting" /></div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">Profile Picture</div>
                                </div><br>
                                <div class="row">
                                    <div class="col-md-12 d-flex align-items-center justify-content-center">
                                        <!-- Circle Image -->
                                        <div class="profile-image-container position-relative">
                                            <img id="profileImage"
                                                style="width: 100px;height: 100px;  object-fit: cover; border-radius: 50%; border: 3px solid #007bff;"
                                                class="profile-img rounded-circle" />
                                            <!-- Plus Icon (for uploading a new picture) -->
                                            <button type="button"
                                                class="btn btn-primary position-absolute top-40 start-18 translate-middle rounded-circle"
                                                id="uploadButton">
                                                <span class="text-white" style="font-size: 24px;">+</span>
                                            </button>
                                            <!-- Hidden File Input -->

                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6" style="display: block;">
                                <div class="row">
                                    <div class="col-md-12">Background Image Of Lobby<br>(1600 x 900)</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8 offset-md-2"
                                        style="border: 2px solid black; wdith:100%;height:20vh;border-radius: 10px;;"
                                        id="imageContainer">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="button" class="wf-btn wf-btn-primary text-mini mt-2"
                                            id="pickImageBtn">Pick an
                                            Image</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6"></div>

                            <div class="col-md-6"><button type="button" class="wf-btn wf-btn-danger text-mini mt-2"
                                    onclick="ShowAccessibilityModel();">Next
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <script>
            // Get the elements
            const uploadButton = document.getElementById("uploadButton");
            const fileInput = document.getElementById("logyProfilePic");
            const profileImage = document.getElementById("profileImage");

            // Trigger the file input when the upload button is clicked
            uploadButton.addEventListener("click", function () {
                fileInput.click(); // Simulate a click on the hidden file input
            });

            // Preview the selected image
            function previewImage(event) {
                const file = event.target.files[0]; // Get the selected file

                if (file) {
                    const reader = new FileReader();

                    // When the file is loaded, set it as the source for the profile image
                    reader.onload = function (e) {
                        profileImage.src = e.target.result;
                    }

                    reader.readAsDataURL(file); // Read the file as a Data URL
                }
            }


            const pickImageBtn = document.getElementById('pickImageBtn');
            const imageInput = document.getElementById('backgroun_img');
            const imageContainer = document.getElementById('imageContainer');

            // When the button is clicked, trigger the file input
            pickImageBtn.addEventListener('click', function () {
                imageInput.click(); // Open the file picker dialog
            });

            // Function to preview the image and set it as the background
            function previewImage2(event) {
                const file = event.target.files[0]; // Get the selected file

                if (file) {
                    const reader = new FileReader();

                    // When the file is loaded, set it as the background of the div
                    reader.onload = function (e) {
                        imageContainer.style.backgroundImage = `url(${e.target.result})`; // Set the image as background
                        imageContainer.style.backgroundSize = 'cover'; // Ensure the image covers the div
                        imageContainer.style.backgroundPosition = 'center'; // Center the image
                    }

                    reader.readAsDataURL(file); // Read the file as a Data URL
                }
            }
        </script>
    </div>

    <!-- //.......................................................................................... -->


    <div class="modal" id="NormalMeetingBasicInfoAccessibility" tabindex="-1" aria-labelledby="blockUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog lobby-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="label2">Create a Normal Metting </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center">
                        <div class="row">
                            <div class="col-12">
                                <h3>Accessibility of the meeting</h3>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-12 d-flex">
                                        <h4>Can someone without an account join the meeting:</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 ">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="withoutAnAccountJoin"
                                                id="yesOption" value="yes">
                                            <label class="form-check-label" for="yesOption">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="withoutAnAccountJoin"
                                                id="noOption" value="no">
                                            <label class="form-check-label" for="noOption">No</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 d-flex">
                                        <h4>Can people in the lobby enters directly the video call:</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 ">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="directEntryToLobyVideo"
                                                id="yesOption" value="yes">
                                            <label class="form-check-label" for="yesOption">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="directEntryToLobyVideo"
                                                id="noOption" value="no">
                                            <label class="form-check-label" for="noOption">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-6"><button type="button" class="wf-btn wf-btn-danger text-mini mt-2"
                                    onclick="ShowBasicInfoModel();">Previous</button></div>

                            <div class="col-6"><button type="button" class="wf-btn wf-btn-danger text-mini mt-2"
                                    onclick="ShowMeetingBasicInfoLobyOption();">Next</button></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <div class="modal" id="NormalMeetingBasicInfoLobyOption" tabindex="-1" aria-labelledby="blockUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog lobby-modal" >
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="label3">Create a Normal Metting </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center">
                        <div class="row">
                            <div class="col-12">
                                <h3>Lobby Options</h3>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-12 d-flex">
                                        <h4>Do you want a text ticker in your lobby?</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 ">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="doYouWantTickerText"
                                                id="yesOption" value="yes" onclick="enableLobbyTextArea();">
                                            <label class="form-check-label" for="yesOption">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="doYouWantTickerText"
                                                id="noOption" value="no" onclick="disableLobbyTextArea();">
                                            <label class="form-check-label" for="noOption">No</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row"  id="tickerTextLabelLobbyRow" style="display: none;">
                                    <div class="col-md-12 d-flex">
                                        <h4>Text Ticker Content:</h4>
                                    </div>
                                </div>
                                <div class="row" id="tickerTextLobbyRow" style="display: none;">
                                    <div class="col-md-12 ">

                                        <textarea class="form-control" id="Ticker_Text" name="Ticker_Text"
                                            style="resize: none;" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 d-flex">
                                        <h4>Chat pannel in the lobby?</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 ">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="allowChatPanel"
                                                id="yesOption" value="yes">
                                            <label class="form-check-label" for="yesOption">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="allowChatPanel"
                                                id="noOption" value="no">
                                            <label class="form-check-label" for="noOption">No</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 text-start">
                                        <h4>Can people in the lobby see whoelse in waiting in the lobby:</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 ">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="canPeopleSeeWaitingLobby"
                                                id="yesOption" value="yes">
                                            <label class="form-check-label" for="yesOption">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="canPeopleSeeWaitingLobby"
                                                id="noOption" value="no">
                                            <label class="form-check-label" for="noOption">No</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 d-flex">
                                        <h4>Can users on cellphone join
                                            this meeting?</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 ">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="canUserJoinUsingCellPhone" id="yesOption" value="yes">
                                            <label class="form-check-label" for="yesOption">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="canUserJoinUsingCellPhone" id="noOption" value="no">
                                            <label class="form-check-label" for="noOption">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col-6"><button type="button" class="wf-btn wf-btn-danger text-mini mt-2"
                                    onclick="ShowNormalMeetingBasicInfoAccessibilityTab();">Previous</button></div>

                            <div class="col-6"><button type="button" class="wf-btn wf-btn-danger text-mini mt-2"
                                    onclick="NormalMeetingCallingPageTicker();">Next</button></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <script>
            function enableLobbyTextArea() {
                document.getElementById("tickerTextLobbyRow").style.display = "block";
                document.getElementById("tickerTextLabelLobbyRow").style.display = "block";
            }
            function disableLobbyTextArea() {
                document.getElementById("tickerTextLobbyRow").style.display = "none";
                document.getElementById("tickerTextLabelLobbyRow").style.display = "none";
            }
        </script>
    </div>



    <div class="modal" id="NormalMeetingCallingPageTicker" tabindex="-1" aria-labelledby="blockUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog lobby-modal" >
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="label4">Create a Normal Metting </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center">
                        <div class="row">
                            <div class="col-12">
                                <h3>Video Calling Settings</h3>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-12 d-flex">
                                        <h4>Do you want a text ticker in your Video Call?</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 ">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                onclick="enableVideoCallingTextArea();"
                                                name="doYouWantTickerTextForVideoPage" id="yesOption" value="yes">
                                            <label class="form-check-label" for="yesOption">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                onclick="disableVideoCallingTextArea();"
                                                name="doYouWantTickerTextForVideoPage" id="noOption" value="no">
                                            <label class="form-check-label" for="noOption">No</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="ticker_text_label_video_page" style="display: none;">
                                    <div class="col-md-12 d-flex">
                                        <h4>Text Ticker Content:</h4>
                                    </div>
                                </div>
                                <div class="row" id="ticker_text_video_page" style="display: none;;">
                                    <div class="col-md-12 ">

                                        <textarea class="form-control" id="Ticker_Text_video_page" style="resize: none;"
                                            name="Ticker_Text_video_page" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <script>

                            function enableVideoCallingTextArea() {
                                document.getElementById("ticker_text_video_page").style.display = "block";
                                document.getElementById("ticker_text_label_video_page").style.display = "block";
                            }
                            function disableVideoCallingTextArea() {
                                document.getElementById("ticker_text_video_page").style.display = "none";
                                document.getElementById("ticker_text_label_video_page").style.display = "none";
                            }
                        </script>
                        <div class="row">
                            <div class="col-6"><button type="button" class="wf-btn wf-btn-danger text-mini mt-2"
                                    onclick="ShowMeetingBasicInfoAccessibility();">Previous</button></div>

                            <div class="col-6"><button type="button" class="wf-btn wf-btn-danger text-mini mt-2"
                                    onclick="ShowAddVideoModel();">Next</button></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>




    <div class="modal" id="NormalMeetingBasicInfoAddVideo" tabindex="-1" aria-labelledby="blockUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog lobby-modal" >
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="label5">Create a Normal Metting </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center">
                        <div class="row">
                            <div class="col-12">
                                <h3>Lobby Options</h3>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="row">
                                    <div class="col-md-12 d-flex">
                                        <h4>Add an intro video</h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 text-start">
                                        <h5>You can add an intro video to your lobby. Participants will see this video
                                            when they join the lobby. You can either record your video or upload one.
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3"><button type="button" class="wf-btn wf-btn-primary text-mini mt-2"
                                    id="uploadVideoBtn">Upload
                                    Video </button></div>

                            <div class="col-3 ms-2"><button type="button" onclick="ShowVideoRecorderFrame();"
                                    class="wf-btn wf-btn-primary text-mini mt-2">Record
                                    Video</button></div>
                        </div> <br>
                        <div class="row" id="file_selected_row" style="display: none;">
                            <div class="col-md-12 text-start">
                                <div class="alert alert-success d-flex align-items-center" role="alert">
                                    <i class="bi bi-check-circle-fill me-2" style="font-size: 1.5rem;"></i>
                                    <span class="fs-5">File Selected Successfully</span>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="progress_bar_row" style="display: none;">
                            <div class="col-md-12 text-start">
                                <div id="progress-container" style="width: 100%; background-color: #f3f3f3;">
                                    <div id="progress-bar" style="width: 0%; height: 20px; background-color: #4caf50;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="file_uploaded_successfully" style="display: none;">
                            <div class="col-md-12 text-start">
                                <div class="alert alert-success d-flex align-items-center" role="alert">
                                    <i class="bi bi-check-circle-fill me-2" style="font-size: 1.5rem;"></i>
                                    <span class="fs-5">File Uploaded Successfully Successfully</span>
                                </div>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-6"><button type="button" onclick="showNormalMeetingCallingPageTicker();"
                                    class="wf-btn wf-btn-danger text-mini mt-2">Previous</button></div>

                            <div class="col-6" style="display: none;" id="upload_div"><button type="button"
                                    onclick="uploadIntroVideo();"
                                    class="wf-btn wf-btn-danger text-mini mt-2">Upload</button></div>


                            <div class="col-6" id="next_div"><button type="button" onclick="showMeetingScheduleModel();"
                                    class="wf-btn wf-btn-danger text-mini mt-2">Next</button></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <script>
            // Get the button and input elements
            const uploadVideoBtn = document.getElementById('uploadVideoBtn');
            const videoInput = document.getElementById('introductionVideo');


            // When the button is clicked, trigger the hidden file input
            uploadVideoBtn.addEventListener('click', function () {
                videoInput.click(); // Open the file picker dialog
            });

            // Handle the video file selection
            function handleVideoSelection(event) {
                const file = event.target.files[0]; // Get the selected file

                document.getElementById("file_selected_row").style.display = "block";
                document.getElementById("upload_div").style.display = "block";
                document.getElementById("next_div").style.display = "none";
                if (file) {
                    const videoURL = URL.createObjectURL(file); // Create a URL for the selected video


                }
            }
        </script>

    </div>





    <div class="modal" id="NormalMeetingBasicInfoVideoRecordingFrame" tabindex="-1"
        aria-labelledby="blockUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="label6">Create a Normal Metting </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center text-sm-start">
                        <div class="row">
                            <div class="col-12">
                                <h3>Record an introduction video to your meeting</h3>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-12 border">
                                        <video id="videoElement" style=" object-fit: contain;" width="450" height="300"
                                            controls autoplay muted>
                                            <source src="your-video-file.mp4" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-4"><button type="buttoon" onclick="muteMic();"
                                    class="wf-btn wf-btn-primary text-mini mt-2" id="muteButton">Mic</button>

                                </div>
                                <div class="col-4">
                                <button type="buttoon" onclick="muteVideo();"
                                class="wf-btn wf-btn-primary text-mini mt-2" id="videoButton">cam</button>
                                </div>
                                <div class="col-4">
                                <button class="record-button mt-2" type="button" style="width:80px;height:40px;"
                                    onclick="recordVideo();">
                                    <span class="circle" id="recordingCircle" style="margin-left:10px;"></span>

                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        var videoCamStream = null;

        function ShowBasicInfoModel() {
            $('#NormalMeetingBasicInfo').modal('show');
            $('#NormalMeetingBasicInfoAccessibility').modal('hide');
        }

        function ShowAccessibilityModel() {
            $('#NormalMeetingBasicInfoAccessibility').modal('show');
            $('#NormalMeetingBasicInfo').modal('hide');
        }

        function ShowMeetingBasicInfoLobyOption() {
            $('#NormalMeetingBasicInfoLobyOption').modal('show');
            $('#NormalMeetingBasicInfoAccessibility').modal('hide');
        }

        function ShowMeetingBasicInfoAccessibility() {
            $('#NormalMeetingBasicInfoLobyOption').modal('show');
            $('#NormalMeetingCallingPageTicker').modal('hide');
        }

        function NormalMeetingCallingPageTicker() {
            $('#NormalMeetingCallingPageTicker').modal('show');
            $('#NormalMeetingBasicInfoLobyOption').modal('hide');

        }

        function NormalMeetingBasicInfoLobyOption() {
            $('#NormalMeetingBasicInfoLobyOption').modal('show');
            $('#NormalMeetingBasicInfoAccessibility').modal('hide');
        }

        function ShowAddVideoModel() {

            $('#NormalMeetingBasicInfoAddVideo').modal('show');
            $('#NormalMeetingCallingPageTicker').modal('hide');
        }

        function showMeetingScheduleModel() {
            $('#normalMeetingDialog').modal('show');
            $('#NormalMeetingBasicInfoAddVideo').modal('hide');

        }

        function showNormalMeetingCallingPageTicker() {
            $('#NormalMeetingCallingPageTicker').modal('show');
            $('#NormalMeetingBasicInfoAddVideo').modal('hide');
        }

        function ShowNormalMeetingBasicInfoAccessibilityTab() {
            $('#NormalMeetingBasicInfoAccessibility').modal('show');
            $('#NormalMeetingBasicInfoLobyOption').modal('hide');
        }

        function ShowVideoRecorderFrame() {

            $('#NormalMeetingBasicInfoVideoRecordingFrame').modal('show');
            startVideoCam();
        }

        function scheduleMetting(type){

            if(type=='Normal'){
                document.getElementById("label1").innerHTML="Create Normal Meeting";
                document.getElementById("label2").innerHTML="Create Normal Meeting";
                document.getElementById("label3").innerHTML="Create Normal Meeting";
                document.getElementById("label4").innerHTML="Create Normal Meeting";
                document.getElementById("label5").innerHTML="Create Normal Meeting";
                document.getElementById("label6").innerHTML="Create Normal Meeting";
                document.getElementById("link_typeNormalMeeting").value="NormalMeeting";


            }else if(type="Job"){
                document.getElementById("label1").innerHTML="Create Job Interview Meeting";
                document.getElementById("label2").innerHTML="Create Interview Meeting";
                document.getElementById("label3").innerHTML="Create Interview Meeting";
                document.getElementById("label4").innerHTML="Create Interview Meeting";
                document.getElementById("label5").innerHTML="Create Interview Meeting";
                document.getElementById("label6").innerHTML="Create Interview Meeting";
                document.getElementById("link_typeNormalMeeting").value="JobMeeting";
            }

            $('#NormalMeetingBasicInfo').modal('show');
        }

        function uploadIntroVideo() {
            // Show progress bar and hide file selection
            document.getElementById('progress_bar_row').style.display = "block";
            document.getElementById('file_selected_row').style.display = "none";

            // Get the selected video file
            const fileInput = document.getElementById('introductionVideo');
            const videoFile = fileInput.files[0];
            var fileName = "no_file";
            // Check if a file is selected
            if (videoFile) {
                fileName = videoFile.name; // Get the file name with extension
                // Optional: alert the selected file name
            } else {
                alert("No file selected.");
                return; // Exit the function if no file is selected
            }

            // Create a new FormData object to append the file and CSRF token
            const formData = new FormData();
            formData.append('introductionVideo', videoFile); // Append the file
            formData.append('_token', $('meta[name="csrf-token"]').attr('content')); // Append CSRF token for security

            // Make the AJAX request
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Send CSRF token in headers
                },
                type: 'POST',
                url: "{{route('uploadlobbyIntroductionVideo.post')}}", // Endpoint for uploading video
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Let FormData handle the content type
                xhr: function () {
                    var xhr = new XMLHttpRequest();
                    // Track the progress of the upload
                    xhr.upload.addEventListener('progress', function (e) {
                        if (e.lengthComputable) {
                            const percent = (e.loaded / e.total) * 100;
                            // Update the progress bar width
                            document.getElementById('progress-bar').style.width = percent + '%';
                        }
                    });
                    return xhr; // Return the xhr object to handle events
                },
                success: function (data) {
                    var obj = JSON.parse(data);
                    if (obj.success) {
                        document.getElementById("uploadIntroductionVideoFileName").value = fileName;
                        document.getElementById("file_uploaded_successfully").style.display = "block";
                        document.getElementById("next_div").style.display = "block";
                        document.getElementById("upload_div").style.display = "none";
                        document.getElementById("progress_bar_row").style.display = "none";
                        // Optionally, reset or handle other UI changes here
                    } else {
                        alert('Error during upload: ');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Error uploading video: ' + error);
                }
            });
        }




        function startVideoCam() {
            navigator.mediaDevices.getUserMedia({
                width: {
                    ideal: 450
                },
                height: {
                    ideal: 300
                },
                video: true,
                audio: true
            })
                .then(function (stream) {
                    // Get the video element
                    videoCamStream = stream;
                    const videoElement = document.getElementById('videoElement');

                    // Set the video element's source to the stream from the camera
                    videoElement.srcObject = stream;
                })
                .catch(function (error) {
                    console.error('Error accessing the camera: ', error);
                });
        }
        let videoRecord = false;
        let mediaRecorder;
        let recordedChunks = [];
        let blinkInterval;
        let blob = null;
        function recordVideo() {
            if (videoRecord == true) {
                mediaRecorder.stop(); // Stop recording
                videoRecord = false; // Update the state
                return;
            }
            startBlinking();
            videoRecord = true;
            mediaRecorder = new MediaRecorder(videoCamStream);
            mediaRecorder.ondataavailable = function (event) {
                recordedChunks.push(event.data);
                console.log('start recording.........................................');
            };
            mediaRecorder.onstop = function () {
                blob = new Blob(recordedChunks, {
                    type: 'video/webm'
                });
                stopBlinking();
                $('#NormalMeetingBasicInfoVideoRecordingFrame').modal('hide');
                document.getElementById('progress_bar_row').style.display = "block";
                // Upload the video to the server
                uploadVideo(blob);
            };

            mediaRecorder.start();

        }


        function startBlinking() {
            // Start blinking the circle between red and green
            let isRed = true; // To toggle between red and green
            blinkInterval = setInterval(function () {
                const circle = document.getElementById('recordingCircle');
                circle.style.backgroundColor = isRed ? 'red' : 'green';
                isRed = !isRed; // Toggle color
            }, 500); // Toggle color every 500ms (half second)
        }

        function stopBlinking() {
            // Stop the blinking effect
            clearInterval(blinkInterval);
            const circle = document.getElementById('recordingCircle');
            circle.style.backgroundColor = 'red'; // Reset to red when stopped
        }

        var muteMicc = false;
        function muteMic() {
            if (muteMicc == false) {
                muteMicc = true;
                muteAudio();
                document.getElementById("muteButton").classList.remove("wf-btn-primary");
                document.getElementById("muteButton").classList.add("wf-btn-danger");

            } else {
                muteMicc = false;
                document.getElementById("muteButton").classList.remove("wf-btn-danger");
                document.getElementById("muteButton").classList.add("wf-btn-primary");

                unmuteAudio();
            }

        }


        function muteAudio() {
            if (videoCamStream) {
                const audioTrack = videoCamStream.getAudioTracks()[0];  // Get the first audio track
                if (audioTrack) {
                    audioTrack.enabled = false;  // Disable the audio track, essentially muting it
                    console.log('Audio muted');
                }
                const videoElement = document.getElementById('videoElement');
                videoElement.muted = true;  // Mute the video element's audio
            }
        }

        function unmuteAudio() {
            if (videoCamStream) {
                const audioTrack = videoCamStream.getAudioTracks()[0];  // Get the first audio track
                if (audioTrack) {
                    audioTrack.enabled = true;  // Enable the audio track, unmuting it
                    console.log('Audio unmuted');
                }
                const videoElement = document.getElementById('videoElement');
                videoElement.muted = false;  // Unmute the video element's audio
                console.log('Audio unmuted');
            }
        }

        var muteVideoo = false;
        function muteVideo() {
            if (muteVideoo == false) {
                muteVideoo = true;
                stopVideo();
                document.getElementById("videoButton").classList.remove("wf-btn-primary");
                document.getElementById("videoButton").classList.add("wf-btn-danger");
            } else {
                muteVideoo = false;
                starVideo();
                document.getElementById("videoButton").classList.remove("wf-btn-danger");
                document.getElementById("videoButton").classList.add("wf-btn-primary");
            }

        }
        function stopVideo() {
            if (videoCamStream) {
                const videoTrack = videoCamStream.getVideoTracks()[0];  // Get the first video track
                if (videoTrack) {
                    videoTrack.stop();  // Stop the video track in the stream
                    console.log('Video track stopped');
                    videoElement.srcObject = null;
                }
            }
        }

        function starVideo() {
            if (videoCamStream) {
                const videoTrack = videoCamStream.getVideoTracks()[0];  // Get the first video track
                if (videoTrack) {
                    startVideoCam(); // Stop the video track in the stream
                    console.log('Video track stopped');
                }
                videoElement.srcObject = videoCamStream;
            }
        }



        function uploadVideo(blob) {

            document.getElementById('progress_bar_row').style.display = "block";

            // Create a new FormData object to append the file and CSRF token
            const formData = new FormData();
            formData.append('file', blob);
            let randomDecimal = Math.random() * 999999 + 1;
            var videoName = "IntroVideo" + randomDecimal + ".mp4";
            formData.append('videoName', videoName); // Append the file
            formData.append('_token', $('meta[name="csrf-token"]').attr('content')); // Append CSRF token for security

            // Make the AJAX request
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Send CSRF token in headers
                },
                type: 'POST',
                url: "{{route('uploadlobbyIntroductionVideoRecorded.post')}}", // Endpoint for uploading video
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Let FormData handle the content type
                xhr: function () {
                    var xhr = new XMLHttpRequest();
                    // Track the progress of the upload
                    xhr.upload.addEventListener('progress', function (e) {
                        if (e.lengthComputable) {
                            const percent = (e.loaded / e.total) * 100;
                            // Update the progress bar width
                            document.getElementById('progress-bar').style.width = percent + '%';
                        }
                    });
                    return xhr; // Return the xhr object to handle events
                },
                success: function (data) {
                    var obj = JSON.parse(data);
                    if (obj.success) {
                        document.getElementById(" uploadIntroductionVideoFileName").value = fileName;
                        document.getElementById("file_uploaded_successfully").style.display = "block";
                        document.getElementById("next_div").style.display = "block";
                        document.getElementById("upload_div").style.display = "none";
                        document.getElementById("progress_bar_row").style.display = "none";
                        // Optionally, reset or handle other UI changes here
                    } else {
                        alert('Error during upload: ');
                    }
                },
                error: function (xhr, status, error) {
                    alert('Error uploading video: ' + error);
                }
            });
        }
    </script>
    <!-- ............................................................................................................................. -->

    <div class="modal fade" id="interivewMeetingDialog" tabindex="-1" aria-labelledby="blockUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="blockUserModalLabel">Schedule JOB Interview Metting </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('generateNormalMeeting')}}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="text-center">
                            <div class="row">
                                <div class="col-3">Pick Date:</div>
                                <div class="col-6">
                                    <input id="datepicker1" width="220" name="datepicker" />
                                    <script>
                                        $('#datepicker1').datepicker({
                                            uiLibrary: 'bootstrap5'
                                        });
                                    </script>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">Pick Time:</div>
                                <div class="col-6">
                                    <div class="cs-form">
                                        <input type="time" class="form-control" value="10:05 AM" name="meetingTime" />
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-4">Pick Participant:</div>
                                <div class="col-6">

                                    <button type="button" class="wf-btn wf-btn-danger text-mini" data-bs-dismiss="modal"
                                        data-bs-toggle="modal" data-bs-target="#searchUserModal2">Pick</button>

                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-2 me-0 offset-md-2"><img src=""
                                        style="width:60px;height:60px;border-radius:50%;display:none"
                                        id="jobMeetingPersonProfileImage"></div>
                                <div class="col-4 d-flex justify-content-center align-items-center ms-0">
                                    <h4 id="jobMeetingPersonName"></h4>
                                </div>
                                <div class="col-4 "><label id="jobMeetingPersonAccountType"></label></div>
                            </div>
                            <br>
                            <input type="hidden" name="participentEmail" id="participentEmail1">
                            <input type="hidden" name="fullName" id="fullName1">
                            <input type="hidden" name="profilePic" id="profilePic1">
                            <input type="hidden" name="link_type" value="JobMeeting">
                            <div class="d-flex gap-1 justify-content-center">

                                <button type="submit" class="wf-btn wf-btn-danger text-mini">Generate Call Link</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>




    <div class="modal fade" id="scheduleClassRoom" tabindex="-1" aria-labelledby="blockUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="blockUserModalLabel">Schedule Class Room </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('generateClassRoomLink')}}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="text-center">
                            <div class="row">
                                <div class="col-3">Pick Date:</div>
                                <div class="col-6">
                                    <input id="datepickerClassroom" width="220" name="datepicker" />
                                    <script>
                                        $('#datepickerClassroom').datepicker({
                                            uiLibrary: 'bootstrap5'
                                        });
                                    </script>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">Pick Time:</div>
                                <div class="col-6">
                                    <div class="cs-form">
                                        <input type="time" class="form-control" value="10:05 AM" name="meetingTime" />
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-3">Class Room:</div>
                                <div class="col-6">

                                    <select class="form-select" aria-label="Default select example"
                                        name="class_room_name">
                                        <option selected>Select Class Room</option>
                                        @foreach ($studentClassInfo as $rowClassName)
                                            <option value="{{$rowClassName['class_name']}}">{{$rowClassName['class_name']}}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-2 me-0 offset-md-2"><img src=""
                                        style="width:60px;height:60px;border-radius:50%;display:none"
                                        id="normalMeetingPersonProfileImage"></div>
                                <div class="col-4 d-flex justify-content-center align-items-center ms-0">
                                    <h4 id="normalMeetingPersonName"></h4>
                                </div>
                                <div class="col-4 "><label id="normalMeetingPersonAccountType"></label></div>
                            </div>

                            <input type="hidden" name="fullName" id="fullName" value="classroom">
                            <input type="hidden" name="profilePic" id="profilePic"
                                value="{{$userProfileData['profile_picture']}}">
                            <input type="hidden" name="link_type" value="ClassRoomStudy">
                            <br>
                            <div class="d-flex gap-1 justify-content-center">

                                <button type="submit" class="wf-btn wf-btn-danger text-mini">Generate Call Link</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Seaching the user from database...........................  -->
    <div class="modal fade" id="searchUserModal" tabindex="-1" role="dialog" style="max-height: 80vh;"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-height: 80vh; ">
            <div class="modal-content">
                <div class="modal-header">
                    <input type="text" autocomplete="off" class="form-control" id="searchUser"
                        onkeyup="searchResult(this.value)" placeholder="Search User" style="width:300px;"
                        autocomplete="off">

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="overflow-y: auto;" id="UserAppendsList">
                    @foreach ($recordOrganisation as $indRow)
                        @if($Session_Email_id != $indRow['email_id'])
                            <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                        src="ProfileImages\Images\{{$indRow['profile_picture']}}"
                                        style="width:50px;height:50px;border-radius:50%;"></div>
                                <div class="col-4">
                                    <p style="padding:0px;margin:0px;">
                                        {{$indRow['first_name'] . '  ' . $indRow['second_name']}}
                                    </p>
                                    <p style="padding:0px;margin:0px;font-size:12px;"> {{$indRow['email_id']}}</p>
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height">Org</div>
                                <div class="col-4 d-flex justify-content-center align-items-center custom-height"><button
                                        type="button"
                                        onclick="addParticipant('{{$indRow['email_id']}}','{{$indRow['first_name']}}','{{$indRow['second_name']}}','{{$indRow['profile_picture']}}')"
                                        class="btn" style="color:blue;border:1px solid #EEEAE9;">Add Participant</button></div>
                            </div>
                        @endif

                    @endforeach
                    @foreach ($recordIndividual as $indRow)
                        @if($Session_Email_id != $indRow['email_id'])
                            <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                        src="ProfileImages\Images\{{$indRow['profile_picture']}}"
                                        style="width:50px;height:50px;border-radius:50%;"></div>
                                <div class="col-4">
                                    <p style="padding:0px;margin:0px;">
                                        {{$indRow['first_name'] . '  ' . $indRow['second_name']}}
                                    </p>
                                    <p style="padding:0px;margin:0px;font-size:12px;"> {{$indRow['email_id']}}</p>
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height">Ind</div>
                                <div class="col-4 d-flex justify-content-center align-items-center custom-height"><button
                                        type="button"
                                        onclick="addParticipant('{{$indRow['email_id']}}','{{$indRow['first_name']}}','{{$indRow['second_name']}}','{{$indRow['profile_picture']}}')"
                                        class="btn" style="color:blue;border:1px solid #EEEAE9;">Add Participant</button></div>
                            </div>
                        @endif

                    @endforeach

                    @foreach ($recordEdu as $indRow)
                        @if($Session_Email_id != $indRow['email_id'])
                            <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                        src="ProfileImages\Images\{{$indRow['profile_picture']}}"
                                        style="width:50px;height:50px;border-radius:50%;"></div>
                                <div class="col-4">
                                    <p style="padding:0px;margin:0px;">
                                        {{$indRow['first_name'] . '  ' . $indRow['second_name']}}
                                    </p>
                                    <p style="padding:0px;margin:0px;font-size:12px;"> {{$indRow['email_id']}}</p>
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height">Edu</div>
                                <div class="col-4 d-flex justify-content-center align-items-center custom-height"><button
                                        type="button" onclick="addParticipant('{{$indRow['email_id']}}')" class="btn "
                                        style="color:blue;border:1px solid #EEEAE9;">Add Participant</button></div>
                            </div>
                        @endif

                    @endforeach

                </div>

            </div>
        </div>
    </div>


    <!-- Seaching the user from database...........................  -->
    <div class="modal fade" id="searchUserModal2" tabindex="-1" role="dialog" style="max-height: 80vh;"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="max-height: 80vh; ">
            <div class="modal-content">
                <div class="modal-header">
                    <input type="text" autocomplete="off" class="form-control" id="searchUser"
                        onkeyup="searchResult(this.value)" placeholder="Search User" style="width:300px;"
                        autocomplete="off">

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="overflow-y: auto;" id="UserAppendsList">
                    @foreach ($recordOrganisation as $indRow)
                        @if($Session_Email_id != $indRow['email_id'])
                            <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                        src="ProfileImages\Images\{{$indRow['profile_picture']}}"
                                        style="width:50px;height:50px;border-radius:50%;"></div>
                                <div class="col-4">
                                    <p style="padding:0px;margin:0px;">
                                        {{$indRow['first_name'] . '  ' . $indRow['second_name']}}
                                    </p>
                                    <p style="padding:0px;margin:0px;font-size:12px;"> {{$indRow['email_id']}}</p>
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height">Org</div>
                                <div class="col-4 d-flex justify-content-center align-items-center custom-height"><button
                                        type="button" onclick="addParticipantForJobInterview('{{$indRow['email_id']}}')"
                                        class="btn " style="color:blue;border:1px solid #EEEAE9;">Add Participant</button></div>
                            </div>
                        @endif

                    @endforeach
                    @foreach ($recordIndividual as $indRow)
                        @if($Session_Email_id != $indRow['email_id'])
                            <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                        src="ProfileImages\Images\{{$indRow['profile_picture']}}"
                                        style="width:50px;height:50px;border-radius:50%;"></div>
                                <div class="col-4">
                                    <p style="padding:0px;margin:0px;">
                                        {{$indRow['first_name'] . '  ' . $indRow['second_name']}}
                                    </p>
                                    <p style="padding:0px;margin:0px;font-size:12px;"> {{$indRow['email_id']}}</p>
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height">Ind</div>
                                <div class="col-4 d-flex justify-content-center align-items-center custom-height"><button
                                        type="button"
                                        onclick="addParticipantForJobInterview('{{$indRow['email_id']}}','{{$indRow['first_name']}}','{{$indRow['second_name']}}','{{$indRow['profile_picture']}}')"
                                        class="btn " style="color:blue;border:1px solid #EEEAE9;">Add Participant</button></div>
                            </div>
                        @endif

                    @endforeach

                    @foreach ($recordEdu as $indRow)
                        @if($Session_Email_id != $indRow['email_id'])
                            <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                        src="ProfileImages\Images\{{$indRow['profile_picture']}}"
                                        style="width:50px;height:50px;border-radius:50%;"></div>
                                <div class="col-4">
                                    <p style="padding:0px;margin:0px;">
                                        {{$indRow['first_name'] . '  ' . $indRow['second_name']}}
                                    </p>
                                    <p style="padding:0px;margin:0px;font-size:12px;"> {{$indRow['email_id']}}</p>
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height">Edu</div>
                                <div class="col-4 d-flex justify-content-center align-items-center custom-height"><button
                                        type="button" onclick="addParticipantForJobInterview('{{$indRow['email_id']}}')"
                                        class="btn " style="color:blue;border:1px solid #EEEAE9;">Add Participant</button></div>
                            </div>
                        @endif

                    @endforeach

                </div>

            </div>
        </div>
    </div>



</body>
<script>
    function submitMeetingForm() {
        document.getElementById("name_of_the_meeting_submit").value = document.getElementById("name_of_the_meeting").value;
        var selectedOption = document.querySelector('input[name="withoutAnAccountJoin"]:checked');
        if (selectedOption) {
            document.getElementById("withoutAnAccountJoinForSubmit").value = "yes";
        } else {
            document.getElementById("withoutAnAccountJoinForSubmit").value = "no";
        }
        selectedOption = document.querySelector('input[name="directEntryToLobyVideo"]:checked');
        if (selectedOption) {
            document.getElementById("directEntryToLobyVideoForSubmit").value = "yes";
        } else {
            document.getElementById("directEntryToLobyVideoForSubmit").value = "no";
        }
        selectedOption = document.querySelector('input[name="doYouWantTickerText"]:checked');
        if (selectedOption) {
            document.getElementById("doYouWantTickerTextForSubmit").value = "yes";
        } else {
            document.getElementById("doYouWantTickerTextForSubmit").value = "no";
        }
        document.getElementById("Ticker_TextTextForSubmit").value = document.getElementById("Ticker_Text").value;

        selectedOption = document.querySelector('input[name="allowChatPanel"]:checked');
        if (selectedOption) {
            document.getElementById("allowChatPanelTextForSubmit").value = "yes";
        } else {
            document.getElementById("allowChatPanelTextForSubmit").value = "no";
        }
        selectedOption = document.querySelector('input[name="canPeopleSeeWaitingLobby"]:checked');
        if (selectedOption) {
            document.getElementById("canPeopleSeeWaitingLobbyForSubmit").value = "yes";
        } else {
            document.getElementById("canPeopleSeeWaitingLobbyForSubmit").value = "no";
        }
        selectedOption = document.querySelector('input[name="canUserJoinUsingCellPhone"]:checked');
        if (selectedOption) {
            document.getElementById("canUserJoinUsingCellPhoneForSubmit").value = "yes";
        } else {
            document.getElementById("canUserJoinUsingCellPhoneForSubmit").value = "no";
        }
        selectedOption = document.querySelector('input[name="doYouWantTickerTextForVideoPage"]:checked');
        if (selectedOption) {
            document.getElementById("doYouWantTickerTextVideoCallingForSubmit").value = "yes";
        } else {
            document.getElementById("doYouWantTickerTextVideoCallingForSubmit").value = "no";
        }
        document.getElementById("Ticker_TextTextVideoCallingForSubmit").value = document.getElementById(
            "Ticker_Text_video_page").value;
        document.getElementById("submitNormalMeetingForm").submit();

    }



    function searchResult(searchString) {
        //    let x = document.getElementById("searchUser");
        var formData = new FormData();
        // Add chatText and visitor_email to formData
        formData.append('searchCriteria', searchString);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: "{{route('searchUser.post')}}",
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false,
            success: function (data) {
                var obj = JSON.parse(data);
                var dataObj = obj.searchUserData;
                document.getElementById("UserAppendsList").innerHTML = '';

                dataObj.forEach(function (dataObj) {

                    var indRow = {
                        profile_picture: dataObj['ProfilePicture'],
                        first_name: dataObj['firstName'],
                        second_name: dataObj['lastName'],
                        email_id: dataObj['receiver_email_id']
                    };
                    var tempContainer = document.createElement('div');
                    tempContainer.innerHTML = generateRow(indRow);


                    document.getElementById("UserAppendsList").appendChild(tempContainer);

                });
            },
            error: function (xhr, status, error) {

            }
        });


    }

    function searchResultForCreatingClass(searchString) {

        //    let x = document.getElementById("searchUser");

        var formData = new FormData();
        // Add chatText and visitor_email to formData
        formData.append('searchCriteria', searchString);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: "{{route('searchUser.post')}}",
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false,
            success: function (data) {
                var obj = JSON.parse(data);
                var dataObj = obj.searchUserData;
                document.getElementById("UserAppendsListForClassroom").innerHTML = '';

                dataObj.forEach(function (dataObj) {

                    var indRow = {
                        profile_picture: dataObj['ProfilePicture'],
                        first_name: dataObj['firstName'],
                        second_name: dataObj['lastName'],
                        email_id: dataObj['receiver_email_id']
                    };
                    var tempContainer = document.createElement('div');
                    tempContainer.innerHTML = generateRow(indRow);


                    document.getElementById("UserAppendsListForClassroom").appendChild(tempContainer);

                });
            },
            error: function (xhr, status, error) {

            }
        });


    }
    var studentCount = 0;

    function addStudentToClass(userEmail) {

        var className = document.getElementById("setClassName").value;
        if (className.length == 0) {
            alert("Please Enter Class Name");
            return;
        }
        var formData = new FormData();
        // Add chatText and visitor_email to formData
        formData.append('studentEmail', userEmail);
        formData.append('classRoomName', className)
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: "{{route('addStudentToClassroom.post')}}",
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false,
            success: function (data) {
                var obj = JSON.parse(data);
                var dataObj = obj.message;

                if (dataObj == "AddSuccessfully") {
                    studentCount++;
                    document.getElementById("student_count").innerHTML = studentCount;
                }


            },
            error: function (xhr, status, error) {

            }
        });

    }


    function generateRow(indRow) {
        return `
                <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                    <div class="col-2 d-flex justify-content-center align-items-center custom-height">
                        <img src="ProfileImages/Images/${indRow.profile_picture}"
                            style="width:50px;height:50px;border-radius:50%;">
                    </div>
                    <div class="col-4">
                        <p style="padding:0px;margin:0px;">
                            ${indRow.first_name} ${indRow.second_name}
                        </p>
                        <p style="padding:0px;margin:0px;font-size:12px;"> ${indRow.email_id}</p>
                    </div>
                    <div class="col-2 d-flex justify-content-center align-items-center custom-height">Org</div>
                    <div class="col-4 d-flex justify-content-center align-items-center custom-height">
                        <button type="button" onclick="addToGroup('${indRow.email_id}')" class="btn"
                            style="color:blue;border:1px solid #EEEAE9;">Add To Group</button>
                    </div>
                </div>
    `;
    }

    function addParticipant(emailId, firstName, lastName, profilePic) {

        firstName = firstName.charAt(0).toUpperCase() + firstName.slice(1)
        $('#searchUserModal').modal('hide');
        $('#normalMeetingDialog').modal('show');
        document.getElementById("normalMeetingPersonProfileImage").style.display = "block";
        document.getElementById("normalMeetingPersonProfileImage").src = "ProfileImages/Images/" + profilePic;
        document.getElementById("normalMeetingPersonName").innerHTML = firstName + " " + lastName;

        document.getElementById("participentEmailNormalMeeting").value = emailId;
        document.getElementById("fullNameNormalMeeting").value = firstName + " " + lastName;
        document.getElementById("profilePicNormalMeeting").value = profilePic;


    }

    function addParticipantForJobInterview(emailId, firstName, lastName, profilePic) {
        firstName = firstName.charAt(0).toUpperCase() + firstName.slice(1)
        $('#searchUserModal2').modal('hide');
        $('#interivewMeetingDialog').modal('show');
        document.getElementById("jobMeetingPersonProfileImage").style.display = "block";
        document.getElementById("jobMeetingPersonProfileImage").src = "ProfileImages/Images/" + profilePic;
        document.getElementById("jobMeetingPersonName").innerHTML = firstName + " " + lastName;
        document.getElementById("participentEmail1").value = emailId;
        document.getElementById("fullName1").value = firstName + " " + lastName;
        document.getElementById("profilePic1").value = profilePic;
    }

    function copyVideoLink(videoCallLink) {
        navigator.clipboard.writeText(videoCallLink);
        alert("Linked Copied Successfully");
    }
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>
<script type="text/javascript" src="js//url.js"></script>
@include('messageAjaxHomePage')
@include('checkvideocallstatus')

</html>