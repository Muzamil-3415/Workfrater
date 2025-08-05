<?php
$Session_Email_id = Session::get('emailId');
$messageDateHistory = null;
$myProfilePic = '';
$receiver_email = '';
$chat_group_iD = null;
$startRouten = false;
if (isset($chat_group_id)) {
    $chat_group_iD = $chat_group_id;
    $retValue = ServiceData::checkIsUserIsActive($chat_group_iD);
    if ($retValue == 'Active') {
        $startRouten = true;
    } else {
        $startRouten = false;
    }
}
$isMobile = preg_match('/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i', $_SERVER['HTTP_USER_AGENT']);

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="stylesheet" href="css/videocall.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="js/countrypicker.js"></script>
    <script type="text/javascript" src="https://unpkg.com/@yaireo/tagify"></script>
    <script src="js//top_user_search.js" data-search-url="{{ route('searchResult.get') }}"></script>
    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>

    <style>
        .parent {
            position: relative;
            top: 0;
            left: 0;
        }

        .image1 {
            position: relative;
            top: 0;
            left: 0;
            border: 1px red solid;
        }

        .image2 {
            position: absolute;
            top: 5px;
            left: 5px;
            border: 1px green solid;
        }

        .image3 {
            position: absolute;
            top: 10px;
            left: 10px;
            border: 1px green solid;
        }

        .image4 {
            position: absolute;
            top: 15px;
            left: 15px;
            border: 1px green solid;
        }

        .image5 {
            position: absolute;
            top: 20px;
            left: 20px;
            border: 1px green solid;
        }

        .image6 {
            position: absolute;
            top: 25px;
            left: 25px;
            border: 1px green solid;
        }

        .image7 {
            position: absolute;
            top: 25px;
            left: 25px;
            border: 1px green solid;
        }

        .image8 {
            position: absolute;
            top: 25px;
            left: 25px;
            border: 1px green solid;
        }

        .image9 {
            position: absolute;
            top: 25px;
            left: 25px;
            border: 1px green solid;
        }

        .image10 {
            position: absolute;
            top: 25px;
            left: 25px;
            border: 1px green solid;
        }


        .banned-message {
            background-color: #f8d7da;
            /* Soft red background */
            color: rgb(3, 3, 3);
            /* Dark red text */
            border: 1px solid #f5c6cb;
            /* Lighter red border */
            margin-top: 10px;
            padding: 8px 10px;
            /* Spacing around the text */
            border-radius: 5px;
            /* Rounded corners */
            font-weight: bold;
            /* Make the text bold */
            font-size: 10px;
            /* Smaller, readable font size */
            display: inline-block;
            /* Keep it inline with other elements if necessary */
            text-transform: uppercase;
            /* Make the text uppercase */
            text-align: center;
            /* Center the text */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Subtle shadow */
            animation: fadeIn 1s ease-in-out;
            /* Fade-in animation */
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .group-user-row {
            margin-bottom: 0.25rem;
            border-radius: 0.5rem;
        }

        @media (max-width: 576px) {
            .modal .btn {

                margin-bottom: 0.5rem;
            }

            /* #selectedGroupUsers .mb-3 {
                margin-bottom: 1rem !important;
            } */

            .group-user-row button {
                font-size: 12px;
                padding: 6px 10px;
            }
        }

        .hidden-important {
    display: none !important;
}
    </style>


</head>

<body onkeypress="handle(event)">

    @include('homedesktopheader')
    <div class="container-fluid">
        <div class="chat-container mt-4">
            <div class="chat-row">

                <form method="POST" action="{{ route('ShowUserMessages') }}" id="submit_chat_group_id">
                    @csrf
                    <input type="hidden" name="chat_group_id" id="hidden_chat_group_id">
                     <input type="hidden" name="chat_type" id="hidden_chat_type">
                </form>
                <!-- Side chat box......................................................................................... -->
                <!-- Hinding for mobile......................................................-->


                <div class="chat-sidebar">
                    <div class="chat-sidebar-header">
                        <div class="user-avatar"
                            style="width: 50px;height: 50px;overflow: hidden;border-radius: 50%;display: inline-block;border: 2px solid #ccc;">
                            @if (isset($userProfileData))
                                <img src="{{ asset('ProfileImages/Images/' . $userProfileData['profile_picture']) }}"
                                    alt="avatar" style="width: 100%;height: 100%;object-fit: cover;">
                            @else
                                <img src="images/join-school-image4.png" alt="avatar">
                            @endif
                        </div>
                        <div class="d-flex gap-2">

                            <div class="box-rounded-30px overflow-visible cursor-pointer bg-lightgrey me-5 mb-1">
                                <a href="{{ route('ScheduleMeeting') }}"><button type="button"
                                        class="btn btn-primary">Meetings</button></a>
                            </div>
                            <div class="box-rounded-30px overflow-visible cursor-pointer bg-lightgrey mt-1">
                                <span><i class="fa fa-pencil-square-o" aria-hidden="true" data-bs-toggle="modal"
                                        data-bs-target="#startNewChatWithUser"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="px-3 py-2">
                        <input class="form-control" id="search" autocomplete="off" type="text"
                            placeholder="Search...">
                    </div>


                    <div class="chat-contacts">


                   


                        @foreach ($InboxUserArray as $InboxUserArrayData)
                            @if (isset($InboxUserArrayData['isLastMessageRead']))
                                @if ($InboxUserArrayData['isLastMessageRead'] == 'FALSE')
                                    <div class="single-contact active">
                                    @else
                                        <div class="single-contact">
                                @endif
                            @endif

                            @if ($InboxUserArrayData['ChatGroupType'] == 'Single')
                                <div class="all-avatars" onclick="viwerUserChatDetails('<?php echo $InboxUserArrayData['ChatGroupId']; ?>','single')">
                                    <div class="contact-avatar" style="cursor: pointer;">
                                        <img src="ProfileImages/Images/{{ $InboxUserArrayData['ProfilePicture'] }}"
                                            alt="avatar">

                                    </div>
                                    <div class="status-circle" id="islive:<?php echo $InboxUserArrayData['receiver_email_id']; ?>"
                                        style="position: absolute; top: 5px; right: 0px; width: 15px; height: 15px; border-radius: 50%; background-color:red;">
                                    </div>
                                </div>
                                <?php $full_Name = ucwords($InboxUserArrayData['fullName']); ?>
                            @else
                               <div class="all-avatars">
                            @php
                                $nameCounter = 0;
                            @endphp

                            @if($InboxUserArrayData['ChatGroupType'] === 'Group' && !empty($InboxUserArrayData['members']))
                                {{-- Group chat: show up to 3 member avatars --}}
                                @foreach ($InboxUserArrayData['members'] as $member)
                                    @if ($nameCounter < 3)
                                        <div class="contact-avatar" style="cursor: pointer; position: relative;">
                                            <img src="{{ asset('ProfileImages/Images/' . $member['ProfilePicture']) }}" alt="avatar">
                                            <div class="status-circle"
                                                style="position: absolute; top: 5px; right: 5px; width: 15px; height: 15px; border-radius: 50%; background-color:#0acd22;">
                                            </div>
                                        </div>
                                    @endif
                                    @php $nameCounter++; @endphp
                                @endforeach

                                {{-- +N if more than 3 members --}}
                                @if ($nameCounter > 3)
                                    <div class="contact-avatar">
                                        +{{ $nameCounter - 3 }}
                                    </div>
                                @endif

                                {{-- Group badge/icon --}}
                                <div class="contact-avatar" title="Group Chat">
                                    <img src="{{ asset('/images/group_icon.png') }}" alt="Group Icon" style="width: 26px; height: 26px;">
                                </div>

                         
                            @endif
                        </div>
                            @endif


                            <div class="contact-short-chat">

                                    @if ($InboxUserArrayData['ChatGroupType'] == 'Single')
                                        @if ($InboxUserArrayData['AccountStatus'] != 'Active')
                                            <div class="text-mini line-clamp1 banned-message">User is Banned</div>
                                        @endif
                                    <div class="inner1" onclick="viwerUserChatDetails('<?php echo $InboxUserArrayData['ChatGroupId']; ?>','single')">
                                    <div class="text-mini line-clamp1">{{ rtrim($full_Name, ',') }}</div>
                                    @else
                                    <div class="inner1" onclick="viwerUserChatDetails('<?php echo $InboxUserArrayData['ChatGroupId']; ?>','group')">
                                    <div class="text-mini line-clamp1">{{ rtrim($InboxUserArrayData['fullName'] ?? '', ',') }}</div>
                                    @endif
                                    @if($InboxUserArrayData['lastMessage']!="start_chat_mh")
                                    <div class="text-mini line-clamp1">{{ $InboxUserArrayData['lastMessage'] }}</div>
                                    @endif
                                </div>
                                <div class="inner2 text-mini">
                                    <span>{{ $InboxUserArrayData['messageDate'] }}</span>
                                    <div class="dropdown single-contact-options">
                                        <button class="more-icon dropdown-toggle" type="button"
                                            id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                        </button>
                                        <div aria-labelledby="dropdownMenuButton2"
                                            class="custom-dropdown-menu dropdown-menu dropdown-menu-end"
                                            aria-labelledby="dropdownMenuButton2">

                                            @if ($InboxUserArrayData['ChatGroupType'] == 'Single')
                                                @if ($InboxUserArrayData['AccountStatus'] == 'Active')
                                                    <a href="{{ route('UserProfile') }}?profileUserEmailID=<?php echo $InboxUserArrayData['receiver_email_id']; ?>"
                                                        target="_blank" class="single-item">
                                                        <div class="icon-box">
                                                            <i class="fa fa-user" aria-hidden="true"></i>
                                                        </div>
                                                        <div class="content-box">
                                                            <div>View Profile</div>
                                                        </div>
                                                    </a>
                                                @endif
                                            @else
                                                <a href="javascript:void(0);" class="single-item">
                                                    <div class="icon-box">
                                                        <i class="fa fa-user" aria-hidden="true"></i>
                                                    </div>
                                                    <div class="content-box">
                                                        <div onclick="openGroupMembersModal('{{ $InboxUserArrayData['ChatGroupId'] ?? '' }}')">View Profile</div>
                                                    </div>
                                                </a>
                                            @endif


                                            <div class="border-top"></div>
                                            <!-- <a href="javascript:void(0);" class="single-item">
                                                                                                                                                                                                                                                                                                                    <div class="icon-box">
                                                                                                                                                                                                                                                                                                                        <i class="fa fa-phone" aria-hidden="true"></i>
                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                    <div class="content-box">
                                                                                                                                                                                                                                                                                                                        <div>Audio Call</div>
                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                </a> -->

                                            @if ($InboxUserArrayData['ChatGroupType'] == 'Single')
                                                @if ($InboxUserArrayData['AccountStatus'] == 'Active')
                                                    <a href="javascript:void(0);" class="single-item"
                                                        onclick="OpenPeerToPeerVideoChatRoom('<?php echo $userProfileData['first_name'] . '  ' . $userProfileData['second_name']; ?>','<?php echo $userProfileData['profile_picture']; ?>','<?php echo $full_Name; ?>','<?php echo $InboxUserArrayData['ProfilePicture']; ?>','<?php echo $InboxUserArrayData['receiver_email_id']; ?>');">
                                                        <div class="icon-box">
                                                            <i class="fa fa-video-camera" aria-hidden="true"></i>
                                                        </div>
                                                        <div class="content-box">
                                                            <div>Video Call</div>
                                                        </div>
                                                    </a>
                                                @endif
                                            @else
                                                <a href="javascript:void(0);" class="single-item"
                                                    onclick="OpenGroupVideoCall('<?php echo $InboxUserArrayData['ChatGroupId']; ?>','<?php echo $userProfileData['first_name'] . '  ' . $userProfileData['second_name']; ?>','<?php echo $userProfileData['profile_picture']; ?>')">
                                                    <div class="icon-box">
                                                        <i class="fa fa-video-camera" aria-hidden="true"></i>
                                                    </div>
                                                    <div class="content-box">
                                                        <div>Group Video Call</div>
                                                    </div>
                                                </a>
                                            @endif
                                            <?php $isOwnerOfGroup = ServiceData::isUserIsOwnerOfChatGroup($InboxUserArrayData['ChatGroupId']); ?>

                                            @if ($InboxUserArrayData['ChatGroupType'] != 'Single')
                                                @if ($isOwnerOfGroup == 'Yes')
                                                    <a href="javascript:void(0);" class="single-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#ChatGroupBlockUserFromGroup{{ $InboxUserArrayData['ChatGroupId'] }}">
                                                        <div class="icon-box">
                                                            <i class="fa fa-ban" aria-hidden="true"></i>
                                                        </div>
                                                        <div class="content-box">
                                                            <div>Block User</div>

                                                        </div>
                                                    </a>
                                                @else
                                                    <a href="{{ route('ChatGroupLeft') }}?GroupId=<?php echo $InboxUserArrayData['ChatGroupId']; ?>"
                                                        class="single-item">
                                                        <div class="icon-box">
                                                            <i class="fa fa-ban" aria-hidden="true"></i>
                                                        </div>
                                                        <div class="content-box">
                                                            <div>Left the Group</div>

                                                        </div>
                                                    </a>
                                                @endif
                                            @endif
                                            {{-- @if ($InboxUserArrayData['ChatGroupType'] == 'Single')
                                                                        @if ($InboxUserArrayData['AccountStatus'] == 'Active')
                                                                            <a href="javascript:void(0);"
                                                                                onclick="setGroupId({{$InboxUserArrayData['ChatGroupId']}});"
                                                                                class="single-item" data-bs-toggle="modal"
                                                                                data-bs-target="#searchUserModal">
                                                                                <div class="icon-box">
                                                                                    <i class="fa fa-window-close-o" aria-hidden="true"></i>
                                                                                </div>
                                                                                <div class="content-box">
                                                                                    <div>Add Person To Group</div>
                                                                                </div>
                                                                            </a>
                                                                        @endif
                                                                    @else
                                                                        <a href="javascript:void(0);"
                                                                            onclick="setGroupId({{$InboxUserArrayData['ChatGroupId']}});"
                                                                            class="single-item" data-bs-toggle="modal"
                                                                            data-bs-target="#searchUserModal">
                                                                            <div class="icon-box">
                                                                                <i class="fa fa-window-close-o" aria-hidden="true"></i>
                                                                            </div>
                                                                            <div class="content-box">
                                                                                <div>Add Person To Group</div>
                                                                            </div>
                                                                        </a>
                                                                    @endif --}}




                                            @if ($InboxUserArrayData['ChatGroupType'] == 'Single')
                                                {{-- <a href="javascript:void(0);" class="single-item"
                                                                            onclick="setGroupId('<?php echo $InboxUserArrayData['ChatGroupId']; ?>');"
                                                                            data-bs-toggle="modal" data-bs-target="#deleteConversationModal">

                                                                            <div class="icon-box">
                                                                                <i class="fa fa-window-close-o" aria-hidden="true"></i>
                                                                            </div>
                                                                            <div class="content-box">
                                                                                <div>Delete User</div>
                                                                            </div>
                                                                        </a> --}}
                                            @else
                                                @if ($isOwnerOfGroup == 'Yes')
                                                    {{-- <a href="javascript:void(0);" class="single-item" data-bs-toggle="modal"
                                                                                data-bs-target="#ChatGroupDeleteUserFromGroup{{$InboxUserArrayData['ChatGroupId']}}">

                                                                                <div class="icon-box">
                                                                                    <i class="fa fa-window-close-o" aria-hidden="true"></i>
                                                                                </div>
                                                                                <div class="content-box">
                                                                                    <div>Delete User</div>
                                                                                </div>
                                                                            </a> --}}

                                                    <a href="javascript:void(0);" class="single-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#ConfirmDeleteChatGroup{{ $InboxUserArrayData['ChatGroupId'] }}">

                                                        <div class="icon-box">
                                                            <i class="fa fa-window-close-o" aria-hidden="true"></i>
                                                        </div>
                                                        <div class="content-box">
                                                            <div>Delete Group</div>
                                                        </div>
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    @include('popupdialogs//groupDeletedConfirmation')
                    @include('popupdialogs//groupChatUserProfilesDialog')
                    @include('popupdialogs//groupChatUserDeleteDialog')
                    @if ($InboxUserArrayData['ChatGroupType'] != 'Single')
                        @include('popupdialogs//groupChatUserBlockDialog')
                    @endif
                    @endforeach
                </div>
            </div>

            <!-- Hinding Mobile End .................................-->
            <!-- End ................................................................................................................................... -->

            <div class="main-chat-box">
                  <div class="main-chat-box-header">
                <div class="inner1" style="cursor:pointer;"
                    onclick="openGroupMembersModal('{{ $chat_group_id ?? '' }}')">
                    <!-- ......................................................... -->

                    <div class="all-avatars">
                        @if (isset($participantPersonalInfomation))

                            <?php
                            $full_Namee = '';
                            $nameCounter = 0;
                            ?>
                            @foreach ($participantPersonalInfomation as $participantRow)
                                <div class="contact-avatar">
                                    <img src="ProfileImages/Images/{{ $participantRow['ProfilePicture'] }}"
                                        alt="avatar">
                                </div>
                                <?php
                                $recProfilePic = $participantRow['ProfilePicture'];
                                $rec_email_id = $participantRow['rec_email_id'];
                                $nameCounter = $nameCounter + 1;
                                if ($nameCounter < 4) {
                                    $full_Namee = $full_Namee . ucwords($participantRow['fullName']) . ',';
                                } elseif ($nameCounter == 4) {
                                    $full_Namee = $full_Namee . '...';
                                }
                                ?>
                                @if ($nameCounter > 3)
                                    <div class="contact-avatar">
                                        +{{ $nameCounter - 3 }}
                                    </div>
                                @endif
                            @endforeach
                            <div class="text-mini line-clamp1"
                                style="margin-left:3px;display:flex;display: flex;justify-content: center;align-items: center;">
                                @if (isset($chat_type) && $chat_type == 'group')
                                    {{ $chat->name }}
                                @else
                                    {{ rtrim($full_Namee, ',') }}
                                @endif
                            </div>

                        @endif
                    </div>


                    <!-- ................................................................... -->

                </div>
                {{-- {{dd(($chat_group_id))}} --}}
                <div class="inner2">
                    <div class="d-flex gap-2">
                        <!-- <div class="box-rounded-30px overflow-visible cursor-pointer bg-lightgrey">
                                        <i class="fa fa-phone" aria-hidden="true"></i>
                                    </div> -->
                        @if ($isMobile == false)
                            <div class="box-rounded-30px overflow-visible cursor-pointer bg-lightgrey">
                                @if (isset($rec_email_id))

                                @if ($chat_type == 'single')
                                    <a href="javascript:void(0);" class="single-item"
                                        onclick="OpenPeerToPeerVideoChatRoom(
                                            '{{ $userProfileData['first_name'] . ' ' . $userProfileData['second_name'] }}',
                                            '{{ $userProfileData['profile_picture'] }}',
                                            '{{ $full_Namee }}',
                                            '{{ $recProfilePic }}',
                                            '{{ $rec_email_id }}',
                                            null
                                        )">
                                        <i class="fa fa-video-camera" aria-hidden="true"></i>
                                    </a>
                                @else
                                    <a href="javascript:void(0);" class="single-item"
                                        onclick="OpenPeerToPeerVideoChatRoom(
                                            '{{ $userProfileData['first_name'] . ' ' . $userProfileData['second_name'] }}',
                                            '{{ $userProfileData['profile_picture'] }}',
                                            'Group Call',
                                            'group_default.png',
                                            null,
                                            '{{ $chat_group_id }}'
                                        )">
                                        <i class="fa fa-video-camera" aria-hidden="true"></i>
                                    </a>
                                @endif

                                @else
                                    <a href="javascript:void(0);" class="single-item">
                                        <i class="fa fa-video-camera" aria-hidden="true"></i>
                                    </a>

                                @endif
                            </div>
                        @endif
                        <div class="dropdown">
                            <button class="box-rounded-30px border-0 bg-lightgrey dropdown-toggle" type="button"
                                id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                <span><i class="fa fa-ellipsis-h" aria-hidden="true"></i></span>
                            </button>

                            <div aria-labelledby="dropdownMenuButton1"
                                class="custom-dropdown-menu dropdown-menu dropdown-menu-end"
                                aria-labelledby="dropdownMenuButton2">
                                @if (isset($chat_group_id))
                                    @foreach ($InboxUserArray as $InboxUserArrayData)
                                        @if ($chat_group_id == $InboxUserArrayData['ChatGroupId'])
                                            @if ($InboxUserArrayData['ChatGroupType'] == 'Single')
                                                <a href="{{ route('UserProfile') }}?profileUserEmailID=<?php echo $InboxUserArrayData['receiver_email_id']; ?>"
                                                    target="_blank" class="single-item">
                                                    <div class="icon-box">
                                                        <i class="fa fa-user" aria-hidden="true"></i>
                                                    </div>
                                                    <div class="content-box">
                                                        <div >View Profile</div>
                                                    </div>
                                                </a>
                                            @else
                                                <a href="javascript:void(0);" class="single-item">
                                                    <div class="icon-box">
                                                        <i class="fa fa-user" aria-hidden="true"></i>
                                                    </div>
                                                    <div class="content-box">
                                                        <div onclick="openGroupMembersModal('{{ $chat_group_id ?? '' }}')">Add New Member</div>
                                                    </div>
                                                </a>
                                            @endif
                                            @if ($InboxUserArrayData['ChatGroupType'] == 'Single')
                                                <a href="javascript:void(0);" class="single-item"
                                                    onclick="OpenPeerToPeerVideoChatRoom('<?php echo $userProfileData['first_name'] . '  ' . $userProfileData['second_name']; ?>','<?php echo $userProfileData['profile_picture']; ?>','<?php echo $recProfilePic; ?>','<?php echo $full_Namee; ?>','<?php echo $rec_email_id; ?>');">
                                                    <i class="fa fa-video-camera" aria-hidden="true"> </i>
                                                    <div class="content-box">
                                                        <div>Video Call</div>
                                                    </div>
                                                </a>
                                            @else
                                                {{-- <a href="javascript:void(0);" class="single-item"
                                                    onclick="OpenGroupVideoCall('<?php echo $InboxUserArrayData['ChatGroupId']; ?>','<?php echo $userProfileData['first_name'] . '  ' . $userProfileData['second_name']; ?>','<?php echo $userProfileData['profile_picture']; ?>')">
                                                    <i class="fa fa-video-camera" aria-hidden="true"></i>
                                                    <div class="content-box">
                                                        <div>Group Video Call</div>
                                                    </div>
                                                </a> --}}
                                            @endif

                                            <div class="border-top"></div>


                                            <?php $isOwnerOfGroup = ServiceData::isUserIsOwnerOfChatGroup($InboxUserArrayData['ChatGroupId']); ?>
                                            @if ($isOwnerOfGroup == 'Yes')
                                                @if ($InboxUserArrayData['ChatGroupType'] != 'Single')
                                                    @if ($isOwnerOfGroup == 'Yes')
                                                        <a href="javascript:void(0);" class="single-item"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#ChatGroupBlockUserFromGroup{{ $InboxUserArrayData['ChatGroupId'] }}">
                                                            <div class="icon-box">
                                                                <i class="fa fa-ban" aria-hidden="true"></i>
                                                            </div>
                                                            <div class="content-box">
                                                                <div>Block User</div>

                                                            </div>
                                                        </a>
                                                    @endif
                                                @endif
                                            @endif

                                            {{-- <a href="javascript:void(0);"
                                                            onclick="setGroupId({{$InboxUserArrayData['ChatGroupId']}});"
                                                            class="single-item" data-bs-toggle="modal"
                                                            data-bs-target="#searchUserModal">
                                                            <div class="icon-box">
                                                                <i class="fa fa-window-close-o" aria-hidden="true"></i>
                                                            </div>
                                                            <div class="content-box">
                                                                <div>Add Person To Group</div>
                                                            </div>
                                                        </a> --}}

                                            @if ($InboxUserArrayData['ChatGroupType'] == 'Single')
                                                {{-- <a href="javascript:void(0);" class="single-item"
                                                                onclick="setGroupId('<?php echo $InboxUserArrayData['ChatGroupId']; ?>');"
                                                                data-bs-toggle="modal" data-bs-target="#deleteConversationModal">
                                                                <div class="icon-box">
                                                                    <i class="fa fa-window-close-o" aria-hidden="true"></i>
                                                                </div>
                                                                <div class="content-box">
                                                                    <div>Delete User</div>
                                                                </div>
                                                            </a> --}}
                                            @else
                                                @if ($isOwnerOfGroup == 'Yes')
                                                    {{-- <a href="javascript:void(0);" class="single-item" data-bs-toggle="modal"
                                                                    data-bs-target="#ChatGroupDeleteUserFromGroup{{$InboxUserArrayData['ChatGroupId']}}">
                                                                    <div class="icon-box">
                                                                        <i class="fa fa-window-close-o" aria-hidden="true"></i>
                                                                    </div>
                                                                    <div class="content-box">
                                                                        <div>Delete User</div>
                                                                    </div>
                                                                </a> --}}
                                                    <a href="javascript:void(0);" class="single-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#ConfirmDeleteChatGroup{{ $InboxUserArrayData['ChatGroupId'] }}">
                                                        <div class="icon-box">
                                                            <i class="fa fa-window-close-o" aria-hidden="true"></i>
                                                        </div>
                                                        <div class="content-box">
                                                            <div>Delete Group</div>
                                                        </div>
                                                    </a>
                                                @else
                                                    <a href="{{ route('ChatGroupLeft') }}?GroupId=<?php echo $InboxUserArrayData['ChatGroupId']; ?>"
                                                        class="single-item">
                                                        <div class="icon-box">
                                                            <i class="fa fa-ban" aria-hidden="true"></i>
                                                        </div>
                                                        <div class="content-box">
                                                            <div onclick="leaveGroup({{ $chat_group_id }}, {{ Auth::user()->id }} , this)">Left the Group</div>

                                                        </div>
                                                    </a>
                                                @endif
                                            @endif
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>


                <div class="main-chat-box-body">
                    <div class="users-conversation" id="UserChatConversationArea">
                            
                      
                       
                        @if (isset($messageHistory))
                            @foreach ($messageHistory as $recRow)
                                <?php
                                $messageDate = $recRow['created_at'];
                                $date = new DateTime($messageDate);
                                $formattedDate = $date->format('d-M');
                                $myProfilePic = $recRow['profile_img'];
                                $uplaodedImagePath = $recRow['images_path'];
                                $messageSide = 'right';
                                ?>

                                @if ($messageDateHistory != $formattedDate && $recRow['sended_text'] != 'start_chat_mh')
                                    <div class="chat-separator">
                                        <span>{{ $formattedDate }}</span>
                                    </div>
                                    <?php $messageDateHistory = $formattedDate; ?>
                                @endif

                                @if ($Session_Email_id == $recRow['sender_email'])
                                    <?php $messageSide = 'left'; ?>

                                    <!-- <img src="images/no-messages.svg" class="no-message" alt="no messages" /> -->
                                    @if ($recRow['sended_text'] != 'start_chat_mh')
                                        <div class="single-message-box">
                                            <div class="single-message-box-inner left">
                                                <div class="avatar"
                                                style="width: 50px;height: 50px;overflow: hidden;border-radius: 50%;display: inline-block;border: 2px solid #ccc;">
                                                <img src="ProfileImages/Images/{{ $recRow['profile_img'] }}"
                                                    alt="avatar"
                                                    style="width: 100%;height: 100%;object-fit: cover;">
                                            </div>
                                                <div class="single-message">{{ $recRow['sended_text'] }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    @include('popupdialogs//showingSinglPicDialog')
                                    @include('popupdialogs//showingTowPicDialog')
                                    @include('popupdialogs//showingThreePicDialog')
                                    @include('popupdialogs//showingFourPicDialog')
                                    @include('popupdialogs//showingMoreThenFourPic')
                                @else
                                @if ($recRow['sended_text'] !== 'start_chat_mh')
                                    <div class="single-message-box">
                                        <div class="single-message-box-inner right">
                                            <div class="avatar"
                                                style="width: 50px;height: 50px;overflow: hidden;border-radius: 50%;display: inline-block;border: 2px solid #ccc;">
                                                <img src="ProfileImages/Images/{{ $recRow['profile_img'] }}"
                                                    alt="avatar"
                                                    style="width: 100%;height: 100%;object-fit: cover;">
                                            </div>
                                            <div class="single-message">{{ $recRow['sended_text'] }}</div>
                                        </div>
                                    </div>
                                @endif
                                    @include('popupdialogs//showingSinglPicDialog')
                                    @include('popupdialogs//showingTowPicDialog')
                                    @include('popupdialogs//showingThreePicDialog')
                                    @include('popupdialogs//showingFourPicDialog')
                                    @include('popupdialogs//showingMoreThenFourPic')
                                @endif
                            @endforeach
                        @endif

                       









                    </div>

                    <div class="message-box py-sm-4 px-3 p-md-4 mb-3 chat-box-adjust">

                        <div class="row">
                            <div class="col-7 col-md-10">
                                @if ($startRouten == true)
                                    <input type="text" autocomplete="off" style="width:100%;"
                                        class="form-control bg-gray border-0" id="write-msg"
                                        placeholder="Type your message ..." autocomplete="off">
                                @else
                                    <input type="text" autocomplete="off" disabled style="width:100%;"
                                        class="form-control bg-gray border-0" id="write-msg"
                                        placeholder="Type your message ..." autocomplete="off">
                                @endif
                            </div>
                            <div class="col-5 col-md-2">
                                <div class="parent" style="margin-right:10px;" id="imageAppendId">
                                </div>
                                <a href="javascript:void(0);" class="emojies-btn" onclick="openFileDialogPopup();">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="23.014" height="26.301"
                                        viewBox="0 0 23.014 26.301">
                                        <path id="Icon_metro-attachment" data-name="Icon metro-attachment"
                                            d="M19.815,10.328,18.146,8.661,9.8,17a3.539,3.539,0,0,0,5.005,5L24.82,12a5.9,5.9,0,1,0-8.342-8.341L5.967,14.166l-.023.022A8.226,8.226,0,0,0,17.58,25.82L17.6,25.8h0l7.175-7.174-1.669-1.667-7.175,7.173-.022.022a5.867,5.867,0,0,1-8.3-8.3l.023-.022v0L18.147,5.324a3.539,3.539,0,1,1,5.006,5L13.141,20.338a1.18,1.18,0,0,1-1.669-1.667l8.343-8.342Z"
                                            transform="translate(-3.535 -1.928)" fill="#363636" opacity="0.5" />
                                    </svg>
                                </a>
                                <a href="javascript:void(0);" class="attatchments-btn" id="emojiButton">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24.751" height="24.751"
                                        viewBox="0 0 24.751 24.751">
                                        <g id="Icon_feather-smile" data-name="Icon feather-smile"
                                            transform="translate(1.225 1.225)" opacity="0.5">
                                            <path id="Path_480" data-name="Path 480"
                                                d="M25.3,14.151A11.151,11.151,0,1,1,14.151,3,11.151,11.151,0,0,1,25.3,14.151Z"
                                                transform="translate(-3 -3)" fill="none" stroke="#000"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                                            <path id="Path_481" data-name="Path 481"
                                                d="M12,21a6.021,6.021,0,0,0,4.46,2.23A6.021,6.021,0,0,0,20.921,21"
                                                transform="translate(-5.31 -7.619)" fill="none" stroke="#000"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                                            <path id="Path_482" data-name="Path 482" d="M13.5,13.5h.011"
                                                transform="translate(-5.694 -5.694)" fill="none" stroke="#000"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                                            <path id="Path_483" data-name="Path 483" d="M22.5,13.5h.011"
                                                transform="translate(-8.004 -5.694)" fill="none" stroke="#000"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2.45" />
                                        </g>
                                    </svg>
                                </a>
                                <div class="emoji-picker" id="emojiPicker"
                                    style="width:190px;height:90px;overflow-y: scroll;display:none;">
                                    <span style="cursor:pointer;">😀</span>
                                    <span style="cursor:pointer;">😂</span>
                                    <span style="cursor:pointer;">😍</span>
                                    <span style="cursor:pointer;">😎</span>
                                    <span style="cursor:pointer;">😢</span>
                                    <span style="cursor:pointer;">👍</span>
                                    <span style="cursor:pointer;">🎉</span>
                                    <span style="cursor:pointer;">👋</span>
                                    <span style="cursor:pointer;">👌</span>
                                    <span style="cursor:pointer;">️🥰</span>
                                    <span style="cursor:pointer;">🧑‍</span>

                                    <!-- Add more emojis as needed -->
                                </div>
                                @if ($startRouten == true)
                                    <a href="javascript:void(0);" class="send-msg-btn" onclick="sendMessage();">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"
                                            viewBox="0 0 40 40">
                                            <g id="Group_6777" data-name="Group 6777"
                                                transform="translate(-1681.999 -1108)">
                                                <path id="Path_479" data-name="Path 479"
                                                    d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z"
                                                    transform="translate(1681.999 1108)" fill="#010930" />
                                                <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send"
                                                    d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z"
                                                    transform="translate(1685.495 1114.497)" fill="#fff" />
                                            </g>
                                        </svg>
                                    </a>
                                @else
                                    <a href="javascript:void(0);" style="pointer-events: none;" class="send-msg-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"
                                            viewBox="0 0 40 40">
                                            <g id="Group_6777" data-name="Group 6777"
                                                transform="translate(-1681.999 -1108)">
                                                <path id="Path_479" data-name="Path 479"
                                                    d="M20,0A20,20,0,1,1,0,20,20,20,0,0,1,20,0Z"
                                                    transform="translate(1681.999 1108)" fill="#010930" />
                                                <path id="Icon_ionic-ios-send" data-name="Icon ionic-ios-send"
                                                    d="M24.932,4.55,4.764,13.34a.462.462,0,0,0,.016.841l5.455,3.082a.88.88,0,0,0,1.005-.1L22,7.89c.071-.06.242-.176.308-.11s-.038.236-.1.308L12.9,18.57a.877.877,0,0,0-.088,1.049l3.565,5.719a.464.464,0,0,0,.835-.011L25.553,5.16A.462.462,0,0,0,24.932,4.55Z"
                                                    transform="translate(1685.495 1114.497)" fill="#fff" />
                                            </g>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <div class="modal fade" id="groupMembersModal" tabindex="-1" aria-labelledby="groupMembersModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Group Members</h5>
                    <div class="d-flex align-items-center gap-2">
        <input type="text" class="form-control form-control-sm" id="searchGroupModalUsers"
               placeholder="Search user..."   style="max-width: 200px;">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
                </div>
                <div id="groupMembersMessage" class="mb-2"></div>
                <div class="modal-body" >
                    <div id="groupMembersList"></div>
                    <!-- Members will be loaded here by JS -->
                    @if(isset($chat_type) & $chat_type=="group" && Auth::user()->id == $chat->created_by)
                <div id="newlyAddedUsers" class="mt-3 mb-3">
                    <h6 class="text-muted">New Members to Add:</h6>
                    <!-- Dynamically populated by JS -->
                </div>
                    <!-- Non-group user list -->
                    <div id="nonGroupUserList">
                        @foreach($nonGroupUsers ?? [] as $user)
                            <div class="d-flex align-items-center justify-content-between mb-2 non-group-user user-entry">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <img src="/ProfileImages/Images/{{ $user['profile_picture'] }}" class="rounded-circle me-2" width="40" height="40">
                                    <span class="user-name">{{ $user['first_name'] }} {{ $user['second_name'] }}</span>
                                </div>
                                <button class="btn btn-sm btn-primary ms-2"  onclick="addUserToGroup('{{ $user['id'] }}', '{{ $chat_group_id }}', this)" style="width:15%;">Add</button>
                            </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                
            </div>
        </div>
    </div>
<script>
        function showGroupMembersMessage(msg, type = 'success') {
            $('#groupMembersMessage')
                .html(`<div class="alert alert-${type} py-2 px-3 mb-2">${msg}</div>`)
                .show();
            setTimeout(() => {
                $('#groupMembersMessage').fadeOut();
            }, 2500);
        }

        function openGroupMembersModal(groupId) {
            if (!groupId) {
                showGroupMembersMessage('No group selected!', 'danger');
                return;
            }
            $.ajax({
                url: '/group/members/' + groupId,
                method: 'GET',
                success: function(response) {
                    let html = '';
                    if (response.admin_id && response.admin_name) {
                        html +=
                            `<div class="mb-2 fw-bold text-primary">Group Created by: ${response.admin_name}</div>`;
                    }
                    response.members.forEach(function(member) {
                        html += `
<div class="d-flex align-items-center justify-content-between border-bottom py-2 user-entry">
    <div class="d-flex align-items-center">
        <img src="ProfileImages/Images/${member.profile_picture}" class="rounded-circle me-2" style="width:40px;height:40px;object-fit:cover;">
        <span class="user-name">${member.first_name} ${member.second_name}</span>
    </div>
    <div>
        ${
            // Admin sees Remove for others (not self)
            (response.current_user_id == response.admin_id && member.id != response.admin_id)
                ? `<button class="btn btn-danger btn-sm ms-2" onclick="removeGroupMember('${groupId}', '${member.id}', this)">Remove</button>`
            // Anyone (admin or member) can leave group for themselves
            : (response.current_user_id == member.id)
                ? `<button class="btn btn-warning btn-sm ms-2" onclick="leaveGroup('${groupId}', '${member.id}', this)">Leave Group</button>`
            : ''
        }
    </div>
</div>
    `;
                    });
                    $('#groupMembersList').html(html);
                    $('#groupMembersModal').modal('show');
                    $('#groupMembersMessage').hide();
                }
            });
        }

        function removeGroupMember(groupId, userId, btn) {
            $.ajax({
                url: '/group/remove-member',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    group_id: groupId,
                    user_id: userId
                },
                success: function(response) {
                    if (response.success) {
                        $(btn).closest('.d-flex').remove();
                        showGroupMembersMessage('Member removed successfully.');
                    } else {
                        showGroupMembersMessage(response.message || 'Could not remove member.', 'danger');
                    }
                }
            });
        }

        function leaveGroup(groupId, userId, btn) {
    $.ajax({
        url: '/group/remove-member',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            group_id: groupId,
            user_id: userId
        },
        success: function(response) {
            if (response.success) {
                // Remove all sidebar items with this groupId
                document.querySelectorAll(`[data-group-id="${groupId}"]`).forEach(el => el.remove());
                showGroupMembersMessage('You have left the group.');
                setTimeout(() => {
                    location.href = "/inboxmessages";
                }, 1000);
            } else {
                showGroupMembersMessage(response.message || 'Could not leave group.', 'danger');
            }
        }
    });
}
    </script>
<script>
function addUserToGroup(userId, groupId, buttonElement) {
    if (!userId || !groupId) return;

    // Disable button while processing
    buttonElement.disabled = true;
    buttonElement.innerText = 'Adding...';

    fetch("{{ route('group.addUser') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            user_id: userId,
            group_id: groupId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
    const userBlock = buttonElement.closest('.non-group-user');
    if (userBlock) {
        const userName = userBlock.querySelector('span').textContent;
        const userImg = userBlock.querySelector('img').getAttribute('src');

        // Create new block for group members
        const groupMemberBlock = document.createElement('div');
        groupMemberBlock.className = 'd-flex align-items-center justify-content-between mb-2 user-entry';

        groupMemberBlock.innerHTML = `
            <div class="d-flex align-items-center">
                <img src="${userImg}" class="rounded-circle me-2" width="40" height="40">
                <span class="user-name">${userName}</span>
            </div>
            <button class="btn btn-sm btn-danger" onclick="removeUserFromGroup('${userId}', '${groupId}', this)">Remove</button>
        `;

        // Add to top of group members list
        const groupList = document.querySelector('#groupMembersList');
        groupList.appendChild(groupMemberBlock, groupList.firstChild);
            const messageDiv = document.getElementById('groupMembersMessage');
            showGroupMembersMessage('User added to the group successfully.');
        // Remove from non-group user list
        userBlock.remove();
    }
}else {
            alert(data.message || 'Failed to add user.');
        }
    })
    .catch(err => {
        console.error(err);
        alert("Something went wrong.");
    })
    .finally(() => {
        buttonElement.disabled = false;
        buttonElement.innerText = 'Add';
    });
}
</script>



    <!-- All Participants modal -->
    <div class="modal fade" id="allParticipantsModal" tabindex="-1" aria-labelledby="allParticipantsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="allParticipantsModalLabel">Participants</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row gy-3">
                        <div class="col-12">
                            <div class="profile-avatar-box align-items-start mb-0">
                                <div class="img-box">
                                    <img class="user-img" src="" alt="" name="profile_img"
                                        id="profile_img" style="border-radius: 50%;">
                                </div>
                                <div class="user-info-box">
                                    <h6 class="fw-bold mb-0 text-capitalize">
                                        <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir
                                            Khan</a>
                                        <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8
                                            </span>Followers)</div>
                                    </h6>
                                    <p class="mb-0 text-mini">kolkota,USA</p>
                                    <p class="mb-0 text-mini text-start">
                                        <a class="text-success no-decoration fw-bold" href="javascript:void(0);"
                                            style="color:blue">Start Chat</a>
                                    </p>
                                    <p class="mb-0 text-mini text-end">
                                        <a class="text-secondary no-decoration fw-bold"
                                            href="javascript:void(0);">Follow</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="profile-avatar-box align-items-start mb-0">
                                <div class="img-box">
                                    <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt=""
                                        name="profile_img" id="profile_img" style="border-radius: 50%;">
                                </div>
                                <div class="user-info-box">
                                    <h6 class="fw-bold mb-0 text-capitalize">
                                        <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir
                                            Khan</a>
                                        <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8
                                            </span>Followers)</div>
                                    </h6>
                                    <p class="mb-0 text-mini">kolkota,USA</p>
                                    <p class="mb-0 text-mini text-start">
                                        <a class="text-success no-decoration fw-bold" href="javascript:void(0);"
                                            style="color:blue">Start Chat</a>
                                    </p>
                                    <p class="mb-0 text-mini text-end">
                                        <a class="text-secondary no-decoration fw-bold"
                                            href="javascript:void(0);">Follow</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="profile-avatar-box align-items-start mb-0">
                                <div class="img-box">
                                    <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt=""
                                        name="profile_img" id="profile_img" style="border-radius: 50%;">
                                </div>
                                <div class="user-info-box">
                                    <h6 class="fw-bold mb-0 text-capitalize">
                                        <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir
                                            Khan</a>
                                        <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8
                                            </span>Followers)</div>
                                    </h6>
                                    <p class="mb-0 text-mini">kolkota,USA</p>
                                    <p class="mb-0 text-mini text-start">
                                        <a class="text-success no-decoration fw-bold" href="javascript:void(0);"
                                            style="color:blue">Start Chat</a>
                                    </p>
                                    <p class="mb-0 text-mini text-end">
                                        <a class="text-secondary no-decoration fw-bold"
                                            href="javascript:void(0);">Follow</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="wf-btn wf-btn-primary text-mini"
                        data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Block User modal -->
    <div class="modal fade" id="blockUserModal" tabindex="-1" aria-labelledby="blockUserModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="blockUserModalLabel">Block User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <p>Are your sure you want to block this user?</p>
                        <div class="d-flex gap-1 justify-content-center">
                            <button type="button" class="wf-btn wf-btn-primary text-mini"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="wf-btn wf-btn-danger text-mini">Yes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Conversation modal -->
    <div class="modal fade" id="deleteConversationModal" tabindex="-1"
        aria-labelledby="deleteConversationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConversationModalLabel">Delete User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <p>Are your sure you want to delete this conversation?</p>
                        <div class="d-flex gap-1 justify-content-center">
                            <button type="button" class="wf-btn wf-btn-primary text-mini"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="wf-btn wf-btn-danger text-mini"
                                onclick="DeleteUser();">Yes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="modal fade" id="chatGalleryOneItemModal" tabindex="-1"
        aria-labelledby="chatGalleryOneItemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-center">
            <div class="modal-content">
                <div class="modal-body">
                    <div id="chatMediaGalleryCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner" data-interval="false" class="carousel slide pointer-event"
                            data-bs-ride="carousel">
                            <div class="carousel-item active">
                                <img src="images/join-school-image4.png" class="d-block w-100" alt="img" />
                            </div>
                            <div class="carousel-item">
                                <img src="images/join-school-image4.png" class="d-block w-100" alt="img" />
                            </div>
                            <div class="carousel-item">
                                <img src="images/join-school-image4.png" class="d-block w-100" alt="img" />
                            </div>
                            <div class="carousel-item">
                                <img src="images/join-school-image4.png" class="d-block w-100" alt="img" />
                            </div>
                            <div class="carousel-item">
                                <img src="images/join-school-image4.png" class="d-block w-100" alt="img" />
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button"
                            data-bs-target="#chatMediaGalleryCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"
                                style="background-color: black;"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" style="color:black;" type="button"
                            data-bs-target="#chatMediaGalleryCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"
                                style="background-color: black;"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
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
                        @if ($Session_Email_id != $indRow['email_id'])
                            <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                        src="ProfileImages\Images\{{ $indRow['profile_picture'] }}"
                                        style="width:50px;height:50px;border-radius:50%;"></div>
                                <div class="col-4">
                                    <p style="padding:0px;margin:0px;">
                                        {{ $indRow['first_name'] . '  ' . $indRow['second_name'] }}
                                    </p>
                                    <p style="padding:0px;margin:0px;font-size:12px;"> {{ $indRow['email_id'] }}</p>
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height">Org
                                </div>
                                <div class="col-4 d-flex justify-content-center align-items-center custom-height">
                                    <button type="button" onclick="addToGroup('{{ $indRow['email_id'] }}')"
                                        class="btn " style="color:blue;border:1px solid #EEEAE9;">Add To
                                        Group</button>
                                </div>
                            </div>
                        @endif
                    @endforeach
                    @foreach ($recordIndividual as $indRow)
                        @if (Auth::user()->email != $indRow['email_id'])
                            <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                        src="ProfileImages\Images\{{ $indRow['profile_picture'] }}"
                                        style="width:50px;height:50px;border-radius:50%;"></div>
                                <div class="col-4">
                                    <p style="padding:0px;margin:0px;">
                                        {{ $indRow['first_name'] . '  ' . $indRow['second_name'] }}
                                    </p>
                                    <p style="padding:0px;margin:0px;font-size:12px;"> {{ $indRow['email_id'] }}</p>
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height">Ind
                                </div>
                                <div class="col-4 d-flex justify-content-center align-items-center custom-height">
                                    <button type="button" onclick="addToGroup('{{ $indRow['email_id'] }}')"
                                        class="btn " style="color:blue;border:1px solid #EEEAE9;">Add</button>
                                </div>
                            </div>
                        @endif
                    @endforeach

                    @foreach ($recordEdu as $indRow)
                        @if ($Session_Email_id != $indRow['email_id'])
                            <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                        src="ProfileImages\Images\{{ $indRow['profile_picture'] }}"
                                        style="width:50px;height:50px;border-radius:50%;"></div>
                                <div class="col-4">
                                    <p style="padding:0px;margin:0px;">
                                        {{ $indRow['first_name'] . '  ' . $indRow['second_name'] }}
                                    </p>
                                    <p style="padding:0px;margin:0px;font-size:12px;"> {{ $indRow['email_id'] }}</p>
                                </div>
                                <div class="col-2 d-flex justify-content-center align-items-center custom-height">Edu
                                </div>
                                <div class="col-4 d-flex justify-content-center align-items-center custom-height">
                                    <button type="button" onclick="addToGroup('{{ $indRow['email_id'] }}')"
                                        class="btn " style="color:blue;border:1px solid #EEEAE9;">Add To
                                        Group</button>
                                </div>
                            </div>
                        @endif
                    @endforeach

                </div>

            </div>
        </div>
    </div>



    <!-- Start New Chat the user from database...........................  -->
    <div class="modal fade" id="startNewChatWithUser" tabindex="-1" role="dialog" style="max-height: 80vh;"
        aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog" role="document" style="max-height: 80vh; ">
            <div class="modal-content">
                <div class="modal-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <input type="text" autocomplete="off" class="form-control" id="searchUser"
                            onkeyup="searchResultForNewUserChat(this)" placeholder="Search User" style="width:300px;"
                            aria-placeholder="Search User">

                        <button type="button"
                            class="btn btn-outline-primary btn-sm rounded-pill d-flex align-items-center px-2 py-1 ms-2"
                            style="font-size: 12px;" onclick="openCreateGroupModal()">
                            <i class="bi bi-people-fill me-1" style="font-size: 14px;"></i> Create Group
                        </button>

                        <!-- Close Button -->
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>



                   <div class="modal-body" style="overflow-y: auto; max-height: 70vh;"
    id="UserAppendsListForNewChat">
    @foreach (['Individual' => $recordIndividual] as $type => $records)    
    @foreach ($records as $indRow)
        @if (Auth::user()->email != $indRow['email_id'])
            @php
                $isFollowing = in_array($indRow['email_id'], $followedEmails ?? []);
                $userType =
                    $indRow->role === 'organization'
                        ? 'Organization'
                        : ($indRow->role === 'individual'
                            ? 'Individual'
                            : 'Education');
                $profileUrl = url('/profile/' . $indRow['email_id']);
                $profilePic = asset('ProfileImages/Images/' . $indRow['profile_picture']);
            @endphp

            <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom py-2 px-2 group-user-row">
                <div class="d-flex align-items-center" style="gap: 12px;">
                    <a href="{{ $profileUrl }}">
                        <img src="{{ $profilePic }}" class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;">
                    </a>
                    <div>
                        <div class="fw-semibold mb-0" style="font-size: 14px;">
                            {{ $indRow['first_name'] . ' ' . $indRow['second_name'] }}
                        </div>
                        <div class="text-muted" style="font-size: 12px;">{{ $userType }}</div>
                        @if ($isFollowing)
                            <div class="text-primary" style="font-size: 11px;">Following</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
                    <button type="button" onclick="newChatStart('{{ $indRow['email_id'] }}')"
                        class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1">
                        <i class="bi bi-chat-dots-fill me-1"></i> Chat
                    </button>
                    <button type="button" onclick="addToGroup('{{ $indRow['email_id'] }}')"
                        class="btn btn-outline-success btn-sm rounded-pill px-3 py-1">
                        <i class="bi bi-person-plus-fill me-1"></i> Add
                    </button>
                </div>
            </div>
        @endif
    @endforeach
    @endforeach
</div>







                </div>
            </div>
        </div>
    </div>

    <!-- Create Group Modal -->
    <div class="modal fade" id="createGroupModal" tabindex="-1" aria-labelledby="createGroupModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between align-items-center">
                    <!-- Back Button -->
                    <button class="btn btn-sm btn-outline-secondary" type="button" onclick="backToNewChatModal()">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>

                    <!-- Modal Title -->
                    <h5 class="modal-title mb-0 ms-2">Create Group</h5>
                    <div id="groupCreateMsg" class="text-danger small mb-3"></div>


                    <!-- Close Button -->
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Group Name and Create Button -->
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="groupNameInput"
                            placeholder="Enter group name" maxlength="100">
                        <button class="btn btn-primary" type="button"
                            onclick="submitGroupCreation()">Create</button>
                    </div>
                    <div id="groupUserErrorMsg" class="text-danger small mb-2"></div>
                    <!-- Selected Users Tags -->
                    <div id="selectedGroupUsers" class="mb-3"></div>
                    <!-- Search User -->
                    <input type="text" class="form-control mb-2" id="groupUserSearchInput"
                        placeholder="Search users..." onkeyup="searchResultForNewUserChat(this)">
                    <!-- User List -->
                    <div id="groupUserList"
                        style="max-height:d-flex flex-wrap align-items-center justify-content-between border-bottom py-2 px-2 group-user-row 300px; overflow-y: auto; border: 1px solid #e9ecef; border-radius: 0.5rem; padding: 0.5rem;">
                        @php
                            $allUsers = [];
                            // foreach ($recordOrganisation as $user) {
                            //    // if ($Session_Email_id != $user['email_id']) {
                            //         $user['type'] = 'org';
                            //         $user['type1'] = 'organization';
                            //         $allUsers[] = $user;
                            //     //}
                            // }
                            foreach ($recordIndividual as $user) {
                                if (Auth::user()->email != $user['email_id']) {
                                    $user['type'] = 'ind';
                                     $user['role'] = $user->role;
                                    $allUsers[] = $user;
                                }
                            }
                            // if (isset($recordEdu)) {
                            //     foreach ($recordEdu as $user) {
                            //         //if ($Session_Email_id != $user['email_id']) {
                            //             $user['type'] = 'edu';
                            //             $allUsers[] = $user;
                            //             $user['type1'] = 'education';
                            //        // }
                            //     }
                            // }
                        @endphp
                        
                        @foreach (array_slice($allUsers, 0, 10) as $user)
                            <div class="d-flex align-items-center py-2 px-2 group-user-row"
                                data-user-id="{{ $user['id'] }}"
                                data-user-name="{{ $user['first_name'] . ' ' . $user['second_name'] }}"
                                data-user-type="{{ $user['type'] }}">
                                <img src="{{ asset('ProfileImages/Images/' . $user['profile_picture']) }}"
                                    alt="Profile" class="rounded-circle me-2"
                                    style="width:40px;height:40px;object-fit:cover;">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">
                                        {{ $user['first_name'] . ' ' . $user['second_name'] }}</div>
                                    <div class="small text-muted">
                                        {{ $user['role'] === 'organization' ? 'Org' : ($user['role'] === 'individual' ? 'Ind' : 'Edu') }}
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill"
                                    onclick="addUserToGroupList('{{ $user['id'] }}', '{{ addslashes($user['first_name'] . ' ' . $user['second_name']) }}', '{{ $user['type'] }}')">
                                    Add to Group
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- callModalUserAlreadyBusy .............................................................................-->

    <div class="modal fade" id="callModalUserAlreadyBusy" tabindex="-1" role="dialog"
        aria-labelledby="callModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="callModalLabel"
                        style="font-size: 18px; font-weight: bold; letter-spacing: 1px; margin: 0; text-transform: uppercase;">
                        Call Notification</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"
                        style="color: white; font-size: 24px; background: transparent; border: none; cursor: pointer;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div
                        style="margin-top:5px;margin-bottom:5px;background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 20px; border-radius: 8px; font-family: Arial, sans-serif; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); max-width: 400px; margin: 0 auto;">
                        <div style="font-size: 16px; font-weight: bold; text-align: center; margin-bottom: 10px;">
                            Oops!
                        </div>
                        <p style="text-align: center; line-height: 1.6;">You cannot make a call because the user is
                            currently busy on another call. Please try again later.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>




    <script>
        let currentUrl = "";

        function handle(e) {
            if (e.keyCode === 13) {
                e.preventDefault(); // Ensure it is only this code that runs
                sendMessage();

            }
        }

        function viwerUserChatDetails(chat_group_id,type) {
            document.getElementById("hidden_chat_group_id").value = chat_group_id;
            document.getElementById("hidden_chat_type").value = type
            document.getElementById("submit_chat_group_id").submit();
        }

        function DeleteUser() {
            var formData = new FormData();
            // Add chatText and visitor_email to formData
            formData.append('chatGroupId', chatGroupIdNo);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('deleteChatGroupPeerToPeer.post') }}",
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false,
                success: function(data) {
                    viwerUserChatDetails(chatGroupIdNo);
                },
                error: function(xhr, status, error) {

                }
            });
        }


        function DeleteUserFromGroup() {
            var formData = new FormData();
            // Add chatText and visitor_email to formData
            formData.append('chatGroupId', chatGroupIdNo);
            formData.append('rec_email_add', rec_email_id);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('deleteUserFromChatGroup.post') }}",
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false,
                success: function(data) {
                    viwerUserChatDetails(chatGroupIdNo);
                },
                error: function(xhr, status, error) {

                }
            });
        }



        function blockUserFromGroup(chatGroupId, recEmailId, action) {

            var formData = new FormData();
            // Add chatText and visitor_email to formData
            formData.append('chatGroupId', chatGroupId);
            formData.append('rec_email_add', recEmailId);
            formData.append('action_performed', action);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('blockUserFromChatGroup.post') }}",
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false,
                success: function(data) {
                    viwerUserChatDetails(chatGroupIdNo);
                },
                error: function(xhr, status, error) {

                }
            });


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
                url: "{{ route('searchUser.post') }}",
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false,
                success: function(data) {
                    var obj = JSON.parse(data);
                    var dataObj = obj.searchUserData;
                    document.getElementById("UserAppendsList").innerHTML = '';

                    dataObj.forEach(function(dataObj) {

                        var indRow = {
                            id : dataObj['id'],
                            profile_picture: dataObj['ProfilePicture'],
                            first_name: dataObj['firstName'],
                            second_name: dataObj['lastName'],
                            email_id: dataObj['receiver_email_id']
                        };
                        var tempContainer = document.createElement('div');
                        tempContainer.innerHTML = generateRow(indRow, element.id);


                        document.getElementById("UserAppendsList").appendChild(tempContainer);

                    });
                },
                error: function(xhr, status, error) {

                }
            });


        }

        function searchResultForNewUserChat(element) {
            searchString = element.value;
            var formData = new FormData();
            // Add chatText and visitor_email to formData
            formData.append('searchCriteria', searchString);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('searchUser.post') }}",
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false,
                success: function(data) {
                    // var obj = JSON.parse(data);
                    var dataObj = data.searchUserData;
                    if (element.id == "searchUser")
                        document.getElementById("UserAppendsListForNewChat").innerHTML = '';
                    else
                        document.getElementById("groupUserList").innerHTML = '';

                    dataObj.forEach(function(dataObj) {

                        var indRow = {
                            id : dataObj['id'],
                            profile_picture: dataObj['ProfilePicture'],
                            first_name: dataObj['firstName'],
                            second_name: dataObj['lastName'],
                            email_id: dataObj['receiver_email_id'],
                            type: dataObj['type']
                        };

                        var tempContainer = document.createElement('div');
                        tempContainer.innerHTML = generateRow(indRow, element.id);

                        if (element.id == "searchUser")
                            document.getElementById("UserAppendsListForNewChat").appendChild(
                                tempContainer);
                        else
                            document.getElementById("groupUserList").appendChild(tempContainer);

                    });
                },
                error: function(xhr, status, error) {

                }
            });


        }





        function generateRow(indRow, div_id) {
           // console.log(indRow)
            if (div_id == "searchUser") {
                // Convert PHP session email to JS
                const Session_Email_id = @json($Session_Email_id);

                // Convert followed emails array to JS

                const isFollowing = false;
                const profileUrl = `/profile/${indRow.email_id}`;
                const profilePic = `ProfileImages/Images/${indRow.profile_picture}`;

                return `
<div class="d-flex flex-wrap align-items-center justify-content-between border-bottom py-2 px-2 group-user-row">
    <div class="d-flex align-items-center" style="gap: 12px;">
        <a href="${profileUrl}">
            <img src="${profilePic}" class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;">
        </a>
        <div>
            <div class="fw-semibold mb-0" style="font-size: 14px;">${indRow.first_name} ${indRow.second_name}</div>
            <div class="text-muted" style="font-size: 12px;">${indRow.type}</div>
            ${isFollowing ? '<div class="text-primary" style="font-size: 11px;">Following</div>' : ''}
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
        <button type="button" onclick="newChatStart('${indRow.email_id}')" 
            class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1">
            <i class="bi bi-chat-dots-fill me-1"></i> Chat
        </button>
        <button type="button" onclick="addToGroup('${indRow.email_id}')" 
            class="btn btn-outline-success btn-sm rounded-pill px-3 py-1">
            <i class="bi bi-person-plus-fill me-1"></i> Add
        </button>
    </div>
</div>
`;
            } else {
                // Safely escape quotes for names
                const fullName = `${indRow.first_name} ${indRow.second_name}`.replace(/'/g, "\\'");

                // Determine short label based on type
                let shortType = 'Edu';
                if (indRow.type === 'organization') shortType = 'Org';
                else if (indRow.type === 'individual') shortType = 'Ind';

                return `
<div class="d-flex flex-wrap align-items-center justify-content-between border-bottom py-2 px-2 group-user-row">
    <div class="d-flex align-items-center" style="gap: 12px;">
        <img src="ProfileImages/Images/${indRow.profile_picture}" 
            class="rounded-circle" style="width: 42px; height: 42px; object-fit: cover;">
        <div>
            <div class="fw-semibold mb-0" style="font-size: 14px;">${indRow.first_name} ${indRow.second_name}</div>
            <div class="text-muted" style="font-size: 12px;">${shortType}</div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 mt-2 mt-sm-0">
        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1"
            onclick="addUserToGroupList('${indRow.id}', '${fullName}', '${indRow.type}')">
            Add to Group
        </button>
    </div>
</div>
`;
            }



        }
    </script>
    <!--End Seaching the user from database...........................  -->


    {{-- JS For the Create Group Module --}}

    <script>
        function openCreateGroupModal() {
            const chatModalEl = document.getElementById('startNewChatWithUser');
            const groupModalEl = document.getElementById('createGroupModal');

            // Blur any focused element to prevent aria-hidden warning
            if (document.activeElement) {
                document.activeElement.blur();
            }

            // Ensure modal instance is created
            const chatModal = bootstrap.Modal.getInstance(chatModalEl) || new bootstrap.Modal(chatModalEl);

            // After the first modal is hidden, show the second
            chatModalEl.addEventListener('hidden.bs.modal', function handler() {
                chatModalEl.removeEventListener('hidden.bs.modal', handler);
                const groupModal = bootstrap.Modal.getOrCreateInstance(groupModalEl);
                groupModal.show();
            });

            // Hide first modal
            chatModal.hide();
        }

        function backToNewChatModal() {
            const createGroupEl = document.getElementById('createGroupModal');
            const startNewChatEl = document.getElementById('startNewChatWithUser');

            const groupModal = bootstrap.Modal.getInstance(createGroupEl);
            if (groupModal) groupModal.hide();

            const chatModal = bootstrap.Modal.getOrCreateInstance(startNewChatEl);
            chatModal.show();
        }


        let selectedGroupUsers = [];
        let allUsers = [
            @foreach ($allUsers as $user)
                {
                    id: "{{ $user['id'] }}",
                    name: "{{ addslashes($user['first_name'] . ' ' . $user['second_name']) }}",
                    type: "{{ $user['type'] }}",
                    profile_picture: "{{ asset('ProfileImages/Images/' . $user['profile_picture']) }}"
                },
            @endforeach
        ];
        function renderSelectedGroupUsers() {
            const container = document.getElementById('selectedGroupUsers');
            container.innerHTML = '';
            selectedGroupUsers.forEach(user => {
                const tag = document.createElement('span');
                tag.className = 'badge rounded-pill bg-info text-dark me-2 mb-2 d-inline-flex align-items-center';
                tag.innerHTML = `
            <img src="${user.profile_picture}" style="width:24px;height:24px;object-fit:cover;border-radius:50%;margin-right:4px;">
            ${user.name}
            <span class="badge bg-light text-secondary ms-1">${user.type === 'org' ? 'Org' : (user.type === 'ind' ? 'Ind' : 'Edu')}</span>
            <button type="button" class="btn-close btn-close-white btn-sm ms-1" aria-label="Remove" style="font-size:0.7em;" onclick="removeUserFromGroupList('${user.id}')"></button>
        `;
                container.appendChild(tag);
            });
        }

        function addUserToGroupList(userId, name, type) {
            const messageBox = document.getElementById("groupUserErrorMsg");
            messageBox.innerText = ''; // Clear old message

            if (selectedGroupUsers.length >= 30) {
                messageBox.innerText = 'You can select up to 30 users only.';
                return;
            }
            if ((selectedGroupUsers || []).some(u => u && u.id === userId)) {
                messageBox.innerText = 'User already added.';
                return;
            }


            const user = allUsers.find(u => u.id === userId);
            selectedGroupUsers.push(user);
          //  alert()
            console.log(selectedGroupUsers);
            renderSelectedGroupUsers();
        }


        function removeUserFromGroupList(userId) {
            selectedGroupUsers = selectedGroupUsers.filter(u => u.id !== userId);
            renderSelectedGroupUsers();
        }

        function filterGroupUserList() {
            const search = document.getElementById('groupUserSearchInput').value.trim().toLowerCase();
            document.querySelectorAll('#groupUserList .group-user-row').forEach(row => {
                const name = row.getAttribute('data-user-name').toLowerCase();
                if (name.includes(search)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function showGroupCreateMessage(message, type = 'danger') {
            const msgBox = document.getElementById('groupCreateMsg');
            msgBox.innerText = message;
            msgBox.className = `text-${type} small mb-3`;

            setTimeout(() => {
                msgBox.innerText = '';
            }, 30000);
        }


        function submitGroupCreation() {
            const groupName = document.getElementById('groupNameInput').value.trim();

            if (!groupName) {
                showGroupCreateMessage('Group name is required.');
                return;
            }

            if (selectedGroupUsers.length === 0) {
                showGroupCreateMessage('Please select at least one user.');
                return;
            }

            const groupUsers = selectedGroupUsers.map(u => u.id);
            console.log(groupUsers);

            $.ajax({
        url: "{{ route('create.group') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            group_name: groupName,
            group_users: groupUsers
        },
        success: function(response) {
            showGroupCreateMessage('Group created successfully!', 'success');

            document.getElementById('groupNameInput').value = '';
            selectedGroupUsers = [];
            renderSelectedGroupUsers();

            const modal = bootstrap.Modal.getInstance(document.getElementById('createGroupModal'));
            if (modal) modal.hide();
            viwerUserChatDetails(response.group.id,'group')
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                const firstError = Object.values(errors)[0][0];
                showGroupCreateMessage(firstError);
            } else {
                showGroupCreateMessage('An unexpected error occurred. Please try again.');
            }
        }
    });
        }

        document.getElementById('createGroupModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('groupNameInput').value = '';
            document.getElementById('groupUserSearchInput').value = '';
            selectedGroupUsers = [];
            renderSelectedGroupUsers();
            filterGroupUserList();
        });
    </script>
    {{-- JS for the Group Module --}}




    <input type="file" name="txtMessageFiles" multiple="multiple" id="txtMessageFiles" style="display:none;">
    <script>
        var xPosition = 0;
        var yPostion = 0;
        var count = 0;
        let chatGroupIdNo = "0000";
        let rec_email_id = "";

        var audio = new Audio();

        // Set the source of the audio file
        audio.src = 'sounds/MessageSound.wav';

        // Optionally, listen for the 'loadeddata' event to ensure the file is fully loaded
        audio.addEventListener('loadeddata', function() {
            console.log('Audio file loaded');
        });

        function setGroupId(chatGroupId) {
            chatGroupIdNo = chatGroupId;

        }

        function setGroupIdandRecEmailAdd(chatGroupId, recEmailId) {

            chatGroupIdNo = chatGroupId;
            rec_email_id = recEmailId;

        }


        function newChatStart(senderEmail1) {
            var formData = new FormData();
            // Add chatText and visitor_email to formData
            formData.append('chatText', 'start_chat_mh');
            formData.append('visiter_email', senderEmail1);
            // Add files to formData

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('submitChat.post') }}",
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false,
                success: function(response) {

                    var obj = JSON.parse(response);
                    viwerUserChatDetails(obj.chatGroupId);

                },
                error: function(xhr, status, error) {

                }
            });

        }

        function addToGroup(email_id) {

            var formData = new FormData();
            // Add chatText and visitor_email to formData
            formData.append('email_id', email_id);
            formData.append('group_id', chatGroupIdNo);

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('addUserToGroup.post') }}",
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false,
                success: function(response) {
                    $('#searchUserModal').modal('hide');
                    //swindow.location.href = currentUrl;
                    viwerUserChatDetails(chatGroupIdNo);

                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
        }
        // Event listener for the input field
        document.getElementById('txtMessageFiles').addEventListener('change', function(event) {
            document.getElementById('imageAppendId').innerHTML = null;
            xPosition = 0;
            yPostion = 0;
            count = 0;
            const files = event.target.files; // Get the selected files (FileList object)
            for (let i = 0; i < files.length; i++) {
                const file = files[i];

                if (file) {
                    const reader = new FileReader();
                    // Define what happens when the file is read
                    reader.onload = function(e) {
                        const img = document.createElement('img');

                        // img.style.borderRadius = '50%';
                        img.style.width = '50px';
                        img.style.height = '50px';

                        img.style.border = '1px solid gray';
                        if (count == 0) {
                            img.style.position = 'relative';
                            count = count + 1;

                        } else {
                            img.style.position = 'absolute';

                        }
                        img.style.top = xPosition + "px";
                        img.style.left = yPostion + "px";
                        xPosition = xPosition + 5;
                        yPostion = yPostion + 5;

                        // Set the src attribute
                        img.src = e.target.result;
                        document.getElementById('imageAppendId').style.marginBottom = "20px";
                        // Append the image to the desired container
                        document.getElementById('imageAppendId').appendChild(img);
                    };

                    // Read the file as a Data URL (base64 string)
                    reader.readAsDataURL(file);
                }


            }
            const file = event.target.files[0]; // Get the selected file
        });



        var startRout = false;
        window.onload = function() {
            window.scrollTo(0, document.body.scrollHeight);
            var contentDiv = document.getElementById('UserChatConversationArea');
            contentDiv.scrollTop = contentDiv.scrollHeight;
            startRout = '<?php echo $startRouten; ?>';

            if (startRout == 1) {

                checkMessageRecFromUser();
            }
            //   checkMessasgeRecCount();
        }
        document.getElementById('emojiButton').addEventListener('click', function(event) {
            var emojiPicker = document.getElementById('emojiPicker');
            emojiPicker.style.display = emojiPicker.style.display === 'none' ? 'block' : 'none';
            event.stopPropagation();
        });

        document.querySelectorAll('#emojiPicker span').forEach(function(emoji) {
            emoji.addEventListener('click', function() {
                var input = document.getElementById('write-msg');
                input.value += emoji.textContent;
                document.getElementById('emojiPicker').style.display = 'none';
            });
        });

        function openFileDialogPopup() {
            document.getElementById("txtMessageFiles").click();
        }


        function sendMessage() {

            var files = document.getElementById('txtMessageFiles').files;

            var text = document.getElementById("write-msg").value;
            if (text.length == 0 && files.length == 0) {
                return;
            }
            audio.play();
            document.getElementById("write-msg").value = "";
            var formData = new FormData();
            // Add chatText and visitor_email to formData
            formData.append('chatText', text);


            formData.append('chat_group_id', '{{ $chat_group_iD }}');
            @if(isset($chat_type ))
            formData.append('chat_group_type', '{{ $chat_type }}');
            @endif

            // Add files to formData
            for (var i = 0; i < files.length; i++) {
                formData.append('files[]', files[i]);
            }

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('submitChat.post') }}",
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false,
                success: function(response) {


                },
                error: function(xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
            createMessageBoxLeft(text);;
            if (files.length > 0) {
                appendSingleImage(files, "null", "own", "null", "null");
            }


            var contentDiv = document.getElementById('UserChatConversationArea');
            contentDiv.scrollTop = contentDiv.scrollHeight;

            document.getElementById('imageAppendId').innerHTML = null;
            xPosition = 0;
            yPostion = 0;
            count = 0;
            document.getElementById('txtMessageFiles').value = '';

        }

       function createMessageBoxLeft(message, files = []) {
    // Create the outer container
    const messageBox = document.createElement('div');
    messageBox.classList.add('single-message-box');

    // Create the inner container
    const messageBoxInner = document.createElement('div');
    messageBoxInner.classList.add('single-message-box-inner', 'left');

    // Create the avatar container and image
    const avatarContainer = document.createElement('div');
    avatarContainer.classList.add('avatar');
    avatarContainer.style.width = '50px';
    avatarContainer.style.height = '50px';
    avatarContainer.style.overflow = 'hidden';
    avatarContainer.style.borderRadius = '50%';
    avatarContainer.style.display = 'inline-block';
    avatarContainer.style.border = '2px solid #ccc';

    const avatarImg = document.createElement('img');
    <?php if (isset($userProfileData["profile_picture"])) { ?>
    avatarImg.src = `ProfileImages/Images/<?php echo $userProfileData['profile_picture']; ?>`;
    <?php } ?>
    avatarImg.alt = 'avatar';
    avatarImg.style.width = '100%';
    avatarImg.style.height = '100%';
    avatarImg.style.objectFit = 'cover';

    avatarContainer.appendChild(avatarImg);

    // Message text container
    const messageText = document.createElement('div');
    messageText.classList.add('single-message');
    if (message && message.trim() !== '') {
        const textPara = document.createElement('p');
        textPara.textContent = message;
        messageText.appendChild(textPara);
    }

    // If there are image files
    if (files.length > 0) {
        const mediaGallery = document.createElement('div');
        if (files.length === 1) mediaGallery.className = 'chat-media-gallery one-item';
        else if (files.length === 2) mediaGallery.className = 'chat-media-gallery two-item';
        else if (files.length === 3) mediaGallery.className = 'chat-media-gallery three-item';
        else if (files.length === 4) mediaGallery.className = 'chat-media-gallery four-item';
        else if (files.length > 4) mediaGallery.className = 'chat-media-gallery more-than-four-item';

        for (let i = 0; i < Math.min(files.length, 4); i++) {
            const itemBox = document.createElement('div');
            itemBox.className = 'item-box';
            const img = document.createElement('img');

            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
            };
            reader.readAsDataURL(files[i]);

            itemBox.appendChild(img);
            mediaGallery.appendChild(itemBox);
        }

        if (files.length > 4) {
            const moreOverlay = document.createElement('div');
            moreOverlay.className = 'number-layer';
            moreOverlay.textContent = `+${files.length - 4}`;
            mediaGallery.appendChild(moreOverlay);
        }

        messageText.appendChild(mediaGallery);
    }

    // Append avatar and message to inner container
    messageBoxInner.appendChild(avatarContainer);
    messageBoxInner.appendChild(messageText);

    // Append inner to outer and inject into DOM
    messageBox.appendChild(messageBoxInner);
    document.getElementById('UserChatConversationArea').appendChild(messageBox);

    // Auto scroll to bottom
    setTimeout(() => {
        const area = document.getElementById('UserChatConversationArea');
        area.scrollTop = area.scrollHeight;
    }, 200);
}

        function checkMessageRecFromUser() {

            setInterval(function() {

                console.log('checking users messages routine is running.............running')
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'POST',
                    url: "{{ route('checkMessageForInboxPage.post') }}",
                    data: {
                        'chat_group_id': '<?php echo $chat_group_iD; ?>'
                    },
                    success: function(data) {
                        var isDialogOpen = 'false';
                        var array = JSON.parse(data);
                        var dataObj = array.latestMessage;
                        var photoList = array.photoList;
                        var folderPath = array.ImagePath;

                        // console.log('Images Array NAME::'+photoList.length);

                        dataObj.forEach(function(dataObj) {

                            audio.play();


                            createMessageBoxRight(dataObj.sended_text, dataObj.profile_img,
                                photoList, folderPath);
                        });


                    },
                    error: function(xhr, status, error) {

                    }
                });



            }, 4000);
        }


        // function checkMessasgeRecCount() {

        //     setInterval(function () {
        //         console.log('checking users messages routine is running.............running')
        //         $.ajax({
        //             headers: {
        //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //             },
        //             type: 'GET',
        //             url: "{{ route('getNewMessageCount.get') }}",
        //             success: function (data) {
        //                 var obj = JSON.parse(data);
        //                 if (document.getElementById("showMessageCount")) {
        //                     document.getElementById("showMessageCount").innerHTML = obj.msgCount;
        //                 }

        //             },
        //             error: function (xhr, status, error) {

        //             }
        //         });



        //     }, 4000);
        // }


        function createMessageBoxRight(message, profilePic, imagesList, folderPath) {
            // Create the outer container
            const messageBox = document.createElement('div');
            messageBox.classList.add('single-message-box');

            // Create the inner container
            const messageBoxInner = document.createElement('div');
            messageBoxInner.classList.add('single-message-box-inner', 'right');

            // Create the avatar container and image
            const avatarContainer = document.createElement('div');
            avatarContainer.classList.add('avatar');

            avatarContainer.style.width = '50px';
            avatarContainer.style.height = '50px';
            avatarContainer.style.overflow = 'hidden';
            avatarContainer.style.borderRadius = '50%';
            avatarContainer.style.display = 'inline-block';
            avatarContainer.style.border = '2px solid #ccc';

            const avatarImg = document.createElement('img');
            avatarImg.src = `ProfileImages/Images/` + profilePic;
            avatarImg.style.width = '100%';
            avatarImg.style.height = '100%';
            avatarImg.style.objectFit = 'cover';
            avatarImg.alt = 'avatar';
            avatarContainer.appendChild(avatarImg);

            // Create the message text container
            const messageText = document.createElement('div');
            messageText.classList.add('single-message');
            messageText.textContent = message;

            // Append avatar and message text to the inner container
            messageBoxInner.appendChild(avatarContainer);
            messageBoxInner.appendChild(messageText);

            // Append the inner container to the outer container
            messageBox.appendChild(messageBoxInner);

            // Append the outer container to the message container in the DOM
            document.getElementById('UserChatConversationArea').appendChild(messageBox);
            var contentDiv = document.getElementById('UserChatConversationArea');
            contentDiv.scrollTop = contentDiv.scrollHeight;

            if (imagesList.length > 0) {
                appendSingleImage(null, imagesList, "otherSide", folderPath, profilePic);
            }


        }




        function appendSingleImage(files, imagesList, messageType, folderPath, profilePic) {
           // alert('showing real time ')
            var randomInt = Math.floor(Math.random() * (800000 - 10) + 10);
            // Create the outer div with class single-message-box
            var singleMessageBox = document.createElement('div');
            singleMessageBox.className = 'single-message-box';

            // Create the inner div with class single-message-box-inner and data attributes
            var singleMessageBoxInner = document.createElement('div');
            if (messageType == "otherSide") {
                singleMessageBoxInner.className = 'single-message-box-inner right';
            } else {
                singleMessageBoxInner.className = 'single-message-box-inner left';
            }

            singleMessageBoxInner.setAttribute('data-bs-toggle', 'modal');
            singleMessageBoxInner.setAttribute('data-bs-target', '#chatGalleryOneItemModal' + randomInt);

            // Create the avatar div
            var avatarDiv = document.createElement('div');
            avatarDiv.className = 'avatar';

            // Create the img element for the avatar
            var avatarImg = document.createElement('img');

            if (messageType == "otherSide") {

                avatarDiv.style.width = '50px';
                avatarDiv.style.height = '50px';
                avatarDiv.style.overflow = 'hidden';
                avatarDiv.style.borderRadius = '50%';
                avatarDiv.style.display = 'inline-block';
                avatarDiv.style.border = '2px solid #ccc';
                avatarImg.src = `ProfileImages/Images/` + profilePic;
                avatarImg.alt = 'avatar';
                avatarImg.style.width = '100%';
                avatarImg.style.height = '100%';
                avatarImg.style.objectFit = 'cover';
                avatarDiv.appendChild(avatarImg);
            } else {
                avatarImg.src = 'ProfileImages/Images/<?php echo $userProfileData['profile_picture']; ?>';
            }



            // Append the avatar image to the avatar div


            // Create the single message div with class single-message
            var singleMessageDiv = document.createElement('div');
            singleMessageDiv.className = 'single-message p-0 bg-transparent';

            // Create the chat media gallery div with class chat-media-gallery and one-item
            var chatMediaGalleryDiv = document.createElement('div');

            if (messageType == "otherSide") {

                if (imagesList.length == 1) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery one-item';
                } else if (imagesList.length == 2) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery two-item';
                } else if (imagesList.length == 3) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery three-item';
                } else if (imagesList.length == 4) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery four-item';
                } else if (imagesList.length > 4) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery more-than-four-item';
                }

                for (var i = 0; i < imagesList.length; i++) {
                    if (i > 3) {
                        break;
                    }
                    (function(file) {
                        // Create the item box div
                        var itemBoxDiv = document.createElement('div');
                        itemBoxDiv.className = 'item-box';

                        // Create the image element for the image
                        var imgElement = document.createElement('img');
                        imgElement.src = folderPath + "/" + file;
                        // Create a new FileReader instance
                        //  var reader = new FileReader();

                        // Define what happens when the file is read
                        // reader.onload = function (e) {
                        // Set the src attribute to the result of the FileReader
                        //    imgElement.src = e.target.result;
                        //  };

                        // Read the file as a Data URL (base64 string)
                        //  reader.readAsDataURL(folderPath+"/"+file);

                        // Append the image to the item box div
                        itemBoxDiv.appendChild(imgElement);

                        // Append the item box div to the chat media gallery div
                        chatMediaGalleryDiv.appendChild(itemBoxDiv);
                    })(imagesList[i]);
                }


                if (imagesList.length > 4) {
                    var remPic = imagesList.length - 4;
                    // Create the div element
                    var numberLayerDiv = document.createElement('div');
                    // Set the class name
                    numberLayerDiv.className = 'number-layer';
                    // Set the inner text
                    numberLayerDiv.textContent = '+' + remPic;
                    chatMediaGalleryDiv.appendChild(numberLayerDiv);

                }



            } else {

                if (files.length == 1) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery one-item';
                } else if (files.length == 2) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery two-item';
                } else if (files.length == 3) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery three-item';
                } else if (files.length == 4) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery four-item';
                } else if (files.length > 4) {
                    chatMediaGalleryDiv.className = 'chat-media-gallery more-than-four-item';
                }

                for (var i = 0; i < files.length; i++) {
                    if (i > 3) {
                        break;
                    }
                    (function(file) {
                        // Create the item box div
                        var itemBoxDiv = document.createElement('div');
                        itemBoxDiv.className = 'item-box';

                        // Create the image element for the image
                        var imgElement = document.createElement('img');

                        // Create a new FileReader instance
                        var reader = new FileReader();

                        // Define what happens when the file is read
                        reader.onload = function(e) {
                            // Set the src attribute to the result of the FileReader
                            imgElement.src = e.target.result;
                        };

                        // Read the file as a Data URL (base64 string)
                        reader.readAsDataURL(file);

                        // Append the image to the item box div
                        itemBoxDiv.appendChild(imgElement);

                        // Append the item box div to the chat media gallery div
                        chatMediaGalleryDiv.appendChild(itemBoxDiv);
                    })(files[i]);
                }


                if (files.length > 4) {
                    var remPic = files.length - 4;
                    // Create the div element
                    var numberLayerDiv = document.createElement('div');
                    // Set the class name
                    numberLayerDiv.className = 'number-layer';
                    // Set the inner text
                    numberLayerDiv.textContent = '+' + remPic;
                    chatMediaGalleryDiv.appendChild(numberLayerDiv);

                }


            }




            // Append the chat media gallery div to the single message div
            singleMessageDiv.appendChild(chatMediaGalleryDiv);

            // Append the avatar div and single message div to the inner div
            singleMessageBoxInner.appendChild(avatarDiv);
            singleMessageBoxInner.appendChild(singleMessageDiv);

            // Append the inner div to the outer div
            singleMessageBox.appendChild(singleMessageBoxInner);

            // Append the outer div to the document body or any other desired parent element
            document.getElementById('UserChatConversationArea').appendChild(singleMessageBox);

            // Create the modal dialog div with class modal fade
            var modalDialog = document.createElement('div');
            modalDialog.className = 'modal fade';
            modalDialog.id = 'chatGalleryOneItemModal' + randomInt;
            modalDialog.setAttribute('tabindex', '-1');
            modalDialog.setAttribute('aria-labelledby', 'chatGalleryOneItemModalLabel');
            modalDialog.setAttribute('aria-hidden', 'true');
            // Create the modal dialog center div with class modal-dialog modal-dialog-center
            var modalDialogCenter = document.createElement('div');
            modalDialogCenter.className = 'modal-dialog modal-dialog-center';
            // Create the modal content div with class modal-content
            var modalContent = document.createElement('div');
            modalContent.className = 'modal-content';
            // Create the modal body div with class modal-body
            var modalBody = document.createElement('div');
            modalBody.className = 'modal-body';
            // Create the chat media gallery carousel div with class carousel slide
            var chatMediaGalleryCarousel = document.createElement('div');
            chatMediaGalleryCarousel.id = 'chatMediaGalleryCarousel' + randomInt;
            chatMediaGalleryCarousel.className = 'carousel slide';
            chatMediaGalleryCarousel.setAttribute('data-bs-ride', 'carousel');
            // Create the carousel inner div with class carousel-inner


            var carouselInner = document.createElement('div');

            // Set multiple class names
            carouselInner.className = 'carousel-inner carousel slide pointer-event';

            // Set the data attributes
            carouselInner.setAttribute('data-interval', 'false');
            carouselInner.setAttribute('data-bs-ride', 'carousel');







            if (messageType == "otherSide") {
                for (var i = 0; i < imagesList.length; i++) {
                    (function(file) {

                        // Create the carousel item div with class carousel-item active
                        var carouselItem = document.createElement('div');

                        carouselItem.style.justifyContent = 'center'; // Center horizontally
                        carouselItem.style.alignItems = 'center';
                        // Create the item box div

                        if (i == 0) {
                            carouselItem.className = 'carousel-item active';
                        } else {
                            carouselItem.className = 'carousel-item';
                        }


                        // Create the image element for the image
                        var imgElementt = document.createElement('img');
                        //imgElementt.style.width="90%";
                        //  imgElementt.style.height="50vh";
                        imgElementt.className = 'd-block w-100';
                        imgElementt.src = folderPath + "/" + file;
                        // const readerr = new FileReader();
                        // Define what happens when the file is read
                        //readerr.onload = function (e) {

                        // Set the src attribute
                        //imgElementt.src = e.target.result;
                        // Append the image to the desired container

                        //  };
                        // Read the file as a Data URL (base64 string)
                        //   readerr.readAsDataURL(folderPath+"/"+file);


                        // Append the image to the carousel item div
                        carouselItem.appendChild(imgElementt);

                        // Append the carousel item to the carousel inner div
                        carouselInner.appendChild(carouselItem);



                    })(imagesList[i]);
                }


            } else {


                for (var i = 0; i < files.length; i++) {
                    (function(file) {

                        // Create the carousel item div with class carousel-item active
                        var carouselItem = document.createElement('div');

                        carouselItem.style.justifyContent = 'center'; // Center horizontally
                        carouselItem.style.alignItems = 'center';
                        // Create the item box div

                        if (i == 0) {
                            carouselItem.className = 'carousel-item active';
                        } else {
                            carouselItem.className = 'carousel-item';
                        }


                        // Create the image element for the image
                        var imgElementt = document.createElement('img');
                        //   imgElementt.style.width="90%";
                        //   imgElementt.style.height="50vh";
                        imgElementt.className = 'd-block w-100';
                        const readerr = new FileReader();
                        // Define what happens when the file is read
                        readerr.onload = function(e) {

                            // Set the src attribute
                            imgElementt.src = e.target.result;
                            // Append the image to the desired container

                        };
                        // Read the file as a Data URL (base64 string)
                        readerr.readAsDataURL(file);


                        // Append the image to the carousel item div
                        carouselItem.appendChild(imgElementt);

                        // Append the carousel item to the carousel inner div
                        carouselInner.appendChild(carouselItem);



                    })(files[i]);
                }


            }



            // Create the carousel control prev button
            var controlPrevButton = document.createElement('button');
            controlPrevButton.className = 'carousel-control-prev';
            controlPrevButton.type = 'button';
            controlPrevButton.setAttribute('data-bs-target', '#chatMediaGalleryCarousel' + randomInt);
            controlPrevButton.setAttribute('data-bs-slide', 'prev');

            // Create the span for the carousel control prev icon
            var prevIconSpan = document.createElement('span');
            prevIconSpan.className = 'carousel-control-prev-icon';

            prevIconSpan.setAttribute('aria-hidden', 'true');

            // Create the visually hidden span for the carousel control prev
            var prevVisuallyHiddenSpan = document.createElement('span');
            prevVisuallyHiddenSpan.className = 'visually-hidden';

            prevVisuallyHiddenSpan.textContent = 'Previous';

            // Append the icon and visually hidden span to the control prev button
            controlPrevButton.appendChild(prevIconSpan);
            controlPrevButton.appendChild(prevVisuallyHiddenSpan);

            // Create the carousel control next button
            var controlNextButton = document.createElement('button');
            controlNextButton.className = 'carousel-control-next';
            controlNextButton.type = 'button';
            controlNextButton.setAttribute('data-bs-target', '#chatMediaGalleryCarousel' + randomInt);
            controlNextButton.setAttribute('data-bs-slide', 'next');

            // Create the span for the carousel control next icon
            var nextIconSpan = document.createElement('span');
            nextIconSpan.className = 'carousel-control-next-icon';

            nextIconSpan.setAttribute('aria-hidden', 'true');

            // Create the visually hidden span for the carousel control next
            var nextVisuallyHiddenSpan = document.createElement('span');
            nextVisuallyHiddenSpan.className = 'visually-hidden';
            nextVisuallyHiddenSpan.textContent = 'Next';

            // Append the icon and visually hidden span to the control next button
            controlNextButton.appendChild(nextIconSpan);
            controlNextButton.appendChild(nextVisuallyHiddenSpan);

            // Append the carousel inner div, control prev button, and control next button to the chat media gallery carousel div
            chatMediaGalleryCarousel.appendChild(carouselInner);
            chatMediaGalleryCarousel.appendChild(controlPrevButton);
            chatMediaGalleryCarousel.appendChild(controlNextButton);

            // Append the chat media gallery carousel div to the modal body div
            modalBody.appendChild(chatMediaGalleryCarousel);

            // Append the modal body div to the modal content div
            modalContent.appendChild(modalBody);

            // Append the modal content div to the modal dialog center div
            modalDialogCenter.appendChild(modalContent);

            // Append the modal dialog center div to the modal dialog div
            modalDialog.appendChild(modalDialogCenter);

            // Append the modal dialog div to the document body or any other desired parent element
            document.body.appendChild(modalDialog);

            setTimeout(
                function() {
                    var contentDiv = document.getElementById('UserChatConversationArea');
                    contentDiv.scrollTop = contentDiv.scrollHeight;
                }, 2000);



        }

        var isMobiles = <?php echo $isMobile; ?>;
        //Open Peer To Peer Video Chat Dialog Box..................................................................
        function OpenPeerToPeerVideoChatRoom(caller_name, caller_profile_pic, calling_name, calling_profile_pic,
            receving_email = null, groupId = null) {

            var call_type = 'Video';

            var postData = {
                'profile_image_calling': calling_profile_pic,
                'caller_profile_image': caller_profile_pic,
                'caller_name': caller_name,
                'calling_name': calling_name,
                'call_type': call_type
            };

            // Add only one of the two
            if (groupId) {
                postData['group_id'] = groupId;
            } else {
                postData['email_id_Receving'] = receving_email;
            }

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('PeerToPeerVideoCall.post') }}",
                data: postData,

                success: function(response) {
                    var obj = typeof response === 'string' ? JSON.parse(response) : response;

                    if (obj.hasOwnProperty('alreadyCalling')) {
                        $('#callModalUserAlreadyBusy').modal('show');
                        return;
                    }

                    var width = 1300;
                    var height = 900;
                    var screenWidth = window.innerWidth;
                    var screenHeight = window.innerHeight;
                    var left = (screenWidth - width) / 2;
                    var top = (screenHeight - height) / 2;

                    if (isMobiles == 1) {
                        window.open("{{ route('PeerToPeerMobileVideoCallLoby') }}", "_blank",
                            "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000");
                    } else {
                        window.open("{{ route('PeerToPeerVideoCallLoby') }}?channel_id=" + obj.channel_id, "_blank",
                            "toolbar=yes, scrollbars=yes, resizable=yes, top=" + top + ", left=" + left + ", width=" + width + ", height=" + height);
                    }
                },

                error: function(xhr, status, error) {
                    alert("Network Issue. Try Again.");
                }
            });
        }

        function OpenGroupVideoCall(groudId, full_name, profile_pic) {


            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: "{{ route('GroupVidoeCallFromChatRoom.post') }}",
                data: {
                    'group_id': groudId,
                    'caller_name': full_name,
                    'profile_pic': profile_pic,
                },
                success: function(data) {
                    var obj = JSON.parse(data);
                    if (obj.meeting_type == 'Video') {
                        if (isMobiles == 1) {
                            window.open("{{ route('NormalMeetingVideoCallMobileLoby') }}", "_blank",
                                "toolbar=yes, scrollbars=yes, resizable=yes, top=500,left=500,width=400, height=1000"
                            );
                        } else {
                            var width = 1300;
                            var height = 900;
                            var screenWidth = window.innerWidth;
                            var screenHeight = window.innerHeight;
                            var left = (screenWidth - width) / 2;
                            var top = (screenHeight - height) / 2;
                            window.open("{{ route('NormalMeetingVideoLoby') }}", "_blank",
                                "toolbar=yes, scrollbars=yes, resizable=yes, top=" + top + ", left=" +
                                left + ", width=" + width + ", height=" + height);
                        }
                    }
                },
                error: function(xhr, status, error) {
                    alert("Network Issue Try Again");
                }
            });
        }
    </script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchGroupModalUsers");

    if (!searchInput) return;

    searchInput.addEventListener("input", function () {
        const searchText = this.value.toLowerCase().trim();
        const userBoxes = document.querySelectorAll("#groupMembersList .user-entry, #nonGroupUserList .user-entry");

       userBoxes.forEach(box => {
    const nameEl = box.querySelector(".user-name");
    const name = nameEl ? nameEl.textContent.toLowerCase() : "";

    if (name.includes(searchText)) {
        box.classList.remove("hidden-important");
    } else {
        box.classList.add("hidden-important");
    }
});
    });
});
</script>


</body>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
    integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
    integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
</script>
<script type="text/javascript" src="js//url.js"></script>

<!-- Load Laravel Echo via CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.11.3/echo.iife.js"></script>
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>

<script>
    // Define chatify globally (already done)
    window.chatify = {
        name: "{{ config('chatify.name') }}",
        pusher: {!! json_encode(config('chatify.pusher')) !!},
        pusherAuthEndpoint: '{{ route("pusher.auth") }}'
    };
 const currentUserEmail = "{{ auth()->user()->email }}";
    // ✅ Initialize Echo using Pusher
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: chatify.pusher.key,
        cluster: chatify.pusher.options.cluster,
        encrypted: true,
        forceTLS: true,
        authEndpoint: chatify.pusherAuthEndpoint,
        auth: {
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }
    });

    // ✅ Listen to group chat channel
    const groupChatId = "{{ $chat_group_id ?? '' }}";

    if (groupChatId) {
        Echo.join(`group-chat.${groupChatId}`)
            .listen('.GroupMessageSent', (data) => {
                if (data.sender_email != currentUserEmail) {
              //  alert()
                console.log("📥 Group Message Received:", data);
                appendGroupMessage(data);
                }
            })
            .here(users => console.log('Users in group:', users))
            .joining(user => console.log('User joined:', user))
            .leaving(user => console.log('User left:', user));
    }

    function appendGroupMessage(data) {
        const container = document.querySelector('#UserChatConversationArea');
        const messageDiv = document.createElement('div');
        messageDiv.className = 'single-message-box';
       if(data.message!=null && data.message!="")
       {
        const avatarHTML = `
            <div class="avatar" style="width:50px;height:50px;overflow:hidden;border-radius:50%;display:inline-block;border:2px solid #ccc;">
                <img src="/ProfileImages/Images/${data.profile_img}" style="width:100%;height:100%;object-fit:cover;">
            </div>
        `;

        const messageHTML = `
            <div class="single-message-box-inner right">
                ${avatarHTML}
                <div class="single-message">${data.message}</div>
            </div>
        `;
        
        messageDiv.innerHTML = messageHTML;
        container.appendChild(messageDiv);
         container.scrollTop = container.scrollHeight;
       }
       if(data.images_path!=null && data.images_path!="")
       {
         appendSingleImage(null, null, "otherSide", data.images_path, data.profile_img);;
       }
        
       
    }
</script>



</html>
