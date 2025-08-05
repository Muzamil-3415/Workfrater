
<!DOCTYPE html>
<html lang="en">

@include('bootstrapheader')
    <body> 
  
    
        @include('homedesktopheader')

        <div class="container">
            <div class="profile-banner">
                <div class="cover-img-box">
                    <img src="images/home-banner.jpg" alt="img" />
                    <div class="update-img-btn" data-bs-toggle="modal"
                                        data-bs-target="#uploadcoverphots">
                        <i class="fa fa-camera" aria-hidden="true"></i>
                     
                    </div>
                </div>
                <div class="profile-banner-content">
                    <div class="content-header">
                        <div class="inner1">
                            <div class="profile-img-and-info-box">
                                <div class="profile-img-box">

                                    <img src="ProfileImages\Images\{{$userProfileData['profile_picture']}}" alt="img" />
                                    <div class="update-img-btn" data-bs-toggle="modal"
                                        data-bs-target="#uploadiconpanel">
                                        <i class="fa fa-camera" aria-hidden="true"></i>
          
                                    </div>
                                </div>
                                <div class="user-name-box">
                                    <h3 class="user-name mb-0"><?php  echo $userProfileData['first_name'].' '. $userProfileData['second_name'] ; ?></h3>
                                    <div class="text-mini">{{$followerCount}} Followers | {{$followingCount}} Following</div>
                                </div>
                            </div>
                        </div>
                        <div class="inner2">
                            <a href="#" class="wf-btn wf-btn-outline-primary min-w-unset text-mini">Follow</a>
                            <a href="#" class="wf-btn wf-btn-primary min-w-unset"><i class="fa fa-commenting" aria-hidden="true"></i></a>
                            <a href="#" class="wf-btn wf-btn-primary min-w-unset"><i class="fa fa-video-camera" aria-hidden="true"></i></a>
                            <a href="#" class="wf-btn wf-btn-primary min-w-unset"><i class="fa fa-ellipsis-v" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="content-footer">
                        <ul class="nav nav-tabs wf-nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="posts-tab" data-bs-toggle="tab" data-bs-target="#posts" type="button" role="tab" aria-controls="posts" aria-selected="true">Posts</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="about-tab" data-bs-toggle="tab" data-bs-target="#about" type="button" role="tab" aria-controls="about" aria-selected="false">About</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="followers-tab" data-bs-toggle="tab" data-bs-target="#followers" type="button" role="tab" aria-controls="followers" aria-selected="false">Followers</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="exams-tab" data-bs-toggle="tab" data-bs-target="#exams" type="button" role="tab" aria-controls="exams" aria-selected="false">Exams</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="interviews-tab" data-bs-toggle="tab" data-bs-target="#interviews" type="button" role="tab" aria-controls="interviews" aria-selected="false">Interviews</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="posts" role="tabpanel" aria-labelledby="posts-tab">
                    <div class="px-lg-5 pt-5 py-lg-5">
                        <div class="commnader-grid">
                            <div class="inner2">
                                <div class="post-creater-block">
                                    <div class="user-img-box">
                                        <img src="ProfileImages\Images\{{$userProfileData['profile_picture']}}" alt="" width="70" height="70" style="border-radius: 50%;">
                                    </div>
                                    <div class="editor-box">
                                        <input type="text" id="messagepost" class="form-control" placeholder="Write your thoughts" data-bs-toggle="modal" data-bs-target="#addPostModel">
                                        <div class="row gx-2">
                                            <div class="col-3 col-sm-4 editor-box-action-col">
                                                <img src="logos/imgicon.png" class="me-1" height="18" alt="img" />
                                                <label style="font-size:12px;">
                                                    Photo/video</label>
                                            </div>
                                            <div class="col-4 col-sm-4 editor-box-action-col">
                                                <img src="logos/person.png" class="me-1" height="18" alt="img" />
                                                <label style="font-size:12px">
                                                    Tag friends</label>
                                            </div>
                                            <div class="col-5 col-sm-4 editor-box-action-col">
                                                <img src="logos/smilly.png" class="me-1" height="18" alt="img" />
                                                <label style="font-size:12px;">
                                                    Feeling/ Activity</label>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="posts-container">                                              
                                    @foreach ($UserPostData as $userpostdata)                     
                                    <div class="single-post mb-3">
                                        <div class="profile-avatar-box p-0 border-0">
                                            <div class="img-box">
                                                <img class="user-img" src="ProfileImages\Images\{{$userProfileData['profile_picture']}}" alt="img">
                                            </div>
                                            <div class="user-info-box">
                                                <h4 class="fw-bold mb-1"><?php  echo $userProfileData['first_name'].' '. $userProfileData['second_name'] ; ?></h4>
                                                <p class="mb-0 text-mini">Time: {{$userpostdata['created_at']}}</p>
                                            </div>
                                        </div>
                                        <div class="post-bottom-content">
                                            <div class="post-description">
                                                <p>{{$userpostdata['PostText']}}</p>
                                            </div>
                                            <div class="post-image-box post-image-box2" data-bs-toggle="modal" data-bs-target="#post-images-modal2<?php echo $userpostdata['id'];?>">
                                                <?php
                                                  $path = public_path("PostImages/" . $userpostdata['email_id'] . "/" . $userpostdata['PostImgeName'] );
                                                  $files = array_slice(scandir($path), 2);
                                                  $imageArraySize = count($files);

                                                if ($imageArraySize == 1) {
                                                    $postImgeUrl = "PostImages/" . $userpostdata['email_id'] . "/" . $userpostdata['PostImgeName'] . "/" . $files[0];
                                                  ?>
                                                <div>
                                                    <img src="{{$postImgeUrl}}" alt="post-img">
                                                </div>
                                                  <?php
                                                  }else if  ($imageArraySize == 2){
                                                    $postImgeUrl1 = "PostImages/" . $userpostdata['email_id'] . "/" . $userpostdata['PostImgeName']  . "/" . $files[0];
                                                    $postImgeUrl2 = "PostImages/" . $userpostdata['email_id']. "/" . $userpostdata['PostImgeName']  . "/" . $files[1];
                                                 ?>
                                                <div>
                                                    <img src="{{$postImgeUrl1}}" alt="post-img">
                                                </div>
                                                <div>
                                                    <img src="{{$postImgeUrl2}}" alt="post-img">
                                                </div>
                                                 <?php
                                                  }else if  ($imageArraySize > 2){
                                                    
                                                    $postImge = "PostImages/" . $userpostdata['email_id'] . "/" . $userpostdata['PostImgeName']  . "/" . $files[0];
                                                    $postImgeUrl2 = "PostImages/" . $userpostdata['email_id']. "/" . $userpostdata['PostImgeName']  . "/" . $files[1];
                                                  ?>
                                                <div>
                                                    <img src="{{$postImge}}" alt="post-img">
                                                
                                                </div>
                                                <div class="img-count">+<?php echo $imageArraySize - 2; ?>   </div>
                                                <div>
                                                <img src="{{$postImgeUrl2}}" alt="post-img" >
                                                  
                                                </div>

                                                    <?php

                                                  }
                                                  ?> 

                                             
                                            </div>
                                            <!-- post images modal for 2 images -->
                                            <div class="modal fade" id="post-images-modal2<?php echo $userpostdata['id'];?>" tabindex="-1" aria-labelledby="post-images-modalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg ui-draggable ui-draggable-handle">
                                                    <div class="modal-content bg-dark ui-resizable">
                                                        <div class="modal-header border-0 pb-0">
                                                            <button type="button" style="filter: contrast(0);" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div id="post-images-carousel2<?php echo $userpostdata['id'];?>" data-interval="false" class="carousel slide pointer-event" data-bs-ride="carousel">
                                                                <div class="carousel-inner" style="text-align:center;">
                                                                <?php    
                                                                if (empty($files) == false) {
                                                                    $imgCount=0;
                                                                    foreach ($files as $imgURL) {
                                                                    $postImgeUrl = "PostImages/" .$userpostdata['email_id'] . "/" . $userpostdata['PostImgeName'] . "/" . $imgURL;
                                                                if($imgCount==0){
                                                                    $imgCount=$imgCount+1;
                                                                    ?>
                                                                <div class="carousel-item active">
                                                                        <img src="{{$postImgeUrl}}" alt="post-img">
                                                                </div>
                                                                    <?php
                                                                }else{
                                                                    ?>
                                                                <div class="carousel-item">
                                                                        <img src="{{$postImgeUrl}}" alt="post-img">
                                                                </div>
                                                                    <?php

                                                                }
                                                                ?>
                                                                                                                                                                        
                                                                 <?php
                                                                    }
                                                                }
                                                                 ?>


                                                                </div>
                                                                <button class="carousel-control-prev" type="button" data-bs-target="#post-images-carousel2<?php echo $userpostdata['id'];?>" data-bs-slide="prev">
                                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Previous</span>
                                                                </button>
                                                                <button class="carousel-control-next" type="button" data-bs-target="#post-images-carousel2<?php echo $userpostdata['id'];?>" data-bs-slide="next">
                                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Next</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    <div class="ui-resizable-handle ui-resizable-e" style="z-index: 90;"></div><div class="ui-resizable-handle ui-resizable-s" style="z-index: 90;"></div><div class="ui-resizable-handle ui-resizable-se ui-icon ui-icon-gripsmall-diagonal-se" style="z-index: 90;"></div></div>
                                                </div>
                                            </div>
                                            <!-- post images modal end -->

                                            <div class="post-actions">
                                                <div class="post-like-action">
                                                    <span class="cursor-pointer"><i class="fa fa-thumbs-o-up" data-bs-toggle="tooltip" title="Like" aria-hidden="true"></i></span>
                                                    <span class="ms-2 text-mini">0</span>
                                                </div>
                                                <div class="post-comments-action ms-auto text-mini">
                                                    <a class="text-decoration-none cursor-pointer text-secondary" data-bs-toggle="modal" data-bs-target="#exampleModal">Comments</a>
                                                </div>
                                            </div>

                                            <!-- comments modal -->
                                            

                                            <!-- Modal -->
                                            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Comments</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="all-comments">
                                                            <div class="single-commnet">
                                                                <div class="user-img">
                                                                    <img src="ProfileImages/Images/334indtest.png" class="img-circle">
                                                                </div>
                                                                <div class="commnets-content">
                                                                    <div class="commnet-content-header">
                                                                        <div class="user-name">Rana Umair </div>
                                                                        <div class="comment-date">2024-03-18 00:27:00</div>
                                                                    </div>
                                                                    <div class="commnet-text">Lorem ipsum dolor sit amet.</div>
                                                                </div>
                                                            </div>
                                                            <div class="single-commnet">
                                                                <div class="user-img">
                                                                    <img src="ProfileImages/Images/334indtest.png" class="img-circle">
                                                                </div>
                                                                <div class="commnets-content">
                                                                    <div class="commnet-content-header">
                                                                        <div class="user-name">Rana Umair </div>
                                                                        <div class="comment-date">2024-03-18 00:27:00</div>
                                                                    </div>
                                                                    <div class="commnet-text">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Id, laborum.</div>
                                                                </div>
                                                            </div>
                                                            <div class="single-commnet">
                                                                <div class="user-img">
                                                                    <img src="ProfileImages/Images/334indtest.png" class="img-circle">
                                                                </div>
                                                                <div class="commnets-content">
                                                                    <div class="commnet-content-header">
                                                                        <div class="user-name">Rana Umair </div>
                                                                        <div class="comment-date">2024-03-18 00:27:00</div>
                                                                    </div>
                                                                    <div class="commnet-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sequi quae consequatur tempore libero officiis! Dolor neque beatae dolorem dicta explicabo?</div>
                                                                </div>
                                                            </div>
                                                            <div class="single-commnet">
                                                                <div class="user-img">
                                                                    <img src="ProfileImages/Images/334indtest.png" class="img-circle">
                                                                </div>
                                                                <div class="commnets-content">
                                                                    <div class="commnet-content-header">
                                                                        <div class="user-name">Rana Umair </div>
                                                                        <div class="comment-date">2024-03-18 00:27:00</div>
                                                                    </div>
                                                                    <div class="commnet-text">Lorem</div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <div class="commnet-writing-area m-0 w-100">
                                                            <div class="inner1">
                                                                <input type="text" class="form-control" placeholder="Write comment">
                                                            </div>
                                                            <div class="inner2">
                                                                <button class="wf-btn wf-btn-primary" type="button">Post</button>
                                                            </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    @endforeach
                                    {{$UserPostData->links()}}
                                </div>
                               
                            </div>
                            <div class="inner3 d-lg-block d-none">
                                <div class="white-box mb-3">
                                    <h6 class="mb-3 fw-bold">Suggestions</h6>
                                   <?php                                 
                                    foreach ($SuggestionsData as $dataArray) { 
                                     ?>
                                    <div class="profile-avatar-box align-items-start mb-2">
                                        <div class="img-box">
                                            <img class="user-img" src="ProfileImages/Images/<?php echo $dataArray['ProfilePic'];?>" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                        </div>
                                        <div class="user-info-box">
                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer"><?php echo $dataArray['FullName'];?></a>
                                                <div class="text-mini"><?php echo $dataArray['AccountType'];?> (<span id="countFollowaamir@gmail.com"><?php echo $dataArray['FollowCount'];?> </span>Followers)</div>
                                            </h6>
                                            <p class="mb-0 text-mini"><?php echo $dataArray['CityCountry'];?></p>
                                            <p class="mb-0 text-mini text-start">
                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                            </p>
                                            <p class="mb-0 text-mini text-end">
                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Follow</a>
                                            </p>
                                        </div>
                                    </div>
                                    <?php
                                      }
                                    ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="about" role="tabpanel" aria-labelledby="about-tab">
                    <div class="px-lg-5 pt-5 py-lg-5">
                        <div class="commnader-grid">
                            <div class="inner1">
                                <div class="white-box mb-3">
                                    <a href="#" class="wf-btn wf-btn-primary w-100 mb-4" data-bs-toggle="modal" data-bs-target="#cvModal">CV</a>
                                    
                                    <!-- Modal -->
                                    <div class="modal fade" id="cvModal" tabindex="-1" aria-labelledby="cvModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="cvModalLabel">Rana Umair's CV</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                <iframe src="https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf" style="width: 100%; height: auto;border: none;"></iframe>
                                                    
                                                </div>
                                            </div>    
                                        </div>
                                    </div>

                                    <h6 class="fw-bold mb-3">Education</h6>

                                    @if(isset($diplomaEdu) && count($diplomaEdu) > 0)
                                    @foreach($diplomaEdu as $userDiplomaEdu)
                                    @if(strlen($userDiplomaEdu['diploma_name']) > 0)                    
                                    <div class="mb-4">
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Diploma: <span class="text-grey text-mini"> {{ $userDiplomaEdu['diploma_name'] }} </span></div>
                                        </div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-university" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Institute: <span class="text-grey text-mini">{{ $userDiplomaEdu['Institution_name'] }}</span></div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between gap-2 text-mini">
                                            <div>{{ $userDiplomaEdu['from_year'] }} to {{ $userDiplomaEdu['to_year'] }}</div>
                                            <div><a href="#" class="text-secondary no-decoration"><i class="fa fa-pencil" aria-hidden="true"></i></a></div>
                                        </div>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif
  
                                </div>
                                <div class="white-box mb-3">
                                    <h6 class="fw-bold mb-3">Work Experience</h6>
                                   
                                    @if(isset($workingExp) && count($workingExp) > 0)
                                    @foreach($workingExp as $userWorkingExp)
                                    @if(strlen($userWorkingExp['company']) > 0) 
                                    <div class="mb-4">
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-briefcase" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Job Title: <span class="text-grey text-mini">{{ $userWorkingExp['job_title'] }}</span></div>
                                        </div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-building" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Institute: <span class="text-grey text-mini">{{ $userWorkingExp['company'] }}</span></div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between gap-2 text-mini">
                                            <div>{{ $userWorkingExp['from_year'] }} to {{ $userWorkingExp['to_year'] }}</div>
                                            <div><a href="#" class="text-secondary no-decoration"><i class="fa fa-pencil" aria-hidden="true"></i></a></div>
                                        </div>
                                    </div>
                                    @endif
                                    @endforeach
                                    @endif
                                    <!-- <div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-briefcase" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Job Title: <span class="text-grey text-mini">Backend Development</span></div>
                                        </div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-building" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Institute: <span class="text-grey text-mini">Abekas | Lahore</span></div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between gap-2 text-mini">
                                            <div>2018 to current</div>
                                            <div><a href="#" class="text-secondary no-decoration"><i class="fa fa-pencil" aria-hidden="true"></i></a></div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>
                            <div class="inner2">
                                <div class="white-box mb-3">
                                    <h4 class="mb-3">About</h4>
                                    @if(isset($userProfileData['about_us']))
                                    <div>{{$userProfileData['about_us']}}</div>
                                    @endif
                                </div>
                                <div class="white-box mb-3">
                                    <div class="mb-4">
                                        <h6 class="fw-bold mb-3">Overview</h6>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-envelope" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box text-secondary">Email: <span class="text-primary">{{$userProfileData['email_id']}}</span></div>
                                        </div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-phone" aria-hidden="true"></i>
                                            </div>

                                            <div class="text-box text-secondary">Phone: <span class="text-primary">{{$userProfileData['phone_number']}}</span></div>
                                        </div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box text-secondary">Address: <span class="text-primary">{{$userProfileData['full_address']}}</span></div>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-3">Social Connections</h6>
                                        <ul class="social-icons-list d-block mb-3">
                                            <li class="mb-2">
                                                <a href="{{$facebook}}" class="me-2"><i class="footer-social-icon fa fa-facebook"></i></i></a>
                                                <a href="{{$facebook}}" class="text-primary no-decoration">{{$facebook}}</a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="{{$twiter}}" class="me-2"><i class="footer-social-icon fa fa-twitter"></i></i></a>
                                                <a href="{{$twiter}}" class="text-primary no-decoration">{{$twiter}}</a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="{{$linkedin}}" class="me-2"><i class="footer-social-icon fa fa-linkedin"></i></i></a>
                                                <a href="{{$linkedin}}" class="text-primary no-decoration">{{$linkedin}}</a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="{{$Instagram}}" class="me-2"><i class="footer-social-icon fa fa-instagram"></i></i></a>
                                                <a href="{{$Instagram}}" class="text-primary no-decoration">{{$Instagram}}</a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="{{$youtube}}" class="me-2"><i class="footer-social-icon fa fa-youtube"></i></i></a>
                                                <a href="{{$youtube}}" class="text-primary no-decoration">{{$youtube}}</a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="{{$githubube}}" class="me-2"><i class="footer-social-icon fa fa-github"></i></i></a>
                                                <a href="{{$githubube}}" class="text-primary no-decoration">{{$githubube}}</a>
                                            </li>
                                        </ul>
                                        <div class="text-md-end"><a href="#" class="wf-btn wf-btn-primary text-mini" data-bs-toggle="modal" data-bs-target="#addSocialLinksModel"><i class="fa fa-plus" aria-hidden="true"></i> Add Social Link</a></div>
                                    </div>
                                </div>
                         
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="followers" role="tabpanel" aria-labelledby="followers-tab">
                    <div class="px-lg-5 pt-5 py-lg-5">
                        <div class="commnader-grid">
                            <div class="inner2">
                                <div class="white-box">
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="myFollowers-tab" data-bs-toggle="tab" data-bs-target="#myFollowers" type="button" role="tab" aria-controls="myFollowers" aria-selected="true">Followers<span class="text-mini ms-2 p-1 px-2 rounded-large bg-primary text-white fw-bold">{{$followerCount}}</span></button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="myFollowings-tab" data-bs-toggle="tab" data-bs-target="#myFollowings" type="button" role="tab" aria-controls="myFollowings" aria-selected="false">Following<span class="text-mini ms-2 p-1 px-2 rounded-large bg-primary text-white fw-bold">{{$followingCount}}</span></button>
                                        </li>
                                    </ul>
                                    <div class="tab-content pt-3" id="myTabContent">
                                        <div class="tab-pane fade show active" id="myFollowers" role="tabpanel" aria-labelledby="myFollowers-tab">
                                            <div class="row gx-md-3 gy-3">
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Follow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Follow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Follow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Follow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Follow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-lg-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Follow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-5">
                                                <nav aria-label="Page navigation example">
                                                    <ul class="pagination wf-pagination w-fit-content mx-auto">
                                                        <li class="page-item">
                                                        <a class="page-link" href="#" aria-label="Previous">
                                                            <span aria-hidden="true">&laquo;</span>
                                                        </a>
                                                        </li>
                                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                        <li class="page-item">
                                                        <a class="page-link" href="#" aria-label="Next">
                                                            <span aria-hidden="true">&raquo;</span>
                                                        </a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="myFollowings" role="tabpanel" aria-labelledby="myFollowings-tab">
                                            <div class="row gx-md-3 gy-3">
                                                <div class="col-md-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Unfollow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Unfollow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Unfollow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Unfollow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Unfollow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="profile-avatar-box align-items-start mb-0">
                                                        <div class="img-box">
                                                            <img class="user-img" src="ProfileImages/Images/882aamir.jpg" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                        </div>
                                                        <div class="user-info-box">
                                                            <h6 class="fw-bold mb-0 text-capitalize">
                                                                <a class="text-primary no-decoration d-block mb-2 cursor-pointer">Amir Khan</a>
                                                                <div class="text-mini">Ind (<span id="countFollowaamir@gmail.com">8 </span>Followers)</div>
                                                            </h6>
                                                            <p class="mb-0 text-mini">kolkota,USA</p>
                                                            <p class="mb-0 text-mini text-start">
                                                                <a class="text-success no-decoration fw-bold" href="javascript:void(0);" style="color:blue">Start Chat</a>
                                                            </p>
                                                            <p class="mb-0 text-mini text-end">
                                                                <a class="text-secondary no-decoration fw-bold" href="javascript:void(0);">Unfollow</a>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-5">
                                                <nav aria-label="Page navigation example">
                                                    <ul class="pagination wf-pagination w-fit-content mx-auto">
                                                        <li class="page-item">
                                                        <a class="page-link" href="#" aria-label="Previous">
                                                            <span aria-hidden="true">&laquo;</span>
                                                        </a>
                                                        </li>
                                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                        <li class="page-item">
                                                        <a class="page-link" href="#" aria-label="Next">
                                                            <span aria-hidden="true">&raquo;</span>
                                                        </a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="exams" role="tabpanel" aria-labelledby="exams-tab">
                    <div class="px-lg-5 pt-5 py-lg-5">
                        <div class="commnader-grid">
                            <div class="inner2">
                                <div class="white-box">
                                    <div class="row gy-4">
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <div class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="box-rounded-50px mb-2">
                                                        <img src="ProfileImages/Images/khawaja.jpg" alt="img" />
                                                    </div>
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>React Javascript</b></div>
                                                    </div>
                                                    <div class="row gy-1 py-2 my-2 border-top border-bottom text-mini">
                                                        <div class="col-6">Level 1</div>
                                                        <div class="col-6 text-end">Status <span class="text-mini text-success">Completed</span></div>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini"><span class="me-2"><i class="fa fa-play" aria-hidden="true"></i></span>Play</a>
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <div class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="box-rounded-50px mb-2">
                                                        <img src="ProfileImages/Images/khawaja.jpg" alt="img" />
                                                    </div>
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>React Javascript</b></div>
                                                    </div>
                                                    <div class="row gy-1 py-2 my-2 border-top border-bottom text-mini">
                                                        <div class="col-6">Level 1</div>
                                                        <div class="col-6 text-end">Status <span class="text-mini text-success">Completed</span></div>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini"><span class="me-2"><i class="fa fa-play" aria-hidden="true"></i></span>Play</a>
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <div class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="box-rounded-50px mb-2">
                                                        <img src="ProfileImages/Images/khawaja.jpg" alt="img" />
                                                    </div>
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>React Javascript</b></div>
                                                    </div>
                                                    <div class="row gy-1 py-2 my-2 border-top border-bottom text-mini">
                                                        <div class="col-6">Level 1</div>
                                                        <div class="col-6 text-end">Status <span class="text-mini text-success">Completed</span></div>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini"><span class="me-2"><i class="fa fa-play" aria-hidden="true"></i></span>Play</a>
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <div class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="box-rounded-50px mb-2">
                                                        <img src="ProfileImages/Images/khawaja.jpg" alt="img" />
                                                    </div>
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>React Javascript</b></div>
                                                    </div>
                                                    <div class="row gy-1 py-2 my-2 border-top border-bottom text-mini">
                                                        <div class="col-6">Level 1</div>
                                                        <div class="col-6 text-end">Status <span class="text-mini text-success">Completed</span></div>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini"><span class="me-2"><i class="fa fa-play" aria-hidden="true"></i></span>Play</a>
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <div class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="box-rounded-50px mb-2">
                                                        <img src="ProfileImages/Images/khawaja.jpg" alt="img" />
                                                    </div>
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>React Javascript</b></div>
                                                    </div>
                                                    <div class="row gy-1 py-2 my-2 border-top border-bottom text-mini">
                                                        <div class="col-6">Level 1</div>
                                                        <div class="col-6 text-end">Status <span class="text-mini text-success">Completed</span></div>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini"><span class="me-2"><i class="fa fa-play" aria-hidden="true"></i></span>Play</a>
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <div class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="box-rounded-50px mb-2">
                                                        <img src="ProfileImages/Images/khawaja.jpg" alt="img" />
                                                    </div>
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>React Javascript</b></div>
                                                    </div>
                                                    <div class="row gy-1 py-2 my-2 border-top border-bottom text-mini">
                                                        <div class="col-6">Level 1</div>
                                                        <div class="col-6 text-end">Status <span class="text-mini text-success">Completed</span></div>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini"><span class="me-2"><i class="fa fa-play" aria-hidden="true"></i></span>Play</a>
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <div class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="box-rounded-50px mb-2">
                                                        <img src="ProfileImages/Images/khawaja.jpg" alt="img" />
                                                    </div>
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>React Javascript</b></div>
                                                    </div>
                                                    <div class="row gy-1 py-2 my-2 border-top border-bottom text-mini">
                                                        <div class="col-6">Level 1</div>
                                                        <div class="col-6 text-end">Status <span class="text-mini text-success">Completed</span></div>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini"><span class="me-2"><i class="fa fa-play" aria-hidden="true"></i></span>Play</a>
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <div class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="box-rounded-50px mb-2">
                                                        <img src="ProfileImages/Images/khawaja.jpg" alt="img" />
                                                    </div>
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>React Javascript</b></div>
                                                    </div>
                                                    <div class="row gy-1 py-2 my-2 border-top border-bottom text-mini">
                                                        <div class="col-6">Level 1</div>
                                                        <div class="col-6 text-end">Status <span class="text-mini text-success">Completed</span></div>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini"><span class="me-2"><i class="fa fa-play" aria-hidden="true"></i></span>Play</a>
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                           
                                    </div>
                                    <div class="mt-5">
                                        <nav aria-label="Page navigation example">
                                            <ul class="pagination wf-pagination w-fit-content mx-auto">
                                                <li class="page-item">
                                                <a class="page-link" href="#" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                                </li>
                                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                <li class="page-item">
                                                <a class="page-link" href="#" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="interviews" role="tabpanel" aria-labelledby="interviews-tab">
                    <div class="px-lg-5 pt-5 py-lg-5">
                        <div class="commnader-grid">
                            <div class="inner2">
                                <div class="white-box mb-3">
                                    <div class="row gy-4">
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <a href="#" class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>John Doe</b></div>
                                                        <div class="text-mini text-secondary pt-1">13-03-2014</div>
                                                    </div>
                                                    <div class="row gx-2 gy-1 py-2 my-2 border-top border-bottom">
                                                        <div class="col-5"><b>Views:</b> <span class="text-secondary text-mini">100k</span></div>
                                                        <div class="col-7 text-end"><b>Previews:</b> <span class="text-secondary text-mini">22.3k</span></div>
                                                    </div>
                                                    <div><b>Type:</b> <span class="text-secondary text-mini">Automatic interview</span></div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <a href="#" class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>John Doe</b></div>
                                                        <div class="text-mini text-secondary pt-1">13-03-2014</div>
                                                    </div>
                                                    <div class="row gx-2 gy-1 py-2 my-2 border-top border-bottom">
                                                        <div class="col-5"><b>Views:</b> <span class="text-secondary text-mini">100k</span></div>
                                                        <div class="col-7 text-end"><b>Previews:</b> <span class="text-secondary text-mini">22.3k</span></div>
                                                    </div>
                                                    <div><b>Type:</b> <span class="text-secondary text-mini">Automatic interview</span></div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <a href="#" class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>John Doe</b></div>
                                                        <div class="text-mini text-secondary pt-1">13-03-2014</div>
                                                    </div>
                                                    <div class="row gx-2 gy-1 py-2 my-2 border-top border-bottom">
                                                        <div class="col-5"><b>Views:</b> <span class="text-secondary text-mini">100k</span></div>
                                                        <div class="col-7 text-end"><b>Previews:</b> <span class="text-secondary text-mini">22.3k</span></div>
                                                    </div>
                                                    <div><b>Type:</b> <span class="text-secondary text-mini">Automatic interview</span></div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <a href="#" class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>John Doe</b></div>
                                                        <div class="text-mini text-secondary pt-1">13-03-2014</div>
                                                    </div>
                                                    <div class="row gx-2 gy-1 py-2 my-2 border-top border-bottom">
                                                        <div class="col-5"><b>Views:</b> <span class="text-secondary text-mini">100k</span></div>
                                                        <div class="col-7 text-end"><b>Previews:</b> <span class="text-secondary text-mini">22.3k</span></div>
                                                    </div>
                                                    <div><b>Type:</b> <span class="text-secondary text-mini">Automatic interview</span></div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <a href="#" class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>John Doe</b></div>
                                                        <div class="text-mini text-secondary pt-1">13-03-2014</div>
                                                    </div>
                                                    <div class="row gx-2 gy-1 py-2 my-2 border-top border-bottom">
                                                        <div class="col-5"><b>Views:</b> <span class="text-secondary text-mini">100k</span></div>
                                                        <div class="col-7 text-end"><b>Previews:</b> <span class="text-secondary text-mini">22.3k</span></div>
                                                    </div>
                                                    <div><b>Type:</b> <span class="text-secondary text-mini">Automatic interview</span></div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <a href="#" class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>John Doe</b></div>
                                                        <div class="text-mini text-secondary pt-1">13-03-2014</div>
                                                    </div>
                                                    <div class="row gx-2 gy-1 py-2 my-2 border-top border-bottom">
                                                        <div class="col-5"><b>Views:</b> <span class="text-secondary text-mini">100k</span></div>
                                                        <div class="col-7 text-end"><b>Previews:</b> <span class="text-secondary text-mini">22.3k</span></div>
                                                    </div>
                                                    <div><b>Type:</b> <span class="text-secondary text-mini">Automatic interview</span></div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <a href="#" class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>John Doe</b></div>
                                                        <div class="text-mini text-secondary pt-1">13-03-2014</div>
                                                    </div>
                                                    <div class="row gx-2 gy-1 py-2 my-2 border-top border-bottom">
                                                        <div class="col-5"><b>Views:</b> <span class="text-secondary text-mini">100k</span></div>
                                                        <div class="col-7 text-end"><b>Previews:</b> <span class="text-secondary text-mini">22.3k</span></div>
                                                    </div>
                                                    <div><b>Type:</b> <span class="text-secondary text-mini">Automatic interview</span></div>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <a href="#" class="interview-card rounded-large border d-block overflow-hidden no-decoration text-primary">
                                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/asJ1kiSF-d4?si=-vlinGQJbMgdo7Ei" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                <div class="p-3">
                                                    <div class="d-flex flex-wrap justify-content-between">
                                                        <div><b>John Doe</b></div>
                                                        <div class="text-mini text-secondary pt-1">13-03-2014</div>
                                                    </div>
                                                    <div class="row gx-2 gy-1 py-2 my-2 border-top border-bottom">
                                                        <div class="col-5"><b>Views:</b> <span class="text-secondary text-mini">100k</span></div>
                                                        <div class="col-7 text-end"><b>Previews:</b> <span class="text-secondary text-mini">22.3k</span></div>
                                                    </div>
                                                    <div><b>Type:</b> <span class="text-secondary text-mini">Automatic interview</span></div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <nav aria-label="Page navigation example">
                                            <ul class="pagination wf-pagination w-fit-content mx-auto">
                                                <li class="page-item">
                                                <a class="page-link" href="#" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                                </li>
                                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                <li class="page-item">
                                                <a class="page-link" href="#" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    <!-- Add Profile Picutre Modal..................................................... -->
    <div id="uploadiconpanel" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="mb-0">{{ getJsonLocalization('home', 'Add a new profile picture') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-5">
                        <img src="logos//logo1.png" alt="" width="100">
                    </div>
                    <div class="text-center mb-4">
                        <img src="{{ $profile_image }}" alt="img" width="100" height="100"
                            style="border-radius: 50%;" id="updateProfileImage" name="updateProfileImage" />
                    </div>
                    <form method="POST" action="{{route('UpdateProfileImageFromOldImages')}}"
                        enctype="multipart/form-data">
                        @csrf
                    <input type="hidden" id="imageName" name="imageName"></input>
                     
                    <div style="display:none; justify-content: center;" id="confirmUploadFromOld">
                        <div>
                            <button type="submit" class="wf-btn wf-btn-primary">{{ getJsonLocalization('home', 'Confirm Upload') }}</button>
                        </div>
                      
                        
                    </div><br>
                    </form>
                    <form method="POST" action="{{route('uploadUpdatedProfile') }}"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="row my-3" style="display:none;" id="confirmUpload">
                            <div class="col-sm-12 text-center"> <button type="submit"
                                    class="wf-btn wf-btn-primary">{{ getJsonLocalization('home', 'Confirm Upload') }}</button>
                            </div>
                        </div>
                        <div>
                            <input value="Upload" type="file" accept=".png,.jpg,.jpeg" class="form-control"
                                id="customFile" name="customFile" onchange="PreviewImagetOnChange();" />
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <div class="row w-100 g-0">
                        <div class="col-6"> <button type="button close" data-dismiss="modal"
                                class="wf-btn wf-btn-secondary">{{ getJsonLocalization('home', 'Cancel') }}</button>
                        </div>
                        <div class="col-6 text-end"> <button type="button" class="wf-btn wf-btn-secondary"
                                data-bs-toggle="modal"
                                data-bs-target="#previousImages">{{ getJsonLocalization('home', 'Previous Pictures') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Profile Picutre Modal..................................................... -->
    <!-- Previous Profile Pictures Modal............................................. -->
  <div id="previousImages" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" style="width:40%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="mb-0">{{ getJsonLocalization('home', 'Previous profiles pictures') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <img src="logos//logo1.png" alt="" width="100">
                    </div>
                    <div class="text-center">
                        <?php
                        foreach ($oldProfilePictures as $rowInd) {
                         ?>
                        <img src="ProfileImages/Images/<?php echo $rowInd['image_name']; ?>" alt="" width="120"
                            height="120" style="border-radius: 50%;"
                            onclick="selectOldProfileImage('<?php echo $rowInd['image_name']; ?>');">
                        <?php
                          }
                        ?>
                    </div>
                </div>  
            </div>
        </div>
    </div>
 <!-- Previous Profile Pictures Modal............................................. -->


 <!-- Add CoverPhotos Picutre Modal..................................................... -->
 <div id="uploadcoverphots" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="mb-0">{{ getJsonLocalization('home', 'Add a new profile picture') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-5">
                        <img src="logos//logo1.png" alt="" width="100">
                    </div>
                    <div class="text-center mb-4">
                        <img src="images\home-banner.jpg" alt="img" width="500" height="300"
                            id="updateCoverImage" name="updateCoverImage" />
                    </div>
                    <div class="text-danger" id="coverImageSizeMessage" style="display:none;">
                       <b> Cover Image Should be 6000x4000 Pixel In Size<b>
                    </div>
                    <form method="POST" action="{{route('UpdateProfileImageFromOldImages')}}"
                        enctype="multipart/form-data">
                        @csrf
                    <input type="hidden" id="imageName" name="imageName"></input>
                     
                    <div style="display:none; justify-content: center;" id="confirmUploadFromOld">
                        <div>
                            <button type="submit" class="wf-btn wf-btn-primary">{{ getJsonLocalization('home', 'Confirm Upload') }}</button>
                        </div>
                      
                        
                    </div><br>
                    </form>
                    <form method="POST" action="{{route('uploadUpdatedProfile') }}"
                        enctype="multipart/form-data">
                        @csrf

                       
                        <div>
                            <input value="Upload" type="file" accept=".png,.jpg,.jpeg" class="form-control"
                                id="customCoverFile" name="customCoverFile" onchange="PreviewCoverImagetOnChange();" />
                        </div>
                    
                </div>
                <div class="modal-footer">
                    <div class="row w-100 g-0">
                        <div class="col-6"> <button type="button close" data-dismiss="modal"
                                class="wf-btn wf-btn-secondary">{{ getJsonLocalization('home', 'Cancel') }}</button>
                        </div>
                        <div class="col-6 text-end"> <button type="submit" class="wf-btn wf-btn-secondary">{{ getJsonLocalization('home', 'Confirm Upload') }}</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Add CoverPhotos Picutre Modal..................................................... -->
    <!-- Previous CoverPhotos Pictures Modal............................................. -->
  <div id="previouscoverphots" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" style="width:40%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="mb-0">{{ getJsonLocalization('home', 'Previous profiles pictures') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <img src="logos//logo1.png" alt="" width="100">
                    </div>
                    <div class="text-center">
                        <?php
                        foreach ($oldProfilePictures as $rowInd) {
                         ?>
                        <img src="ProfileImages/Images/<?php echo $rowInd['image_name']; ?>" alt="" width="120"
                            height="120" style="border-radius: 50%;"
                            onclick="selectOldProfileImage('<?php echo $rowInd['image_name']; ?>');">
                        <?php
                          }
                        ?>
                    </div>
                </div>  
            </div>
        </div>
    </div>
 <!-- Previous CoverPhotos Pictures Modal............................................. -->

<!-- Write Your Post Modal......................................................... -->
    <div class="modal fade" id="addPostModel" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Create Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('UploadPost') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="profile-avatar-box">
                            <div class="img-box bg-light">
                               

                                <img class="user-img" src="ProfileImages\Images\{{$userProfileData['profile_picture']}}" id="original_profile_image"
                                    alt="user image...">
                              
                
                            </div>
                            <div class="user-info-box">
                                <h4 class="fw-bold mb-1" id="post"><?php  echo $userProfileData['first_name'].' '. $userProfileData['second_name'] ; ?></h4>
                               
                            </div>
                        </div>



                        <div class="mb-3">
                            <textarea class="form-control" id="postboxx" name="postboxx" rows="4" placeholder="write your post..."></textarea>
                            <input type="hidden" class="form-control" value="<?php  echo $userProfileData['email_id'];?>"
                                name="postEmailid" id="postEmailid">
                            <input type="hidden" class="form-control" value="<?php  echo $userProfileData['first_name'].' '. $userProfileData['second_name'] ; ?>"
                                name="fullname" id="fullname">
                        </div>

                        <div id="placehere" class="bg-lightgrey p-3 rounded text-center mb-3">
                            <div id="imgUploaderView" onclick="UploadClick();">
                                <div>
                                    <img src="logos/uploadIcon.png" class="mb-2" style="opacity:.5"
                                        alt="" width="30" id="viewImgPost" />
                                </div>
                                <div>{{ getJsonLocalization('home', "Upload Photo's") }}</div>
                            </div>
                            <div class="text-start" id="subPanelHolderImg" style="display:none;">
                                <button type="button" class="btn-close mb-2" onclick="clearImages();"></button>
                                <div id="imageAppender"
                                    class="stylish-scroll stylish-scroll-thin post-image-uploader"
                                    style="max-height:208px;
                    overflow-y: auto;">
                                </div>
                            </div>
                        </div>

                        <div class="border rounded mb-3">
                            <div class="row pb-2 px-2">
                                <div class="col-6">
                                    <label style="margin-top:10px;margin-left:4px;"
                                        onclick="UploadClick();">{{ getJsonLocalization('home', 'Add to your post') }}</label>
                                </div>
                                <div class="col-6" style="text-align: right;">
                                    <input type="file" multiple style="display:none;" id="uploadImg"
                                        name="uploadImg[]" onchange="PreviewImage();">
                                    <input type="file" multiple style="display:none;" id="uploadImg1"
                                        name="uploadImg1[]" onchange="PreviewImage();">
                                    <input type="file" multiple style="display:none;" id="uploadImg2"
                                        name="uploadImg2[]" onchange="PreviewImage();">
                                    <input type="file" multiple style="display:none;" id="uploadImg3"
                                        name="uploadImg3[]" onchange="PreviewImage();">
                                    <input type="file" multiple style="display:none;" id="uploadImg4"
                                        name="uploadImg4[]" onchange="PreviewImage();">
                                    <input type="file" multiple style="display:none;" id="uploadImg5"
                                        name="uploadImg5[]" onchange="PreviewImage();">
                                    <input type="file" multiple style="display:none;" id="uploadImg6"
                                        name="uploadImg6[]" onchange="PreviewImage();">
                                    <input type="file" multiple style="display:none;" id="uploadImg7"
                                        name="uploadImg7[]" onchange="PreviewImage();">
                                    <input type="file" multiple style="display:none;" id="uploadImg8"
                                        name="uploadImg8[]" onchange="PreviewImage();">
                                    <img src="logos/imgicon.png" alt="" width="20" height="20"
                                        style="margin-top:10px;margin-left:4px;" onclick="UploadClick();">
                                    <img src="logos/person.png" alt="" width="20" height="20"
                                        style="margin-top:10px;margin-left:4px;" onclick="UploadClick();">
                                    <img src="logos/smilly.png" alt="" width="20" height="20"
                                        style="margin-top:10px;margin-left:4px;margin-right:2px;"
                                        onclick="UploadClick();">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 p-0">
                            <button type="submit"
                                class="wf-btn wf-btn-secondary">{{ getJsonLocalization('home', 'Post') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<!-- End Write Your Post Modal......................................................... -->


<!-- Add Social Links Modal.......................................................... -->
<div id="addSocialLinksModel" class="modal fade" tabindex="-1" role="dialog"
        aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="mb-0">Social Media Links</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img src="logos//logo1.png" alt="" width="100" class="mb-4">
                    </div>
                    <div class="d-flex flex-wrap align-items-center mb-2">
                        <div><img src="logos//facebook.png" style="margin-top: 22px;" alt=""
                                width="50" height="50"></div>
                        <div class="ps-3" style="width: calc(100% - 145px);">
                            <label>Facebook</label>
                            <input id="facebookURL" type="text" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" placeholder="Enter url" value="{{$facebook}}">
                        </div>
                        <div class="ps-2"><span style="margin-top: 15px"
                                class="text-secondary cursor-pointer d-block"
                                onclick="showFacebook();"><span>{{ getJsonLocalization('home', 'Add Link') }}</span></div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center mb-2">
                        <div> <img src="logos//twiter.png" style="margin-top: 22px;" alt=""
                                width="50" height="50"></div>
                        <div class="ps-3" style="width: calc(100% - 145px);">
                            <label>Twitter</label>
                            <input id="twitterURL" type="text" class="form-control"
                                aria-describedby="emailHelp" placeholder="Enter url" value="{{$twiter}}">
                        </div>
                        <div class="ps-2"><span style="margin-top: 15px"
                                class="text-secondary cursor-pointer d-block"
                                onclick="twitter();"><span>{{ getJsonLocalization('home', 'Add Link') }}</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center mb-2">
                        <div> <img src="logos//linkdin.png" style="margin-top: 22px;" alt=""
                                width="50" height="50"></div>
                        <div class="ps-3" style="width: calc(100% - 145px);">
                            <label>Linkedin</label>
                            <input id="linkdinURL" type="text" class="form-control"
                                aria-describedby="emailHelp" placeholder="Enter url" value="{{$linkedin}}">
                        </div>
                        <div class="ps-2"><span style="margin-top: 15px"
                                class="text-secondary cursor-pointer d-block"
                                onclick="linkdin();"><span>{{ getJsonLocalization('home', 'Add Link') }}</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center mb-2">
                        <div> <img src="logos//instagram1.png" style="margin-top: 22px;" alt=""
                                width="50" height="50"></div>
                        <div class="ps-3" style="width: calc(100% - 145px);">
                            <label>Instagram</label>
                            <input id="instagramURL" type="text" class="form-control"
                                aria-describedby="emailHelp" placeholder="Enter url"  value="{{$Instagram}}">
                        </div>
                        <div class="ps-2"><span style="margin-top: 15px"
                                class="text-secondary cursor-pointer d-block"
                                onclick="instagram();"><span>{{ getJsonLocalization('home', 'Add Link') }}</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center mb-2">
                        <div> <img src="logos//youtube1.png" style="margin-top: 22px;" alt=""
                                width="50" height="50"></div>
                        <div class="ps-3" style="width: calc(100% - 145px);">
                            <label>Youtube</label>
                            <input id="youtubeURL" type="text" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" placeholder="Enter url" value="{{$youtube}}">
                        </div>
                        <div class="ps-2"><span style="margin-top: 15px"
                                class="text-secondary cursor-pointer d-block"
                                onclick="youtube();"><span>{{ getJsonLocalization('home', 'Add Link') }}</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center mb-2">
                        <div> <img src="logos//github.png" style="margin-top: 22px;" alt=""
                                width="50" height="50"></div>
                        <div class="ps-3" style="width: calc(100% - 145px);">
                            <label>Github</label>
                            <input id="githubURL" type="text" class="form-control"
                                aria-describedby="emailHelp" placeholder="Enter url" value="{{$githubube}}">
                        </div>
                        <div class="ps-2"><span style="margin-top: 15px"
                                class="text-secondary cursor-pointer d-block"
                                onclick="github();"><span>{{ getJsonLocalization('home', 'Add Link') }}</span>
                        </div>
                    </div>

              

              

                </div>
            </div>
        </div>
        
        
    </div>
<!-- End Adding Social Media Links......................................................... -->

    </body>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script type="text/javascript" src="js//url.js"></script>

</html>