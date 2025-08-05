
<!DOCTYPE html>
<html lang="en">

<head>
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
    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>

</head>
    <body> 
  
    
        @include('homedesktopheader')

        <div class="container">
            <div class="profile-banner">
                <div class="cover-img-box">
                    <img src="images/home-banner.jpg" alt="img" />
                    <div class="update-img-btn">
                        <i class="fa fa-camera" aria-hidden="true"></i>
                        <input type="file" class="upload-item-input" accept="image/png, image/jpg, image/gif, image/jpeg" />
                    </div>
                </div>
                <div class="profile-banner-content">
                    <div class="content-header">
                        <div class="inner1">
                            <div class="profile-img-and-info-box">
                                <div class="profile-img-box">
                                    <img src="images/join-school-image4.png" alt="img" />
                                    <div class="update-img-btn">
                                        <i class="fa fa-camera" aria-hidden="true"></i>
                                        <input type="file" class="upload-item-input" accept="image/png, image/jpg, image/gif, image/jpeg" />
                                    </div>
                                </div>
                                <div class="user-name-box">
                                    <h3 class="user-name mb-0">Rana Umair</h3>
                                    <div class="text-mini">1.5K Followers | 1K Following</div>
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
                                        <img src="ProfileImages/Images/334indtest.png" alt="" width="70" height="70" style="border-radius: 50%;">
                                    </div>
                                    <div class="editor-box">
                                        <input type="text" id="messagepost" class="form-control" placeholder="Write your thoughts" data-bs-toggle="modal" data-bs-target="#exampleModal1">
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
                                    <div class="single-post mb-3">
                                        <div class="profile-avatar-box p-0 border-0">
                                            <div class="img-box">
                                                <img class="user-img" src="ProfileImages/Images/334indtest.png" alt="img">
                                            </div>
                                            <div class="user-info-box">
                                                <h4 class="fw-bold mb-1">Rana Umair</h4>
                                                <p class="mb-0 text-mini">Time: 2024-03-04 23_30_37</p>
                                            </div>
                                        </div>
                                        <div class="post-bottom-content">
                                            <div class="post-description">
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis atque necessitatibus, harum quisquam repellendus consequuntur minus dolores inventore dignissimos culpa quo dolorum facilis quibusdam corporis nisi fugiat modi dicta reprehenderit quis sint unde quae soluta. Consectetur velit porro eaque pariatur quaerat perspiciatis, fugiat hic iure corrupti facilis incidunt ea inventore?</p>
                                            </div>
                                            <div class="post-image-box post-image-box2" data-bs-toggle="modal" data-bs-target="#post-images-modal2">
                                                <div>
                                                    <img src="PostImages/indtest@wf.com/2024-03-04 23_30_37/0.jpg" alt="post-img">
                                                </div>
                                                <div>
                                                    <img src="PostImages/indtest@wf.com/2024-03-04 23_30_37/1.png" alt="post-img">
                                                </div>
                                            </div>
                                            <!-- post images modal for 2 images -->
                                            <div class="modal fade" id="post-images-modal2" tabindex="-1" aria-labelledby="post-images-modalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg ui-draggable ui-draggable-handle">
                                                    <div class="modal-content bg-dark ui-resizable">
                                                        <div class="modal-header border-0 pb-0">
                                                            <button type="button" style="filter: contrast(0);" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div id="post-images-carousel2" data-interval="false" class="carousel slide pointer-event" data-bs-ride="carousel">
                                                                <div class="carousel-inner" style="text-align:center;">
                                                                    <div class="carousel-item active">
                                                                        <img src="PostImages/indtest@wf.com/2024-03-04 23_30_37/0.jpg" alt="post-img">
                                                                    </div>
                                                                    <div class="carousel-item ">
                                                                        <img src="PostImages/indtest@wf.com/2024-03-04 23_30_37/1.png" alt="post-img">
                                                                    </div>


                                                                </div>
                                                                <button class="carousel-control-prev" type="button" data-bs-target="#post-images-carousel2" data-bs-slide="prev">
                                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Previous</span>
                                                                </button>
                                                                <button class="carousel-control-next" type="button" data-bs-target="#post-images-carousel2" data-bs-slide="next">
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
                                    <div class="single-post mb-3">
                                        <div class="profile-avatar-box p-0 border-0">
                                            <div class="img-box">
                                                <img class="user-img" src="ProfileImages/Images/334indtest.png" alt="img">
                                            </div>
                                            <div class="user-info-box">
                                                <h4 class="fw-bold mb-1">Rana Umair</h4>
                                                <p class="mb-0 text-mini">Time: 2024-03-04 23_30_37</p>
                                            </div>
                                        </div>
                                        <div class="post-bottom-content">
                                            <div class="post-description">
                                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis atque necessitatibus, harum quisquam repellendus consequuntur minus dolores inventore dignissimos culpa quo dolorum facilis quibusdam corporis nisi fugiat modi dicta reprehenderit quis sint unde quae soluta. Consectetur velit porro eaque pariatur quaerat perspiciatis, fugiat hic iure corrupti facilis incidunt ea inventore?</p>
                                            </div>
                                            <div class="post-image-box post-image-box2" data-bs-toggle="modal" data-bs-target="#post-images-modal2">
                                                <div>
                                                    <img src="PostImages/indtest@wf.com/2024-03-04 23_30_37/0.jpg" alt="post-img">
                                                </div>
                                                <div>
                                                    <img src="PostImages/indtest@wf.com/2024-03-04 23_30_37/1.png" alt="post-img">
                                                </div>
                                            </div>
                                            <!-- post images modal for 2 images -->
                                            <div class="modal fade" id="post-images-modal2" tabindex="-1" aria-labelledby="post-images-modalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg ui-draggable ui-draggable-handle">
                                                    <div class="modal-content bg-dark ui-resizable">
                                                        <div class="modal-header border-0 pb-0">
                                                            <button type="button" style="filter: contrast(0);" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div id="post-images-carousel2" data-interval="false" class="carousel slide pointer-event" data-bs-ride="carousel">
                                                                <div class="carousel-inner" style="text-align:center;">
                                                                    <div class="carousel-item active">
                                                                        <img src="PostImages/indtest@wf.com/2024-03-04 23_30_37/0.jpg" alt="post-img">
                                                                    </div>
                                                                    <div class="carousel-item ">
                                                                        <img src="PostImages/indtest@wf.com/2024-03-04 23_30_37/1.png" alt="post-img">
                                                                    </div>


                                                                </div>
                                                                <button class="carousel-control-prev" type="button" data-bs-target="#post-images-carousel2" data-bs-slide="prev">
                                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                                    <span class="visually-hidden">Previous</span>
                                                                </button>
                                                                <button class="carousel-control-next" type="button" data-bs-target="#post-images-carousel2" data-bs-slide="next">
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
                                                    <a data-bs-toggle="collapse" class="text-decoration-none cursor-pointer text-secondary" data-bs-target="#comm1">Comments</a>
                                                </div>
                                            </div>
                                            <div class="post-commnets-area">
                                                <div class="collapse" id="comm1">
                                                    <span class="d-block text-mini mb-2"><b>Comments:</b></span>
                                                    <div class="commnet-writing-area">
                                                        <div class="inner1">
                                                            <input type="text" class="form-control" id="commentsBox2024-03-04 23:30:37" placeholder="add comments here">
                                                        </div>
                                                        <div class="inner2">
                                                            <button class="wf-btn wf-btn-secondary" type="button" onclick="addComments('2024-03-04 23:30:37');">Post</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="inner3 d-lg-block d-none">
                                <div class="white-box mb-3">
                                    <h6 class="mb-3 fw-bold">Suggestions</h6>
                                    <div class="profile-avatar-box align-items-start mb-2">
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
                                    <div class="profile-avatar-box align-items-start mb-2">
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
                                    <div class="profile-avatar-box align-items-start mb-2">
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
                                    <div class="profile-avatar-box align-items-start mb-2">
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
                                    <div class="profile-avatar-box align-items-start mb-2">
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
                                    <div class="profile-avatar-box align-items-start mb-2">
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
                                    <div class="profile-avatar-box align-items-start mb-2">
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
                                    <div class="profile-avatar-box align-items-start mb-2">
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
                                    <div class="profile-avatar-box align-items-start mb-2">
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
                                                <iframe src="https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf" style="width: 100%;height: auto%;border: none;"></iframe>
                                                    
                                                </div>
                                            </div>    
                                        </div>
                                    </div>

                                    <h6 class="fw-bold mb-3">Education</h6>
                                    <div class="mb-4">
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Diploma: <span class="text-grey text-mini">Frontend Development</span></div>
                                        </div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-university" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Institute: <span class="text-grey text-mini">Ibex Web & Graphics Institute</span></div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between gap-2 text-mini">
                                            <div>2015 to 2016</div>
                                            <div><a href="#" class="text-secondary no-decoration"><i class="fa fa-pencil" aria-hidden="true"></i></a></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Diploma: <span class="text-grey text-mini">Frontend Development</span></div>
                                        </div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-university" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box">Institute: <span class="text-grey text-mini">Laam Technology College</span></div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between gap-2 text-mini">
                                            <div>2016 to 2017</div>
                                            <div><a href="#" class="text-secondary no-decoration"><i class="fa fa-pencil" aria-hidden="true"></i></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="white-box mb-3">
                                    <h6 class="fw-bold mb-3">Work Experience</h6>
                                    <div class="mb-4">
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
                                            <div class="text-box">Institute: <span class="text-grey text-mini">Sysetms. The Tech Experts</span></div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-between gap-2 text-mini">
                                            <div>2017 to 2018</div>
                                            <div><a href="#" class="text-secondary no-decoration"><i class="fa fa-pencil" aria-hidden="true"></i></a></div>
                                        </div>
                                    </div>
                                    <div>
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
                                    </div>
                                </div>
                            </div>
                            <div class="inner2">
                                <div class="white-box mb-3">
                                    <h4 class="mb-3">About</h4>
                                    <div>As a frontend developer, I am adept at crafting captivating user interfaces using HTML, CSS, and JavaScript. With a keen eye for design and a passion for seamless user experiences, I strive to create visually stunning and intuitive digital solutions.</div>
                                </div>
                                <div class="white-box mb-3">
                                    <div class="mb-4">
                                        <h6 class="fw-bold mb-3">Overview</h6>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-envelope" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box text-secondary">Email: <span class="text-primary">info@example.com</span></div>
                                        </div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-phone" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box text-secondary">Phone: <span class="text-primary">+00 123 456 789</span></div>
                                        </div>
                                        <div class="icon-bar pb-2 mb-2 border-bottom">
                                            <div class="icon-box text-secondary">
                                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                            </div>
                                            <div class="text-box text-secondary">Address: <span class="text-primary">123 Front St, Code City, Webland, 12345</span></div>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-3">Social Connections</h6>
                                        <ul class="social-icons-list d-block mb-3">
                                            <li class="mb-2">
                                                <a href="www.facebook.com" class="me-2"><i class="footer-social-icon fa fa-facebook"></i></i></a>
                                                <a href="www.facebook.com" class="text-primary no-decoration">www.facebook.com</a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="www.twitter.com" class="me-2"><i class="footer-social-icon fa fa-twitter"></i></i></a>
                                                <a href="www.twitter.com" class="text-primary no-decoration">www.twitter.com</a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="www.google.com" class="me-2"><i class="footer-social-icon fa fa-google"></i></i></a>
                                                <a href="www.google.com" class="text-primary no-decoration">www.google.com</a>
                                            </li>
                                            <li class="mb-2">
                                                <a href="www.linkedin.com" class="me-2"><i class="footer-social-icon fa fa-linkedin"></i></i></a>
                                                <a href="www.linkedin.com" class="text-primary no-decoration">www.linkedin.com</a>
                                            </li>
                                        </ul>
                                        <div class="text-md-end"><a href="#" class="wf-btn wf-btn-primary text-mini"><i class="fa fa-plus" aria-hidden="true"></i> Add Social Link</a></div>
                                    </div>
                                </div>
                                <div class="white-box">
                                    <div>As a frontend developer, I am adept at crafting captivating user interfaces using HTML, CSS, and JavaScript. With a keen eye for design and a passion for seamless user experiences, I strive to create visually stunning and intuitive digital solutions.</div>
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
                                            <button class="nav-link active" id="myFollowers-tab" data-bs-toggle="tab" data-bs-target="#myFollowers" type="button" role="tab" aria-controls="myFollowers" aria-selected="true">Followers<span class="text-mini ms-2 p-1 px-2 rounded-large bg-primary text-white fw-bold">100+</span></button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="myFollowings-tab" data-bs-toggle="tab" data-bs-target="#myFollowings" type="button" role="tab" aria-controls="myFollowings" aria-selected="false">Following<span class="text-mini ms-2 p-1 px-2 rounded-large bg-primary text-white fw-bold">2.9k</span></button>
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
                                        
                                        <!-- <div class="col-md-6 col-xl-4 col-xxl-3">
                                            <div class="profile-avatar-box mb-0">
                                                <div class="img-box">
                                                    <img class="user-img" src="images/join-school-image4.png" alt="" name="profile_img" id="profile_img" style="border-radius: 50%;">
                                                </div>
                                                <div class="user-info-box">
                                                    <h6 class="fw-bold text-capitalize">
                                                        <a class="text-primary no-decoration d-block mb-1 cursor-pointer">React Javascript</a>
                                                        <div class="text-mini">Level 1</div>
                                                    </h6>
                                                    <p class="text-mini mb-2">Status <span class="text-mini text-success">Completed</span></p>
                                                    <div class="d-flex flex-wrap gap-2">
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini"><span class="me-2"><i class="fa fa-play" aria-hidden="true"></i></span>Play</a>
                                                        <a href="#" class="no-decoration text-white bg-primary rounded py-1 px-2 text-mini">Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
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

    </body>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script type="text/javascript" src="js//url.js"></script>

</html>