<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Follower;
use App\Models\FollowerCount;
use App\Models\UserModel;
use App\Models\Organisation;
use App\Models\ChatController;
use App\Models\WorkingExperience;
use App\Models\Live_Chat;
use App\Models\diploma_education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\UserLiveStatus;
use App\Models\Chat_History;
use App\Models\profile_images;
use App\Models\Cover_Images;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\social_media_link;
use App\Models\PostData;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

public function Logout()
{

 Auth::logout();
    //    Session::put('emailId', null);

    //    Session::put('userInfo', null);


   return redirect('/');
}
    // Fetch Main For Search
    public function fetchMain(Request $request){


        $found = 'no';
        if(isset($request->term)){

            $RedirectToPersonFollowerPage = route('RedirectToPersonFollowerPage');
            $ViewAll = route('ViewAll');

            // $result = Education::where('first_name', 'LIKE', '%'.$request->term.'%')
            //     ->orWhere('second_name', 'LIKE', '%'.$request->term.'%')
            //     ->orderBy('first_name', 'ASC')->get();

            // if ($result) {
            //     $found = 'yes';

            //     // output data of each row
            //     foreach($result as $row) {
            //         $temp_array = array();
            //         $temp_array['value'] = $row['first_name'];
            //         $email_id = $row['email_id'];
            //         $followersCountt = '0';

            //         $resultt = FollowerCount::select('F_Count')->where('email_id', $email_id)->get();

            //         if ($resultt) {
            //             foreach($resultt as $rowC) {
            //                 $followersCountt = $rowC['F_Count'];
            //             }
            //         }

            //         if($followersCountt>1000) {
            //             $firstV = $followersCountt/1000;
            //             $secondV = round($firstV, 2);
            //             $followersCountt = $secondV.'k';
            //         }


            //         $str = $row['first_name'].' '.$row['second_name'].'<br style="display: block;content: ""; margin-top: 0;"> Edu ('.$followersCountt.' followers)';
            //         $strr = '<div class="row">
            //                 <div class="col-xs-3">
            //                 <img src="ProfileImages/Images/'.$row['profile_picture'].'" width="40" height="40" style="border-radius: 50%;margin-left:10px;" />
            //                 </div>
            //                 <div class="col-xs-9">
            //                     '. $str.'
            //                 </div>
            //         </div>';



            //         $temp_array['label'] = '<a href="'.$RedirectToPersonFollowerPage.'?email_Id='.$email_id.'" style="color:black;"><div style="text-align: left;" >'.$strr.'</div></a>';  ;

            //         $output[] = $temp_array;

            //     }
            // }
            //..........................................................................................................................


            $result = UserModel::where('first_name', 'LIKE', '%'.$request->term.'%')
                ->orWhere('second_name', 'LIKE', '%'.$request->term.'%')
                ->orderBy('first_name', 'ASC')->get();


            if ($result) {
                $found = 'yes';

                // output data of each row
                foreach($result as $row) {
                    $temp_array = array();
                    $temp_array['value'] = $row['first_name'];
                    $email_id = $row['email_id'];
                    $followersCountt = '0';

                    $resultt = FollowerCount::select('F_Count')->where('email_id', $email_id)->get();

                    if ($resultt) {
                        foreach($resultt as $rowC) {
                            $followersCountt = $rowC['F_Count'];
                        }
                    }

                    if($followersCountt>1000){
                        $firstV = $followersCountt/1000;
                        $secondV = round($firstV, 2);
                        $followersCountt = $secondV.'k';
                    }



                    $str = $row['first_name'].' '.$row['second_name'].'<br style="display: block;content: ""; margin-top: 0;"> Edu ('.$followersCountt.' followers)';
                    $strr = '<div class="row">
                        <div class="col-xs-3">
                        <img src="ProfileImages/Images/'.$row['profile_picture'].'" width="40" height="40" style="border-radius: 50%;margin-left:10px;" />
                        </div>
                        <div class="col-xs-9">
                            '. $str.'
                        </div>
                    </div>';


                    $temp_array['label'] = '<a href="'.$RedirectToPersonFollowerPage.'?email_Id='.$email_id.'" style="color:black;"><div style="text-align: left;">'.$strr.'</div></a>';  ;
                    $output[] = $temp_array;

                }
            }

            //...........................................................................................................


            // $result = Organisation::where('first_name', 'LIKE', '%'.$request->term.'%')
            //     ->orWhere('second_name', 'LIKE', '%'.$request->term.'%')
            //     ->orderBy('first_name', 'ASC')->get();



            // if ($result) {
            //     $found = 'yes';

            //     // output data of each row
            //     foreach($result as $row) {
            //         $temp_array = array();
            //         $temp_array['value'] = $row['first_name'];
            //         $email_id = $row['email_id'];
            //         $followersCountt = '0';

            //         $resultt = FollowerCount::select('F_Count')->where('email_id', $email_id)->get();

            //         if($resultt) {
            //             foreach($resultt as $rowC) {
            //                 $followersCountt = $rowC['F_Count'];
            //             }
            //         }

            //         if($followersCountt>1000) {
            //             $firstV = $followersCountt/1000;
            //             $secondV= round($firstV, 2);
            //             $followersCountt = $secondV.'k';
            //         }

            //         $str = $row['first_name'].' '.$row['second_name'].'<br style="display: block;content: ""; margin-top: 0;"> Edu ('.$followersCountt.' followers)';
            //         $strr = '<div class="row">
            //                 <div class="col-xs-3">
            //                 <img src="ProfileImages/Images/'.$row['profile_picture'].'" width="40" height="40" style="border-radius: 50%;margin-left:10px;" />
            //                 </div>
            //                 <div class="col-xs-9">
            //                     '. $str.'
            //                 </div>
            //         </div>';


            //         $temp_array['label'] = '<a href="'.$RedirectToPersonFollowerPage.'?email_Id='.$email_id.'" style="color:black;"><div style="text-align: left;">'.$strr.'</div></a>';  ;
            //         $output[] = $temp_array;

            //     }
            // }

            if($found=='no') {
                $output['label'] = 'No Record Found';
            }

            if($found=='yes') {

                $ViewAll = route('ViewAll');

                $output['label'] = '<a href="'.$ViewAll.'" style="color:blue;"><div style="text-align: center;">More Result</div></a>';
            }

            echo json_encode($output);
        }
    }

    // Redirect To Page When Click On User Profile In Search Dropdown
    public function RedirectToPersonFollowerPage(Request $request){
        $emailId = $request->email_Id;
        return redirect('/UserProfile?email_ID_User='.$emailId);
    }

    // Redirect To View All Page In Search User Click On View More
    public function ViewAll(Request $request){
        $searchCtr = 'All';
        $freeSearch = 'no';

        $session_criteria = Session::get('criteria');
        $session_freesearch = Session::get('freesearch');
        $session_emailId = Session::get('emailId');

        if (isset($session_criteria)) {
            $searchCtr = $session_criteria;
            Session::put('criteria', NULL);
        }

        if (isset($session_freesearch)) {
            $freeSearch = $session_freesearch;
            Session::put('freesearch', 'no');
        }

        $email_id = $session_emailId;

        $email_id = "";
        if(isset($session_emailId) && !empty($session_emailId)) {
            $email_id = $session_emailId;
        }

        $profile_image = '';
        $firstName = "";
        $secondName = "";
        $cityName = "";
        $countryName = "";
        $statusDes = "";
        $acountType = "";
          $job_title = "";
            $company_name = "";

        $result = UserModel::where('email_id', $email_id)->get();

        if ($result) {
            foreach($result as $row) {
                $profile_image=$row["profile_picture"];
                $firstName=$row["first_name"];
                $secondName=$row["second_name"];
                $cityName=$row["city_name"];
                $countryName=$row["conutry_name"];
            }

            $result1 =  WorkingExperience::where([
                'email_address' => $email_id,
                'most_rec' => 'T'
            ])->get();



            if ($result1) {
                foreach($result1 as $roww) {
                    $job_title=$roww["job_title"];
                    $company_name=$roww["company"];
                }
            }

            $statusDes = $job_title.' , '.$company_name;
            $acountType = "personal";

        }
        // else {

        // $result =  Organisation::where('email_id', $email_id)->get();

        // $civi_address = "";
        // $org_structure = "";

        // if ($result) {
        //     foreach($result as $row) {
        //         $profile_image = $row["profile_picture"];
        //         $firstName = $row["first_name"];
        //         $secondName = $row["second_name"];
        //         $cityName = $row["city_name"];
        //         $countryName = $row["country_name"];
        //         $civi_address = $row["civic_adress"];
        //         $org_structure = $row["org_structure"];
        //     }
        //         $statusDes = $civi_address.' , '.$org_structure;
        //         $acountType = "org";
        // }
        // // else {
        // $result = Education::where('email_id', $email_id)->get();

        // $civi_address = "";
        // $instituationLevel = "";

        // if ($result) {
        //     foreach($result as $row) {
        //         $profile_image = $row["profile_picture"];
        //         $firstName = $row["first_name"];
        //         $secondName = $row["second_name"];
        //         $cityName = $row["city_name"];
        //         $countryName = $row["country_name"];
        //         $civi_address = $row["civic_adress"];
        //         $instituationLevel = $row["institutionlevel"];
        //     }
        //     $statusDes = $civi_address.' , '.$instituationLevel;
        //     $acountType = "edu";
        // }
        // }
        // }


        if($profile_image != ""){
            $profile_image = 'ProfileImages/Images/'.$profile_image;
        }else{
            $profile_image = 'ProfileImages/Images/default.png';
        }

        $fullName = $firstName.' '.$secondName;
        $cityCountryName = $cityName.', '.$countryName;

        return view('ViewAll')
            ->with('fullName', $fullName)
            ->with('cityCountryName', $cityCountryName)
            ->with('statusDes', $statusDes)
            ->with('email_id', $email_id)
            ->with('searchCtr', $searchCtr)
            ->with('profile_image', $profile_image)
            ->with('cityName', $cityName)
            ->with('countryName', $countryName)
            ->with('freeSearch', $freeSearch);
    }

    // Free Search Functionality In View All Page
    public function FreeSearchCriteria(Request $request){
        $criteria = $request->freesearch;
        $criteria = str_replace("'", '', $criteria);
        Session::put('freesearch', $criteria);

        echo "<script>
            window.location = '../ViewAll';
        </script>";
    }

    // Search Criteria On View All
    public function SearchCriteria(Request $request){
        $criteria = $request->criteria;
        $criteria = str_replace("'", '', $criteria);
        Session::put('criteria', $criteria);

        echo "<script>
            window.location = '../ViewAll';
        </script>";
    }

    // Search Criteria1 On Profile Info
    public function SearchCriteria1(Request $request){
        $criteria = $request->criteria;
        $criteria = str_replace("'", '', $criteria);
        Session::put('criteria', $criteria);

        echo "<script>
            window.location = '../FollowersInfo';
        </script>";
    }


public function PostJob(Request $request){
     return view('postjob')
            ->with('jobpost', 'successfully');
}

    // View Home Screen
    public function home(Request $request){

        $email_id = Session::get('emailId');



         $mailCount = Live_Chat::where('receiver_email', '=', $email_id)->get();
        $mailRecCount = $mailCount->count();
       Session::put('messagCount', $mailRecCount);


        $profile_image = '';
        $firstName = "";
        $secondName = "";
        $cityName = "";
        $countryName = "";
        $statusDes = "";
        $acountType = "";
       $company_name="";
       $entriseprise_email="";
       $entreprise_name="";
       $entreprise_web_url="";

        $individual = UserModel::where('email_id', $email_id)->get();

        if ($individual) {
            foreach($individual as $row) {
                $profile_image = $row["profile_picture"];
                $firstName = $row["first_name"];
                $secondName = $row["second_name"];
                $cityName = $row["city_name"];
                $countryName = $row["country_name"];
            }

            $experience = WorkingExperience::where([
                'email_address' => $email_id

            ])->get();


            $job_title = "";
            $jobDes1="";
            $jobDes2="";
             $jobDes3="";
             $bool1=false;
             $bool2=false;
               $bool3=false;
            if ($experience) {
                foreach($experience as $roww) {
                    $job_title = $roww["job_title"];
                    $company_name = $roww["company"];
                     $from_sa = $roww["from_year"];
                     $to_sa = $roww["to_year"];
                       $toRec = $roww["most_rec"];
                       if($toRec=='L'){
                         $jobDes1=  $job_title.' at '.$company_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                       }else
                       {
                           if($bool1==false){
                           $jobDes2=  $job_title.' at '.$company_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           $bool1=true;
                           }
                             else if($bool2==false){
                           $jobDes3=  $job_title.' at '.$company_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           $bool2=true;
                           } else if($bool3==false){
                                $jobDes1=  $job_title.' at '.$company_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           }
                       }
                }
            }


             $dipDes1="";
            $dipDes2="";
             $dipDes3="";
             $bool1=false;
             $bool2=false;
             $experience = diploma_education::where([
                'email_address' => $email_id

            ])->get();


                        if ($experience) {
                foreach($experience as $roww) {
                    $inst_name = $roww["Institution_name"];
                    $dip_name = $roww["diploma_name"];
                     $from_sa = $roww["from_year"];
                     $to_sa = $roww["to_year"];
                       $toRec = $roww["most_rec"];
                       if($toRec=='L'){
                         $dipDes1=  $dip_name.'  '.$inst_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                       }else
                       {
                           if($bool1==false){
                           $dipDes2=  $dip_name.'  '.$inst_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           $bool1=true;
                           }
                             else if($bool2==false){
                           $dipDes3=  $dip_name.'  '.$inst_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           $bool2=true;
                           }else if($bool3==false){
                              $dipDes1=  $dip_name.'  '.$inst_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           }
                       }
                }

            }







            $statusDes = $job_title.' , '.$company_name;
            $acountType = "personal";

        }


        // $organisation = Organisation::where('email_id', $email_id)->get();

        // $civi_address = "";
        // $org_structure = "";

        // if ($organisation) {
        //     foreach($organisation as $row) {
        //         $profile_image = $row["profile_picture"];
        //         $firstName = $row["first_name"];
        //         $secondName = $row["second_name"];
        //         $cityName = $row["city_name"];
        //         $countryName = $row["country_name"];
        //         $civi_address = $row["civic_adress"];
        //         $org_structure = $row["org_structure"];
        //              $statusDes = $civi_address.' , '.$org_structure;

        //         $entriseprise_email= $row["entriseprise_email"];
        //         $entreprise_name=$row["entreprise_name"];
        //         $entreprise_web_url=$row["entreprise_web_url"];

        //     $acountType = "org";
        //     }

        // }
        // // else{
        //     $education = Education::where('email_id', $email_id)->get();

        //     $civi_address = "";
        //     $instituationLevel = "";

        //     if ($education) {

        //         foreach($education as $row) {

        //             $profile_image = $row["profile_picture"];
        //             $firstName = $row["first_name"];
        //             $secondName = $row["second_name"];
        //             $cityName = $row["city_name"];
        //             $countryName = $row["country_name"];
        //             $civi_address = $row["civic_adress"];
        //             $instituationLevel = $row["institutionlevel"];
        //                $acountType = "edu";
        //                    $statusDes = $civi_address.' , '.$instituationLevel;
        //         }


        //     }
        // }


        if($profile_image != ""){
            $profile_image = 'ProfileImages/Images/'.$profile_image;
        }else{
            $profile_image = 'ProfileImages/Images/default.png';
        }


        $fullName = $firstName.' '.$secondName;
        $myFullName = $fullName;
        $cityCountryName = $cityName.', '.$countryName;

        $visitPostPage= Session::get('visitPostPage');




$userInfo = [
  'entreprise_name' => $entreprise_name,
  'fullName' => $fullName,
  'statusDes' => $statusDes,
  'cityCountryName' => $cityCountryName,
   'profile_image' => $profile_image,
   'acountType'=>$acountType
];

Session::put('userInfo', $userInfo);





        if($visitPostPage=='yes'){
                   Session::put('visitPostPage', '');
                  return view('postjob')
            ->with('fullName', $fullName)
            ->with('myFullName', $myFullName)
            ->with('cityCountryName', $cityCountryName)
            ->with('email_id', $email_id)
            ->with('profile_image', $profile_image)
            ->with('firstName', $firstName)
            ->with('secondName', $secondName)
            ->with('cityName', $cityName)
            ->with('countryName', $countryName)
            ->with('statusDes', $statusDes)
            ->with('acountType', $acountType)
            ->with('exp1', $jobDes1)
            ->with('exp2', $jobDes2)
            ->with('exp3', $jobDes3)
            ->with('dip1', $dipDes1)
            ->with('dip2', $dipDes2)
            ->with('dip3', $dipDes3)
                 ->with('entriseprise_email', $entriseprise_email)
                 ->with('entreprise_name', $entreprise_name)
                 ->with('entreprise_web_url', $entreprise_web_url)
                   ->with('jobpost', 'successfully');
        }
        if(isset($_GET['POSTJOB'])) {
          return view('postjob')
            ->with('fullName', $fullName)
            ->with('myFullName', $myFullName)
            ->with('cityCountryName', $cityCountryName)
            ->with('email_id', $email_id)
            ->with('profile_image', $profile_image)
            ->with('firstName', $firstName)
            ->with('secondName', $secondName)
            ->with('cityName', $cityName)
            ->with('countryName', $countryName)
            ->with('statusDes', $statusDes)
            ->with('acountType', $acountType)
            ->with('exp1', $jobDes1)
            ->with('exp2', $jobDes2)
            ->with('exp3', $jobDes3)
            ->with('dip1', $dipDes1)
            ->with('dip2', $dipDes2)
            ->with('dip3', $dipDes3)
                 ->with('entriseprise_email', $entriseprise_email)
                 ->with('entreprise_name', $entreprise_name)
                 ->with('entreprise_web_url', $entreprise_web_url)
                   ->with('jobpost', '');
        }else{

        return view('homenew')
            ->with('fullName', $fullName)
            ->with('myFullName', $myFullName)
            ->with('cityCountryName', $cityCountryName)
            ->with('email_id', $email_id)
            ->with('profile_image', $profile_image)
            ->with('firstName', $firstName)
            ->with('secondName', $secondName)
            ->with('cityName', $cityName)
            ->with('countryName', $countryName)
            ->with('statusDes', $statusDes)
            ->with('acountType', $acountType)
            ->with('exp1', $jobDes1)
            ->with('exp2', $jobDes2)
            ->with('exp3', $jobDes3)
            ->with('dip1', $dipDes1)
            ->with('dip2', $dipDes2)
            ->with('dip3', $dipDes3)
             ->with('entriseprise_email', $entriseprise_email)
                 ->with('entreprise_name', $entreprise_name)
                 ->with('entreprise_web_url', $entreprise_web_url);
        }
    }





    // View Home Screen
    public function homemob(Request $request){

        $email_id = Session::get('emailId');


         $mailCount = Live_Chat::where('receiver_email', '=', $email_id)->get();
        $mailRecCount = $mailCount->count();
       Session::put('messagCount', $mailRecCount);

         $entreprise_name="";
        $profile_image = '';
        $firstName = "";
        $secondName = "";
        $cityName = "";
        $countryName = "";
        $statusDes = "";
        $acountType = "";
$company_name="";
    $bool1=false;
             $bool2=false;
               $bool3=false;
                  $entriseprise_email="";
       $entreprise_name="";
       $entreprise_web_url="";
        $individual = UserModel::where('email_id', $email_id)->get();

        if ($individual) {
            foreach($individual as $row) {
                $profile_image = $row["profile_picture"];
                $firstName = $row["first_name"];
                $secondName = $row["second_name"];
                $cityName = $row["city_name"];
                $countryName = $row["country_name"];
            }

            $experience = WorkingExperience::where([
                'email_address' => $email_id

            ])->get();


            $job_title = "";
            $jobDes1="";
            $jobDes2="";
             $jobDes3="";
             $bool1=false;
             $bool2=false;
            if ($experience) {
                foreach($experience as $roww) {
                    $job_title = $roww["job_title"];
                    $company_name = $roww["company"];
                     $from_sa = $roww["from_year"];
                     $to_sa = $roww["to_year"];
                       $toRec = $roww["most_rec"];
                       if($toRec=='L'){
                         $jobDes1=  $job_title.' at '.$company_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                       }else
                       {
                           if($bool1==false){
                           $jobDes2=  $job_title.' at '.$company_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           $bool1=true;
                           }
                             if($bool2==false){
                           $jobDes3=  $job_title.' at '.$company_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           $bool2=true;
                           }
                       }
                }
            }

                         $dipDes1="";
            $dipDes2="";
             $dipDes3="";
             $bool1=false;
             $bool2=false;
             $experience = diploma_education::where([
                'email_address' => $email_id

            ])->get();


                        if ($experience) {
                foreach($experience as $roww) {
                    $inst_name = $roww["Institution_name"];
                    $dip_name = $roww["diploma_name"];
                     $from_sa = $roww["from_year"];
                     $to_sa = $roww["to_year"];
                       $toRec = $roww["most_rec"];
                       if($toRec=='L'){
                         $dipDes1=  $dip_name.'  '.$inst_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                       }else
                       {
                           if($bool1==false){
                           $dipDes2=  $dip_name.'  '.$inst_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           $bool1=true;
                           }
                             else if($bool2==false){
                           $dipDes3=  $dip_name.'  '.$inst_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           $bool2=true;
                           }else if($bool3==false){
                              $dipDes1=  $dip_name.'  '.$inst_name.'<br>'.'('.$from_sa.' to '.$to_sa.')';
                           }
                       }
                }

            }

            $statusDes = $job_title.' , '.$company_name;
            $acountType = "personal";

        }


        // $organisation = Organisation::where('email_id', $email_id)->get();

        // $civi_address = "";
        // $org_structure = "";

        // if ($organisation) {
        //     foreach($organisation as $row) {
        //         $profile_image = $row["profile_picture"];
        //         $firstName = $row["first_name"];
        //         $secondName = $row["second_name"];
        //         $cityName = $row["city_name"];
        //         $countryName = $row["country_name"];
        //         $civi_address = $row["civic_adress"];
        //         $org_structure = $row["org_structure"];
        //               $statusDes = $civi_address.' , '.$org_structure;
        //                     $entriseprise_email= $row["entriseprise_email"];
        //         $entreprise_name=$row["entreprise_name"];
        //         $entreprise_web_url=$row["entreprise_web_url"];
        //     $acountType = "org";
        //     }

        // }
        // // else{
        //     $education = Education::where('email_id', $email_id)->get();

        //     $civi_address = "";
        //     $instituationLevel = "";

        //     if ($education) {
        //         foreach($education as $row) {
        //             $profile_image = $row["profile_picture"];
        //             $firstName = $row["first_name"];
        //             $secondName = $row["second_name"];
        //             $cityName = $row["city_name"];
        //             $countryName = $row["country_name"];
        //             $civi_address = $row["civic_adress"];
        //             $instituationLevel = $row["institutionlevel"];
        //                    $statusDes = $civi_address.' , '.$instituationLevel;
        //         $acountType = "edu";

        //         }

        //     }
        // }


        if($profile_image != ""){
            $profile_image = 'ProfileImages/Images/'.$profile_image;
        }else{
            $profile_image = 'ProfileImages/Images/default.png';
        }


        $fullName = $firstName.' '.$secondName;
        $myFullName = $fullName;
        $cityCountryName = $cityName.', '.$countryName;


         $visitPostPage= Session::get('visitPostPage');

         $userInfo = [
  'entreprise_name' => $entreprise_name,
  'fullName' => $fullName,
  'statusDes' => $statusDes,
  'cityCountryName' => $cityCountryName,
   'profile_image' => $profile_image,
   'acountType'=>$acountType
];

Session::put('userInfo', $userInfo);
        if($visitPostPage=='yes'){
                   Session::put('visitPostPage', '');
                  return view('postjob')
            ->with('fullName', $fullName)
            ->with('myFullName', $myFullName)
            ->with('cityCountryName', $cityCountryName)
            ->with('email_id', $email_id)
            ->with('profile_image', $profile_image)
            ->with('firstName', $firstName)
            ->with('secondName', $secondName)
            ->with('cityName', $cityName)
            ->with('countryName', $countryName)
            ->with('statusDes', $statusDes)
            ->with('acountType', $acountType)
            ->with('exp1', $jobDes1)
            ->with('exp2', $jobDes2)
            ->with('exp3', $jobDes3)
            ->with('dip1', $dipDes1)
            ->with('dip2', $dipDes2)
            ->with('dip3', $dipDes3)
                 ->with('entriseprise_email', $entriseprise_email)
                 ->with('entreprise_name', $entreprise_name)
                 ->with('entreprise_web_url', $entreprise_web_url)
                   ->with('jobpost', 'successfully');
        }
   if(isset($_GET['POSTJOB'])) {
          return view('mobile/postjob')
            ->with('fullName', $fullName)
            ->with('myFullName', $myFullName)
            ->with('cityCountryName', $cityCountryName)
            ->with('email_id', $email_id)
            ->with('profile_image', $profile_image)
            ->with('firstName', $firstName)
            ->with('secondName', $secondName)
            ->with('cityName', $cityName)
            ->with('countryName', $countryName)
            ->with('statusDes', $statusDes)
            ->with('acountType', $acountType)
            ->with('exp1', $jobDes1)
            ->with('exp2', $jobDes2)
            ->with('exp3', $jobDes3)
            ->with('dip1', $dipDes1)
            ->with('dip2', $dipDes2)
            ->with('dip3', $dipDes3)
                 ->with('entriseprise_email', $entriseprise_email)
                 ->with('entreprise_name', $entreprise_name)
                 ->with('entreprise_web_url', $entreprise_web_url)
                   ->with('jobpost', '');
        }else{

  return view('homemob')
            ->with('fullName', $fullName)
            ->with('myFullName', $myFullName)
            ->with('cityCountryName', $cityCountryName)
            ->with('email_id', $email_id)
            ->with('profile_image', $profile_image)
            ->with('firstName', $firstName)
            ->with('secondName', $secondName)
            ->with('cityName', $cityName)
            ->with('countryName', $countryName)
            ->with('statusDes', $statusDes)
            ->with('acountType', $acountType)
                ->with('exp1', $jobDes1)
            ->with('exp2', $jobDes2)
            ->with('exp3', $jobDes3)
                    ->with('dip1', $dipDes1)
              ->with('dip2', $dipDes2)
                 ->with('dip3', $dipDes3)
                                  ->with('entriseprise_email', $entriseprise_email)
                 ->with('entreprise_name', $entreprise_name)
                 ->with('entreprise_web_url', $entreprise_web_url);
        }

    }




    // View User Profile
    public function UserProfile(Request $request){

        $profile_user_email_id = $request->profileUserEmailID;
        Session::put('profilePersonEmail', $profile_user_email_id);

        return redirect()->route('UserProfilePage');

    }


   /**
     * Paginate an array of items.
     *
     * @return LengthAwarePaginator         The paginated items.
     */
    private function paginate(array $items, int $perPage = 6, ?int $page = null, $options = []): LengthAwarePaginator
    {
        $page = $page ?: (LengthAwarePaginator::resolveCurrentPage() ?: 1);
        $items = collect($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}
