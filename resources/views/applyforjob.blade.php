<?php
session_start();
// function isMobile() {
//     return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
// }

// $isMobile="false";
// if(isMobile()){
// $isMobile="true";
// header("Location: /homemob");

//  $postImgeUrl="";





// }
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
use App\Models\JobAppStatus;
use App\Models\QuestionInformation;
use App\Models\QuestionDetail;
use App\Models\JobsApplyData;
use Illuminate\Support\Facades\Session;

$collapserCounter = 0;
$email_id = Session::get('emailId');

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
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>
   <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
   <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
   <script src="js/countrypicker.js"></script>

   <script type="text/javascript" src="js/custom.js"></script>
   <script type="text/javascript" src="js//url.js"></script>
   <script>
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
</head>

<body onscroll="scrolling();">
   <?php
   if (strlen($email_id) == 0) {
   ?> @include('header') <?php
                        } else {
                           ?> @include('homedesktopheader') <?php
                                                         }
                                                            ?>
   <div class="container-fluid app-wrapper-container">
      <div class="row row-with-left-sidebar">
         <div class="col-md-3 loginPanel left-col">
            <div class="sidebar-header border-bottom">
               <div class="sidebar-logo-box">
                  <img src="logos//logo1.png" alt="">
               </div>
               <h3 class="text-center text-primary mb-3">{{ getJsonLocalization('signup', 'Job Offers') }}</h3>
            </div>
            <div class="sidebar-body stylish-scroll">
               <form method="POST" action="{{route('filterJobs')}}">
                  @csrf
                  <div class="mb-2">
                     <input type="text" class="form-control" autocomplete="off" id="job_name" name="job_name" aria-describedby="emailHelp" placeholder="job's name">
                  </div>
                  <div class="mb-2">
                     <select class="form-select" id="field" name="field">
                        <option value="">{{ getJsonLocalization('signup', 'Type') }}</option>
                        <option value="Health">{{ getJsonLocalization('signup', 'Health') }}</option>
                        <option value="Finances">{{ getJsonLocalization('signup', 'Finances') }}</option>
                        <option value="T.I programming">{{ getJsonLocalization('signup', 'T.I programming') }}</option>
                        <option value="T.I tech support">{{ getJsonLocalization('signup', 'T.I tech support') }}</option>
                        <option value="T.I data analyst">{{ getJsonLocalization('signup', 'T.I data analyst') }}</option>
                        <option value="T.i video games and 3D">{{ getJsonLocalization('signup', 'T.i video games and 3D') }}</option>
                        <option value="Engineering">{{ getJsonLocalization('signup', 'Engineering') }}</option>
                        <option value="Calling center">{{ getJsonLocalization('signup', 'Calling center') }}</option>
                        <option value="Office">{{ getJsonLocalization('signup', 'Office') }}</option>
                        <option value="Infography and design">{{ getJsonLocalization('signup', 'Infography and design') }}</option>
                        <option value="General cleaning">{{ getJsonLocalization('signup', 'General cleaning') }}</option>
                        <option value="General sales">{{ getJsonLocalization('signup', 'General sales') }}</option>
                        <option value="General warehouses">{{ getJsonLocalization('signup', 'General warehouses') }}</option>
                        <option value="Factory and industry">{{ getJsonLocalization('signup', 'Factory and industry') }}</option>
                        <option value="Marketing and sales">{{ getJsonLocalization('signup', 'Marketing and sales') }}</option>
                        <option value="Web Marketing">{{ getJsonLocalization('signup', 'Web Marketing') }}</option>
                        <option value="Recruitement">{{ getJsonLocalization('signup', 'Recruitement') }}</option>
                        <option value="stores">{{ getJsonLocalization('signup', 'stores') }}</option>
                        <option value="construction">{{ getJsonLocalization('signup', 'construction') }}</option>
                        <option value="Security guard">{{ getJsonLocalization('signup', 'Security guard') }}</option>
                        <option value="Human resources">{{ getJsonLocalization('signup', 'Human resources') }}</option>
                        <option value="Management">{{ getJsonLocalization('signup', 'Management') }}</option>
                        <option value="Science">{{ getJsonLocalization('signup', 'Science') }}</option>
                        <option value="Other">{{ getJsonLocalization('signup', 'Other') }}</option>
                     </select>
                  </div>
                  <div class="mb-2">
                     <select class="form-select" id="country_name" name="country_name">
                        <option value="">{{ getJsonLocalization('signup', 'Country') }}</option>
                        <option value="USA">{{ getJsonLocalization('signup', 'USA') }}</option>
                        <option value="CANADA">{{ getJsonLocalization('signup', 'Canada') }}</option>
                     </select>
                  </div>
                  <div class="mb-2">
                     <input type="text" class="form-control" autocomplete="off" id="city_name" name="city_name" aria-describedby="emailHelp" placeholder="City Name">
                  </div>
                  <div class="mb-2">
                     <select class="form-select" id="schedule" name="schedule">
                        <option value="">{{ getJsonLocalization('signup', 'Select Schedule') }}</option>
                        <option value="Full-time">{{ getJsonLocalization('signup', 'Full-time') }}</option>
                        <option value="Part-time">{{ getJsonLocalization('signup', 'Part-time') }}</option>
                        <option value="On-call">{{ getJsonLocalization('signup', 'On-call') }}</option>
                     </select>
                  </div>
                  <div class="mb-2">
                     <select class="form-select" id="mode" name="mode">
                        <option value="">{{ getJsonLocalization('signup', 'Select Mode') }}</option>
                        <option value="On-site">{{ getJsonLocalization('signup', 'On-site') }}</option>
                        <option value="Hybrid">{{ getJsonLocalization('signup', 'Hybrid') }}</option>
                        <option value="Home">{{ getJsonLocalization('signup', 'Home') }}</option>
                     </select>
                  </div>
                  <div class="mb-2">
                     <select class="form-select" id="duration" name="duration">
                        <option value="">{{ getJsonLocalization('signup', 'Select Duration') }}</option>
                        <option value="Permanent">{{ getJsonLocalization('signup', 'Permanent') }}</option>
                        <option value="temporary">{{ getJsonLocalization('signup', 'temporary') }}</option>
                     </select>
                  </div>
                  <div class="mb-2">
                     <select class="form-select" id="oldday" name="oldday">
                        <option value="">{{ getJsonLocalization('signup', 'Posted Date') }}</option>
                        <option value="Today">{{ getJsonLocalization('signup', 'Today') }}</option>
                        <option value="The past 7 days">{{ getJsonLocalization('signup', 'The past 7 days') }}</option>
                        <option value="The past 14 days">{{ getJsonLocalization('signup', 'The past 14 days') }}</option>
                        <option value="The past months">{{ getJsonLocalization('signup', 'The past months') }}</option>
                        <option value="More than 30 days">{{ getJsonLocalization('signup', 'More than 30 days') }}</option>
                     </select>
                  </div>
                  <div>
                     <button type="submit" class="wf-btn wf-btn-secondary w-100">{{ getJsonLocalization('signup', 'update') }}</button>
                  </div>
               </form>
            </div>
         </div>
         <div class="col-md-9 loginPanel center-col">
            <div>
               <div>
                  <h2 class="mb-3 text-center">{{ getJsonLocalization('signup', 'Results') }}</h2>

                  <div class="profile-avatar-box px-0 mb-md-5 mb-4">
                     <?php
                     $postedPersonEamil = session()->get('job_post_by');
                     $jobTitle = session()->get('job_title');

                     $fullName = "";
                     $profile_pic = "";
                     $resultt =  Organisation::where('email_id', '=', $postedPersonEamil)->get();
                     if ($resultt) {
                        foreach ($resultt as $row) {
                           $fullName = $row["first_name"] . ' ' . $row["second_name"];
                           $profile_pic = $row["profile_picture"];
                        }
                     }
                     $createdAt = "";
                     $mode = "";
                     $type = "";
                     $schedule = "";
                     $exam = "";
                     $jobPic = "";
                     $description = "";
                     $requirement = "";
                     $jobTask = "";
                     $job_id_created_at = "";
                     $resultt =  PostJob::where([['email_address', '=', $postedPersonEamil], ['job_title', $jobTitle]])->get();
                     if ($resultt) {
                        foreach ($resultt as $row) {
                           $createdAt = $row["created_at"];
                           $mode = $row["job_mode"];
                           $type = $row["job_field"];
                           $schedule = $row["job_schedule"];
                           $exam = $row["exam_list"];
                           $jobPic = $row["job_img_name"];
                           $requirement = $row["job_requirement"];
                           $description = $row["job_description"];
                           $jobTask = $row["job_task"];
                           $job_id_created_at = $row["created_at"];
                        }
                     }

                     $page_visit_count = '1';
                     $applyJobCounter = '0';

                     $resultt =  JobAppStatus::where([['email_address', '=', $postedPersonEamil], ['job_title', $jobTitle], ['job_id', $job_id_created_at]])->get();
                     if ($resultt) {
                        foreach ($resultt as $row) {
                           $page_visit_count = $row["page_visit"];
                        }
                     }



                     $cRecord =  JobsApplyData::where([['post_job_email_address', '=', $postedPersonEamil], ['job_title', $jobTitle], ['job_id', $job_id_created_at]])->count();
                     $applyJobCounter = $cRecord . '';

                     $hasQuestion = false;
                     $resultt =  QuestionInformation::where([['email_address', '=', $postedPersonEamil], ['job_title', $jobTitle]])->get();
                     $wordCount = $resultt->count();
                     if ($wordCount > 0) {
                        $hasQuestion = true;
                     }

                     ?>

                     <div class="img-box">
                        <!-- <img src="ProfileImages/Images/<?php echo $profile_pic; ?>" alt="img" id="original_profile_image" /> -->
                        <img class="user-img" src="ProfileImages/Images/<?php echo $profile_pic; ?>" alt="img" id="original_profile_image" />
                     </div>
                     <div class="user-info-box">
                        <h4 class="mb-1 text-capitalize"><?php echo $fullName; ?></h4>
                        <p class="mb-0 text-mini">{{ getJsonLocalization('signup', 'Posted') }}: <?php echo $createdAt; ?></p>
                     </div>
                  </div>
                  <div class="row gy-3 mb-5 mx-0 border rounded bg-lightgrey2 pb-4 px-2 p-md-4">
                     <div class="col-sm-6">
                        <div class="row gy-3">
                           <div class="col-md-6">
                              <b>{{ getJsonLocalization('signup', 'Job Title') }}:</b>
                           </div>
                           <div class="col-md-6"><?php echo $jobTitle; ?></div>
                        </div>
                     </div>
                     <div class="col-sm-6">
                        <div class="row gy-3">
                           <div class="col-md-6">
                              <b>{{ getJsonLocalization('signup', 'mode') }}:</b>
                           </div>
                           <div class="col-md-6"><?php echo $mode; ?></div>
                        </div>
                     </div>
                     <div class="col-sm-6">
                        <div class="row gy-3">
                           <div class="col-md-6">
                              <b>{{ getJsonLocalization('signup', 'Type') }}:</b>
                           </div>
                           <div class="col-md-6"><?php echo $type; ?></div>
                        </div>
                     </div>
                     <div class="col-sm-6">
                        <div class="row gy-3">
                           <div class="col-md-6">
                              <b>{{ getJsonLocalization('signup', 'Duration') }}:</b>
                           </div>
                           <div class="col-md-6"><?php echo $mode; ?></div>
                        </div>
                     </div>
                     <div class="col-sm-6">
                        <div class="row gy-3">
                           <div class="col-md-6">
                              <b>{{ getJsonLocalization('signup', 'Schedule') }}:</b>
                           </div>
                           <div class="col-md-6"><?php echo $schedule; ?></div>
                        </div>
                     </div>
                     <div class="col-sm-6">
                        <div class="row gy-3">
                           <div class="col-md-6">
                              <b>{{ getJsonLocalization('signup', 'Number of Views') }}:</b>
                           </div>
                           <div class="col-md-6"><?php echo $page_visit_count; ?></div>
                        </div>
                     </div>
                     <div class="col-sm-6">
                        <div class="row gy-3">
                           <div class="col-md-6">
                              <b>{{ getJsonLocalization('signup', 'Number of Applications') }}:</b>
                           </div>
                           <div class="col-md-6"><?php echo $applyJobCounter; ?></div>
                        </div>
                     </div>
                  </div>
                  <div class="d-flex flex-wrap mb-5">
                     <div style="width:100px">
                        <!-- <img src="ProfileImages/jobs/
                           <?php echo $postedPersonEamil; ?>/
                              <?php echo $jobPic; ?>" alt="" width="150" height="150" style="border-radius: 50%;" id="original_profile_image">
                           </img> -->
                        <img src="ProfileImages/jobs/<?php echo $postedPersonEamil; ?>/<?php echo $jobPic; ?>" alt="" width="100" height="100" class="rounded-large box-shadow" style="object-fit:cover;" id="original_profile_image" />
                     </div>
                     <div class="ps-3" style="width:calc(100% - 150px)">
                        <h5 class="mb-3">{{ getJsonLocalization('signup', 'Job Description') }}</h5>
                        <div id="exampleFormControlTextarea1"> <?php echo $description; ?> </div>
                     </div>
                  </div>

                  <div class="mb-5">
                     <h5>{{ getJsonLocalization('signup', 'Exam') }}</h5>
                     <table class="table">
                        <tbody>
                           <?php
                           $examData = $exam;
                           $exam_array = explode(",", $examData);

                           $length = count($exam_array);

                           for ($i = 0; $i < $length - 1; $i++) {
                              $exam_text = $exam_array[$i];
                              $i = $i + 1;
                              $exam_icon = $exam_array[$i];
                           ?>
                              <tr>
                                 <td>
                                    <!-- <img src="ProfileImages/exam_logos/<?php echo  $exam_icon; ?>" alt="" width="40" height="40" style="border-radius: 50%;"> -->
                                    <img src="ProfileImages/exam_logos/<?php echo  $exam_icon; ?>" width="40" height="40" style="border-radius: 50%;" alt="img" />
                                 </td>
                                 <td>
                                    <label> <?php echo  $exam_text; ?> </label>
                                 </td>
                              </tr>
                           <?php
                           }
                           ?>
                        </tbody>
                     </table>
                  </div>

                  <div class="row mb-5">
                     <div class="col-md-6">
                        <div class="row gy-3">
                           <h5>{{ getJsonLocalization('signup', 'Requirements') }}</h5>
                           <div id="exampleFormControlTextarea1"> <?php echo $requirement; ?> </div>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <h5>{{ getJsonLocalization('signup', 'Tasks') }}</h5>
                        <div id="exampleFormControlTextarea1"> <?php echo $jobTask; ?> </div>
                     </div>
                  </div>

                  <form method="post" action="{{route('submitJobApplication')}}"> @csrf <input type="hidden" name="job_id_created_at" id="job_id_created_at" value="
                        <?php echo $job_id_created_at; ?>">
                     <input type="hidden" name="job_posted_by" id="job_posted_by" value="
                           <?php echo $postedPersonEamil; ?>">
                     <input type="hidden" name="job_title" id="job_title" value="
                           <?php echo $jobTitle; ?>">
                     <input type="hidden" name="questionAns" id="questionAns" value="" />
                     <input type="hidden" name="QuestionAns" value="" id="QuestionAns" />
                     <input type="submit" style="display:none;" id="submitFormData" name="submitFormData">
                  </form>

                  <div> <?php
                        if ($hasQuestion == true) {
                        ?> <button type="button" class="wf-btn wf-btn-secondary" data-bs-toggle="modal" data-bs-target="#askingQuestionInfo">{{ getJsonLocalization('signup', 'Apply') }}</button> <?php
                                                                                                                                                                                                } else {

                                                                                                                                                                                                   ?> <button type="button" class="wf-btn wf-btn-secondary" onclick="submitForm();">{{ getJsonLocalization('signup', 'Apply') }}</button> <?php
                                                                                                                                                                                                                                                                                                                                       }
                                                                                                                                                                                                                                                                                                                                          ?>
                  </div>

               </div>
            </div>
         </div>
      </div>
   </div>



   <div class="modal fade" id="login" role="dialog">
      <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
            <div class="modal-header">
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               <div class="row" style="text-align: center ;">
                  <img src="logos//logo1.png" alt="" width="130" height="100" style="margin-left:30px;">

                  <div class="row" style="text-align: center;color:red;">
                     <b>{{ getJsonLocalization('signup', 'you must be logged to see this job offer') }}.</b>
                  </div>
               </div>
            </div>
            <div class="modal-body">
               <form action="{{route('action_login_job_view')}}" method="POST">
                  @csrf
                  <div class="row">
                     <div class="col-sm-4"></div>
                     <div class="col-sm-4">
                        <input type="password" style="width:100%;" id="login_pass" name="login_pass" required placeholder="Enter password">
                     </div>
                  </div>

                  <div class="row">
                     <div class="col-sm-4"></div>
                     <div class="col-sm-4">
                        <button type="submit" style="width:100%;" class="btn btn-warning">{{ getJsonLocalization('signup', 'Login') }}</button>
                     </div>
                  </div>

               </form>
            </div>
            <div class="modal-footer">
               <div class="row">
                  <div class="col-sm-3"></div>
                  <div class="col-sm-5">
                     <button type="button" style="width:100%;margin-left:30px;" class="btn btn-warning">
                        <a href="{{route('signup')}}" style="color:white">
                           <span class="glyphicon glyphicon-user"></span> {{ getJsonLocalization('signup', 'create a new account') }} </a>
                     </button>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   </div>

   <div class="modal fade" id="askingQuestionInfo" role="dialog">
      <div class="modal-dialog">
         <!-- Modal content-->
         <div class="modal-content">
            <div class="modal-header">
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               <div class="text-center mb-4">
                  <img src="logos//logo1.png" alt="" width="100" />
               </div>
               <h5 class="text-center mb-4">{{ getJsonLocalization('signup', "Employer's Questions") }}</h5>
               <?php
               $postedPersonEamil = session()->get('job_post_by');
               $jobTitle = session()->get('job_title');

               $resultt =  QuestionDetail::where([['email_address', '=', $postedPersonEamil]])->get();
               $questionCount = 0;
               if ($resultt) {
                  foreach ($resultt as $row) {
                     $questionText = $row["question_text"];
                     $qestionOption = $row["question_option"];
                     $questionCount = $questionCount + 1;
               ?>
                     <div>
                        <div>
                           <h6 class="mb-3">{{ getJsonLocalization('signup', 'Question') }} <?php echo $questionCount; ?></h6>
                           <p class="mb-0" id="questionTxt <?php echo $questionCount; ?>"> <?php echo $questionText; ?>?</p>
                        </div>
                        <input type="hidden" value="
                     <?php echo $qestionOption; ?>" id="questionType
                     <?php echo $questionCount; ?>" name="questionType">
                     </div>
                     <div class="mb-4">
                        <div>
                           <?php
                           if ($qestionOption == 'yesno') {
                           ?> <input class="form-check-input" type="radio" name="yesno
                        <?php echo $questionCount; ?>" id="yesno
                        <?php echo $questionCount; ?>" value="yes">
                              Yes

                              <input class="form-check-input" type="radio" name="yesno
                        <?php echo $questionCount; ?>" id="yesno
                        <?php echo $questionCount; ?>" value="no">
                              No <?php
                              }

                              if ($qestionOption == 'choices') {

                                 $resulttInfo =  QuestionInformation::where([['email_address', '=', $postedPersonEamil], ['job_title', '=', $jobTitle], ['question_text', $questionText]])->get();
                                 $qOption = "";
                                 if ($resulttInfo) {
                                    foreach ($resulttInfo as $row) {

                                       $qOption = $row["question_option"];

                                 ?> <input class="form-check-input" type="radio" name="optionselector" id="choices
                        <?php echo $questionCount; ?>">
                                    <?php echo $qOption; ?>
                              <?php
                                    }
                                 }
                              }
                              if ($qestionOption == 'text') {

                              ?>
                              <div class="row">
                                 <div class="col-sm-10">
                                    Ans:

                                    <textarea class="form-control" id="textAns
                              <?php echo $questionCount; ?>" style="height:200px;width:500px;resize: none;">
                           </textarea>
                                 </div>
                              <?php
                              }
                              ?>
                              </div>
                        </div>
                  <?php
                  }
               }

                  ?>
                     </div>
                     <div class="modal-footer">
                        <button type="button" class="wf-btn wf-btn-secondary" onclick="setQuestionInformation();">{{ getJsonLocalization('signup', 'Add Answer') }}</button>
                        <script>
                           var questionCounter = " < ? php echo $questionCount; ? > ";

                           function setQuestionInformation() {
                              var arrayData = document.getElementsByName('QuestionAns[]');
                              for (let k = 1; k <= questionCounter; k++) {
                                 var qText = document.getElementById("questionTxt" + k).textContent;
                                 var type = document.getElementById("questionType" + k).value;
                                 var qAns = "";
                                 if (type == 'yesno') {
                                    var rates = document.getElementsByName('yesno' + k);
                                    for (var i = 0; i < rates.length; i++) {
                                       if (rates[i].checked) {
                                          qAns = rates[i].value;
                                       }
                                    }
                                 }
                                 if (type == 'choices') {
                                    var rates = document.getElementsByName('choices' + k);
                                    for (var i = 0; i < rates.length; i++) {
                                       if (rates[i].checked) {
                                          qAns = rates[i].value;
                                       }
                                    }
                                 }
                                 if (type == 'text') {
                                    qAns = document.getElementById('textAns' + k).value;
                                 }
                                 document.getElementById("QuestionAns").value = document.getElementById("QuestionAns").value + qText + "Ans:" + qAns + ":-";
                              }
                              document.getElementById("submitFormData").click();
                           }
                        </script>
                     </div>
            </div>
         </div>
      </div>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
      <script type="text/javascript" src="js//url.js"></script>
      <script type="text/javascript">
         $.ajaxSetup({
            headers: {
               'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
         });

         function submitForm() {
            document.getElementById("submitFormData").click();
         }
         $(document).ready(function() {
            $('#search_data').autocomplete({
               source: "{{ route('searchResult.get') }}",
               minLength: 1,
               select: function(event, ui) {
                  $('#search_data').val(ui.item.value);
               }
            }).data('ui-autocomplete')._renderItem = function(ul, item) {
               return $(" < li class = 'ui-autocomplete-row' > < /li>").data("item.autocomplete", item).append(item.label).appendTo(ul);
            };
         });
      </script>


      <!-- HEADER SIDEBAR -->
      <div class="sidebar-profile-info-slide">
         <div class="slide-close-icon"><img src="logos/cross.png" alt="img" width="20" /></div>
         <div class="sidebar-profile-info-slide-scroller">
            <div class="sidebar-header border-bottom">
               <div class="sidebar-logo-box">
                  <img src="logos//logo1.png" alt="">
               </div>
               <h3 class="text-center text-primary mb-3">{{ getJsonLocalization('signup', 'Job Offers') }}</h3>
            </div>
            <form method="POST" action="{{route('filterJobs')}}">
               @csrf
               <div class="mb-2">
                  <input type="text" autocomplete="off" class="form-control" id="job_name" name="job_name" aria-describedby="emailHelp" placeholder="job's name">
               </div>
               <div class="mb-2">
                  <select class="form-select" id="field" name="field">
                     <option value="">{{ getJsonLocalization('signup', 'Type') }}</option>
                     <option value="Health">{{ getJsonLocalization('signup', 'Health') }}</option>
                     <option value="Finances">{{ getJsonLocalization('signup', 'Finances') }}</option>
                     <option value="T.I programming">{{ getJsonLocalization('signup', 'T.I programming') }}</option>
                     <option value="T.I tech support">{{ getJsonLocalization('signup', 'T.I tech support') }}</option>
                     <option value="T.I data analyst">{{ getJsonLocalization('signup', 'T.I data analyst') }}</option>
                     <option value="T.i video games and 3D">{{ getJsonLocalization('signup', 'T.i video games and 3D') }}</option>
                     <option value="Engineering">{{ getJsonLocalization('signup', 'Engineering') }}</option>
                     <option value="Calling center">{{ getJsonLocalization('signup', 'Calling center') }}</option>
                     <option value="Office">{{ getJsonLocalization('signup', 'Office') }}</option>
                     <option value="Infography and design">{{ getJsonLocalization('signup', 'Infography and design') }}</option>
                     <option value="General cleaning">{{ getJsonLocalization('signup', 'General cleaning') }}</option>
                     <option value="General sales">{{ getJsonLocalization('signup', 'General sales') }}</option>
                     <option value="General warehouses">{{ getJsonLocalization('signup', 'General warehouses') }}</option>
                     <option value="Factory and industry">{{ getJsonLocalization('signup', 'Factory and industry') }}</option>
                     <option value="Marketing and sales">{{ getJsonLocalization('signup', 'Marketing and sales') }}</option>
                     <option value="Web Marketing">{{ getJsonLocalization('signup', 'Web Marketing') }}</option>
                     <option value="Recruitement">{{ getJsonLocalization('signup', 'Recruitement') }}</option>
                     <option value="stores">{{ getJsonLocalization('signup', 'stores') }}</option>
                     <option value="construction">{{ getJsonLocalization('signup', 'construction') }}</option>
                     <option value="Security guard">{{ getJsonLocalization('signup', 'Security guard') }}</option>
                     <option value="Human resources">{{ getJsonLocalization('signup', 'Human resources') }}</option>
                     <option value="Management">{{ getJsonLocalization('signup', 'Management') }}</option>
                     <option value="Science">{{ getJsonLocalization('signup', 'Science') }}</option>
                     <option value="Other">{{ getJsonLocalization('signup', 'Other') }}</option>
                  </select>
               </div>
               <div class="mb-2">
                  <select class="form-select" id="country_name" name="country_name">
                     <option value="">{{ getJsonLocalization('signup', 'Country') }}</option>
                     <option value="USA">{{ getJsonLocalization('signup', 'USA') }}</option>
                     <option value="CANADA">{{ getJsonLocalization('signup', 'Canada') }}</option>
                  </select>
               </div>
               <div class="mb-2">
                  <input type="text" class="form-control" autocomplete="off" id="city_name" name="city_name" aria-describedby="emailHelp" placeholder="City Name">
               </div>
               <div class="mb-2">
                  <select class="form-select" id="schedule" name="schedule">
                     <option value="">{{ getJsonLocalization('signup', 'Select Schedule') }}</option>
                     <option value="Full-time">{{ getJsonLocalization('signup', 'Full-time') }}</option>
                     <option value="Part-time">{{ getJsonLocalization('signup', 'Part-time') }}</option>
                     <option value="On-call">{{ getJsonLocalization('signup', 'On-call') }}</option>
                  </select>
               </div>
               <div class="mb-2">
                  <select class="form-select" id="mode" name="mode">
                     <option value="">{{ getJsonLocalization('signup', 'Select Mode') }}</option>
                     <option value="On-site">{{ getJsonLocalization('signup', 'On-site') }}</option>
                     <option value="Hybrid">{{ getJsonLocalization('signup', 'Hybrid') }}</option>
                     <option value="Home">{{ getJsonLocalization('signup', 'Home') }}</option>
                  </select>
               </div>
               <div class="mb-2">
                  <select class="form-select" id="duration" name="duration">
                     <option value="">{{ getJsonLocalization('signup', 'Select Duration') }}</option>
                     <option value="Permanent">{{ getJsonLocalization('signup', 'Permanent') }}</option>
                     <option value="temporary">{{ getJsonLocalization('signup', 'temporary') }}</option>
                  </select>
               </div>
               <div class="mb-2">
                  <select class="form-select" id="oldday" name="oldday">
                     <option value="">{{ getJsonLocalization('signup', 'Posted Date') }}</option>
                     <option value="Today">{{ getJsonLocalization('signup', 'Today') }}</option>
                     <option value="The past 7 days">{{ getJsonLocalization('signup', 'The past 7 days') }}</option>
                     <option value="The past 14 days">{{ getJsonLocalization('signup', 'The past 14 days') }}</option>
                     <option value="The past months">{{ getJsonLocalization('signup', 'The past months') }}</option>
                     <option value="More than 30 days">{{ getJsonLocalization('signup', 'More than 30 days') }}</option>
                  </select>
               </div>
               <div>
                  <button type="submit" class="wf-btn wf-btn-secondary w-100">{{ getJsonLocalization('signup', 'update') }}</button>
               </div>
            </form>
         </div>
      </div>

</body>
@include('messageAjaxHomePage')
@include('CheckVideoCallStatus')

</html>