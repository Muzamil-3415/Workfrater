<?php

session_start();
function isMobile() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
$isMobile="true";


use App\Models\Education;
use App\Models\FollowerCount;
use App\Models\Individual;
use App\Models\Organisation;
use App\Models\PostData;
use App\Models\PostLike;
use App\Models\Follower;
use App\Models\comments_adds;
 $collapserCounter=0;

        $session_emailId = Session::get('emailId');
        
                  $result4 = Individual::where('email_id', $session_emailId)->get();
                  $statusDes='Individual';
                   if (count($result4)==0) {
                             $statusDes='Organization';
                        $result4 = Organisation::where('email_id', $session_emailId)->get();
                   }
                     if (count($result4)==0) {
                                       $statusDes='Education';
                        $result4 = Education::where('email_id', $session_emailId)->get();
                   }
                   
                   
                   
                      if ($result4) {
             

               
                foreach($result4 as $row) {

        $fullName=$row['first_name'].' '.$row['second_name'];
        
  $cityCountryName=$row['city_name'].' , '.$row['country_name'];
  
  $profile_image=$row['profile_picture'];
   $profile_image = 'ProfileImages/Images/'.$profile_image;
                }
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
   
    <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="js/countrypicker.js"></script>
 
    <script type="text/javascript" src="js/custom.js"></script>
    <script type="text/javascript" src="js//url.js"></script>
</head>

<body style="background-color:#E0E0E0;">
        <nav class="navbar  navbar-inverse" style="margin-bottom: 0px;">

        <div class="container-fluid">

            <div class="navbar-header">

                <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>


                <div class="navbar-header" style="width:300px; height: 60px; width: 60px;border-radius: 50%;display: inline-block;">
                     
                       <a href="homemob">   <img src="logos//logo4.png" alt="" width="60" height="60"> </a>
                    

                </div>


            </div>

            <div class="collapse navbar-collapse" id="myNavbar">
                <form class="navbar-form navbar-left">
                 <div class="col-md-4">
                        <input type="search" id="search_data" placeholder="Enter name..." autocomplete="off"
                            class="form-control input-lg" />
                    </div>

                </form>
                    

                    <ul class="nav navbar-nav">
                
<div class="text-center">
<label style="color:white;margin-top:20px;margin-right:5px;"><?php echo $fullName; ?></label>
</div>
<div class="text-center">
   <img src="{{$profile_image}}" alt="jacket" width="80" height="80"
                                    data-bs-toggle="dropdown" class="dropdown-toggle" style="border-radius: 50%;">
                                    </div>
                                    <br>
<div class="text-center">
 <a href="#" style="color:white;"> <img src="logos//1.png" alt="jacket"
                                        width="35" height="35"
                                        style="background-color:white;margin-top:5px;border-radius: 50%;" /><br>Network</a>
</div>

<div class="text-center">
 <a href="#" style="color:white;"> <img src="logos//1.png" alt="jacket"
                                        width="35" height="35"
                                        style="background-color:white;margin-top:5px;border-radius: 50%;" /><br>Jobs</a>
</div>

<div class="text-center">
 <a href="#" style="color:white;"> <img src="logos//1.png" alt="jacket"
                                        width="35" height="35"
                                        style="background-color:white;margin-top:5px;border-radius: 50%;" /><br>Exams</a>
</div>

<div class="text-center">
 <a href="#" style="color:white;"> <img src="logos//1.png" alt="jacket"
                                        width="35" height="35"
                                        style="background-color:white;margin-top:5px;border-radius: 50%;" /><br>Inbox</a>
</div>

<div class="text-center">
 <a href="#" style="color:white;"> <img src="logos//1.png" alt="jacket"
                                        width="35" height="35"
                                        style="background-color:white;margin-top:5px;border-radius: 50%;" /><br>Alert</a>
</div>
         <div class="text-center">
             <br>
 <a href="{{url('/Logout')}}"> <b  style="font-size:22px">Logout</b></a>
</div>              
                  

                    </ul>


    </nav>
    
 
    
    
    
     <div class="container-fluid p-0">
 <form action="searchRec" method="POST" style="margin-top:10px;">
     
     
                          @csrf
  <div class="row" style="text-align: center ;background-color:white;border:1px solid black; ">
            <br>
            <div class="col-3" style="display: flex;justify-content: center;margin-top:5px;">
             <input type="text" class="form-control" style="height:35px;width:50%;" id="searchName" name="searchName"  placeholder="Enter Name">
             </div>
      
                <div class="col-3" style="display: flex;justify-content: center;margin-top:5px;">
 <select class="form-select" style="height:35px;width:50%;" id="type" name="type">
     <option selected value="">Select Option</option>
<option  value="All">All</option>
  <option value="Individuals">Individuals</option>
  <option value="Education">Education</option>
  <option value="Organization">Organization</option>
</select> 
          </div>
              <div class="col-3" style="display: flex;justify-content: center;margin-top:5px;">
                  <br>
                    <input type="text" class="form-control" style="font-size:18px;height:35px;width:50%;" id="cityName" name="cityName"  placeholder="City">
                     <br>
              </div>
                        <div class="col-3"> 
 <select class="form-select" style="height:35px;width:50%;margin-top:5px;" id="countryName"  name="countryName">
     <option selected value="Select">Select Country</option>
<option  value="USA">USA</option>
  <option value="Canada">Canada</option>

</select> 
          </div>
                  <div class="col-3" style="display: flex;justify-content: center;margin-top:5px;">
                  <br>
                   <button type="submit" class="btn btn-warning" style="width:50%;height:35px;"><b>Update</b></button>
                     
              </div>
              
              <br>
   
  </div>
  <br>
      </form>
  
   
        <div class="row">


            <div class="col-sm-8">
           
                <br>
           <div class="row " style="text-align:center; height:600px;width:100%;margin-left:2%;">    
                   <div class="row postPanel" style="text-align:center; height:600px;width:100%;">    
           
    <?php 
//     $tableCount=0;
//     $type="";
//     $rowcount=0;
//          $pageCountStr= Session::get('PageCount');
//          $searchBy=session::get('searchBy');
//          $pageCountStr = str_replace("'", "", $pageCountStr);
//           $pageCount=(int) $pageCountStr;
//           $myValue= session::get('ViewSearch');

          
         
//     if($myValue=='All'){
//           $skipRec=($pageCount-1)*3;
//     }else
//           if($myValue=='Ind' || $myValue=='Edu' || $myValue='Org'|| $myValue='ByCity'){
//           $skipRec=($pageCount-1)*8;
//     }  
          
//     for ($i=0;$i<3;$i++)
//     {
        
// //                               $result4 = Education::where('first_name', '=',"$searchCriteria")->get();
// //   if(count($result4)==0){
// //          $result4 = Education::where('second_name','=', "$searchCriteria")->get();
// //   }
                
//     if($myValue=='All'){
//     if($tableCount==0){
//           $rCount = Individual::where('first_name', 'LIKE',"%$searchBy%")->count();
//       // $rCount = Individual::where('first_name', '=',"$searchBy")->count();
//         if($rCount==0){
//               // $rCount = Individual::where('second_name', '=',"$searchBy")->count(); 
//                  $rCount = Individual::where('second_name', 'LIKE',"%$searchBy%")->count();
//         }
//         $rowcount=$rCount;
//         // $result4 = Individual::where('first_name', '=',"$searchBy")->skip($skipRec)->take(3)->get(); 
//         $result4 = Individual::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(3)->get(); 
//          if(count($result4)==0){
//          // $result4 = Individual::where('second_name','=', "$searchBy")->skip($skipRec)->take(3)->get();
//          $result4 = Individual::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(3)->get();
//      }
         
//          $type="Individual";
//     }
//       if($tableCount==1){
//           //$rCount = Organisation::where('first_name', '=',"$searchBy")->count();
//              $rCount = Organisation::where('first_name', 'LIKE',"%$searchBy%")->count();
//             if($rCount==0){
//              //   $rCount = Organisation::where('second_name', '=',"$searchBy")->count(); 
//               $rCount = Organisation::where('second_name', 'LIKE',"%$searchBy%")->count();
//         }
//         $rowcount=$rowcount+$rCount;
        
//               $result4 = Organisation::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(3)->get(); 
//          if(count($result4)==0){
//           $result4 = Organisation::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(3)->get();
//          }
        
        
      
//           $type="Organisation";
//     }
    
//       if($tableCount==2){
          
//           //   $rCount = Education::where('first_name', '=',"$searchBy")->count();
//               $rCount = Education::where('first_name', 'LIKE',"%$searchBy%")->count();
//                   if($rCount==0){
//               //  $rCount = Education::where('second_name', '=',"$searchBy")->count(); 
//               $rCount = Education::where('second_name', 'LIKE',"%$searchBy%")->count();
//         }
             
//         $rowcount=$rowcount+$rCount;
        
//                  $result4 = Education::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(2)->get(); 
//          if(count($result4)==0){
//           $result4 = Education::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(2)->get();
//          }
          
//              $type="Education";
//     }
//     }
    
    
//     if($myValue=='Ind'){
//         //  $rCount = Individual::where('first_name', '=',"$searchBy")->count();
//           $rCount = Individual::where('first_name', 'LIKE',"%$searchBy%")->count();
//           if($rCount==0){
//               //  $rCount = Individual::where('second_name', '=',"$searchBy")->count(); 
//                  $rCount = Individual::where('second_name', 'LIKE',"%$searchBy%")->count();
//         }
//         $rowcount=$rCount;
        
        
//          $result4 = Individual::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get(); 
//          if(count($result4)==0){
//           $result4 = Individual::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get();
//          }

//          $type="Individual";
//          $i=3;
                    
//      }
                
//       if($myValue=='Edu'){
//               //$rCount = Education::where('first_name', '=',"$searchBy")->count();
//                 $rCount = Education::where('first_name', 'LIKE',"%$searchBy%")->count();
//         if($rCount==0){
//           //     $rCount = Education::where('second_name', '=',"$searchBy")->count(); 
//             $rCount = Education::where('second_name', 'LIKE',"%$searchBy%")->count();
//         }
//         $rowcount=$rowcount+$rCount;
        
//           $result4 = Education::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get(); 
//          if(count($result4)==0){
//           $result4 = Education::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get();
//          }
        

//              $type="Education";
//          $i=3;
                    
//      }            
//       $myValue= session::get('ViewSearch');
    
                
//           if($myValue=='Org'){
//              //  $rCount = Organisation::where('first_name', '=',"$searchBy")->count();
//                  $rCount = Organisation::where('first_name', 'LIKE',"%$searchBy%")->count();
//       if($rCount==0){
//               //  $rCount = Organisation::where('second_name', '=',"$searchBy")->count(); 
//                   $rCount = Organisation::where('second_name', 'LIKE',"%$searchBy%")->count();
//         }
//         $rowcount=$rowcount+$rCount;
        
//              $result4 = Organisation::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get(); 
//          if(count($result4)==0){
//           $result4 = Organisation::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get();
//          }
        
//           $type="Organization";
//          $i=3;
                    
//      }             
             
              
//  if($myValue=='ByCity')  {

//               $countyName= session::get('countyName');   
//                 $cityName= session::get('cityName'); 
              
//                   $myValueByTag= session::get('ViewSearchByTag');
                
//          if($myValueByTag=='All'){       
//                   session::put('countryName', $countyName);
//                   session::put('cityName', $cityName);
//      if($tableCount==0){
         
         
//         $rCount = Individual::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
//         $rowcount=$rCount;
//          $result4 = Individual::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(3)->get(); 
//          $type="Individual";
//     }
//       if($tableCount==1){
//           $rCount = Organisation::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
//         $rowcount=$rowcount+$rCount;
//          $result4 = Organisation::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(3)->get(); 
//           $type="Organisation";
//     }
    
//       if($tableCount==2){
//              $rCount = Education::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
//         $rowcount=$rowcount+$rCount;
//          $result4 = Education::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(2)->get(); 
//              $type="Education";
//     }
//          }
//          if($myValueByTag=='Ind'){
//          $rCount = Individual::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
//          $rowcount=$rCount;
//          $result4 = Individual::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(8)->get(); 
//          $type="Individual";
//          $i=3;
//          }
//          if($myValueByTag=='Edu'){
//          $rCount = Education::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
//          $rowcount=$rCount;
//          $result4 = Education::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(8)->get(); 
//          $type="Education";
//          $i=3;
//          }      
//              if($myValueByTag=='Org'){
//          $rCount = Organisation::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
//          $rowcount=$rCount;
//          $result4 = Organisation::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(8)->get(); 
//          $type="Organization";
//          $i=3;
//          }         
                
        $tableCount=0;
    $type="";
    $rowcount=0;
         $pageCountStr= Session::get('PageCount');
         $searchBy=session::get('searchBy');
         $pageCountStr = str_replace("'", "", $pageCountStr);
          $pageCount=(int) $pageCountStr;
          $myValue= session::get('ViewSearch');

          
         
    if($myValue=='All'){
          $skipRec=($pageCount-1)*3;
    }else
           if($myValue=='Ind' || $myValue=='Edu' || $myValue='Org'|| $myValue='ByCity'){
          $skipRec=($pageCount-1)*8;
    }  
          
    for ($i=0;$i<3;$i++)
    {
        
//                               $result4 = Education::where('first_name', '=',"$searchCriteria")->get();
//   if(count($result4)==0){
//          $result4 = Education::where('second_name','=', "$searchCriteria")->get();
//   }
                
    if($myValue=='All'){
    if($tableCount==0){
           $rCount = Individual::where('first_name', 'LIKE',"%$searchBy%")->count();
       // $rCount = Individual::where('first_name', '=',"$searchBy")->count();
        if($rCount==0){
               // $rCount = Individual::where('second_name', '=',"$searchBy")->count(); 
                 $rCount = Individual::where('second_name', 'LIKE',"%$searchBy%")->count();
        }
        $rowcount=$rCount;
        // $result4 = Individual::where('first_name', '=',"$searchBy")->skip($skipRec)->take(3)->get(); 
        $result4 = Individual::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(3)->get(); 
         if(count($result4)==0){
         // $result4 = Individual::where('second_name','=', "$searchBy")->skip($skipRec)->take(3)->get();
         $result4 = Individual::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(3)->get();
     }
         
         $type="Individual";
    }
      if($tableCount==1){
           //$rCount = Organisation::where('first_name', '=',"$searchBy")->count();
             $rCount = Organisation::where('first_name', 'LIKE',"%$searchBy%")->count();
            if($rCount==0){
             //   $rCount = Organisation::where('second_name', '=',"$searchBy")->count(); 
              $rCount = Organisation::where('second_name', 'LIKE',"%$searchBy%")->count();
        }
        $rowcount=$rowcount+$rCount;
        
              $result4 = Organisation::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(3)->get(); 
         if(count($result4)==0){
          $result4 = Organisation::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(3)->get();
         }
        
        
      
          $type="Organisation";
    }
    
      if($tableCount==2){
          
          //   $rCount = Education::where('first_name', '=',"$searchBy")->count();
               $rCount = Education::where('first_name', 'LIKE',"%$searchBy%")->count();
                   if($rCount==0){
              //  $rCount = Education::where('second_name', '=',"$searchBy")->count(); 
              $rCount = Education::where('second_name', 'LIKE',"%$searchBy%")->count();
        }
             
        $rowcount=$rowcount+$rCount;
        
                 $result4 = Education::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(2)->get(); 
         if(count($result4)==0){
          $result4 = Education::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(2)->get();
         }
          
             $type="Education";
    }
    }
    
    
    // if($myValue=='Ind'){
    //     //  $rCount = Individual::where('first_name', '=',"$searchBy")->count();
    //       $rCount = Individual::where('first_name', 'LIKE',"%$searchBy%")->count();
    //       if($rCount==0){
    //           //  $rCount = Individual::where('second_name', '=',"$searchBy")->count(); 
    //              $rCount = Individual::where('second_name', 'LIKE',"%$searchBy%")->count();
    //     }
    //     $rowcount=$rCount;
        
        
    //      $result4 = Individual::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get(); 
    //      if(count($result4)==0){
    //       $result4 = Individual::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get();
    //      }

    //      $type="Individual";
    //      $i=3;
                    
    //  }
                
    //   if($myValue=='Edu'){
    //           //$rCount = Education::where('first_name', '=',"$searchBy")->count();
    //             $rCount = Education::where('first_name', 'LIKE',"%$searchBy%")->count();
    //     if($rCount==0){
    //       //     $rCount = Education::where('second_name', '=',"$searchBy")->count(); 
    //         $rCount = Education::where('second_name', 'LIKE',"%$searchBy%")->count();
    //     }
    //     $rowcount=$rowcount+$rCount;
        
    //       $result4 = Education::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get(); 
    //      if(count($result4)==0){
    //       $result4 = Education::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get();
    //      }
        

    //          $type="Education";
    //      $i=3;
                    
    //  }            
    //   $myValue= session::get('ViewSearch');
    
                
    //       if($myValue=='Org'){
    //          //  $rCount = Organisation::where('first_name', '=',"$searchBy")->count();
    //              $rCount = Organisation::where('first_name', 'LIKE',"%$searchBy%")->count();
    //   if($rCount==0){
    //           //  $rCount = Organisation::where('second_name', '=',"$searchBy")->count(); 
    //               $rCount = Organisation::where('second_name', 'LIKE',"%$searchBy%")->count();
    //     }
    //     $rowcount=$rowcount+$rCount;
        
    //          $result4 = Organisation::where('first_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get(); 
    //      if(count($result4)==0){
    //       $result4 = Organisation::where('second_name', 'LIKE',"%$searchBy%")->skip($skipRec)->take(8)->get();
    //      }
        
    //       $type="Organisation";
    //      $i=3;
                    
    //  }             
             
              
 if($myValue=='ByCity')  {

    $byType=  session::get('type');
       
    $byName=  session::get('searchName');
    $byCityName=  session::get('cityName');
    $byCountryName= session::get('countryName');
    $querystatus='FALSE';

    
     if($byType=='All')
    {  
        if($tableCount==0){
         $query = Individual::select('*');
        if($byName!='')
        {
            $querystatus='TRUE';
          $query->where('first_name', 'LIKE',"%$byName%");
        }
        
        if($byCityName!='')
        {
             $querystatus='TRUE';
          $query->where('city_name','=',"$byCityName");
        }
        if($byCountryName!='Select')
        {
             $querystatus='TRUE';
          $query->where('country_name','=',"$byCountryName");
        }
        
        
           if( $querystatus=='FALSE')
           {
                $rCount = Individual::count();
              
           }else{
              $rCount = $query->count();  
           }
          
     
            if($rCount==0){ 
            $query = Individual::select('*');
             if($byName!='')
             {
                  $querystatus='TRUE';
                $query->where('second_name', 'LIKE',"%$byName%");
             }
         
             if($byCityName!='')
             {
                  $querystatus='TRUE';
               $query->where('city_name','=',"$byCityName");
             }
             if($byCountryName!='Select')
             {
            $querystatus='TRUE';
               $query->where('country_name','=',"$byCountryName");
             }
              
        if( $querystatus=='FALSE')
           {
                $rCount = Individual::count();
              
           }else{
              $rCount = $query->count();  
           }
        }
            
            
            
            $rowcount=$rCount;
            
            if( $querystatus=='FALSE')
           {
                $result4 = Individual::skip($skipRec)->take(3)->get();
              
           }else{
            $result4 = $query->skip($skipRec)->take(3)->get(); 
           }

             $type="Individual";
        }
        
        
        
        if($tableCount==1){
         $query = Organisation::select('*');
        if($byName!='')
        {
          $querystatus='TRUE';
          $query->where('first_name', 'LIKE',"%$byName%");
        }
        
        if($byCityName!='')
        {
            $querystatus='TRUE';
          $query->where('city_name','=',"$byCityName");
        }
        if($byCountryName!='Select')
        {
            $querystatus='TRUE';
          $query->where('country_name','=',"$byCountryName");
        }
        
        
           
         if( $querystatus=='FALSE')
           {
                $rCount = Organisation::count();
              
           }else{
              $rCount = $query->count();  
           }
            
         if($rCount==0){ 
            $query = Organisation::select('*');
             if($byName!='')
             {
                  $querystatus='TRUE';
                $query->where('second_name', 'LIKE',"%$byName%");
             }
         
             if($byCityName!='')
             {
                  $querystatus='TRUE';
               $query->where('city_name','=',"$byCityName");
             }
             if($byCountryName!='Select')
             {
                  $querystatus='TRUE';
               $query->where('country_name','=',"$byCountryName");
              }
         if( $querystatus=='FALSE')
           {
                $rCount = Organisation::count();
              
           }else{
              $rCount = $query->count();  
           }
            }
            
 
            $rowcount=$rowcount+$rCount;
            
         if( $querystatus=='FALSE')
           {
                $result4 = Organisation::skip($skipRec)->take(3)->get();
              
           }else{
            $result4 = $query->skip($skipRec)->take(3)->get(); 
           }
            
           
             $type="Organisation";
        }
        
        
        
               
        if($tableCount==3){
         $query = Education::select('*');
        if($byName!='')
        {
             $querystatus='TRUE';
          $query->where('first_name', 'LIKE',"%$byName%");
        }
        
        if($byCityName!='')
        {
             $querystatus='TRUE';
          $query->where('city_name','=',"$byCityName");
        }
        if($byCountryName!='Select')
        {
             $querystatus='TRUE';
          $query->where('country_name','=',"$byCountryName");
        }
        
        
           
         if( $querystatus=='FALSE')
           {
                $rCount = Organisation::count();
              
           }else{
              $rCount = $query->count();  
           }
            
                 if($rCount==0){ 
            $query = Education::select('*');
             if($byName!='')
             {
                 $querystatus='TRUE';
                $query->where('second_name', 'LIKE',"%$byName%");
             }
         
             if($byCityName!='')
             {
                 $querystatus='TRUE';
               $query->where('city_name','=',"$byCityName");
             }
             if($byCountryName!='Select')
             {
                 $querystatus='TRUE';
               $query->where('country_name','=',"$byCountryName");
              }
         if( $querystatus=='FALSE')
           {
                $rCount = Education::count();
              
           }else{
              $rCount = $query->count();  
           }
            }
            
            
        
            $rowcount=$rowcount+$rCount;
                   if( $querystatus=='FALSE')
           {
                $result4 = Education::skip($skipRec)->take(2)->get();
              
           }else{
            $result4 = $query->skip($skipRec)->take(2)->get(); 
           }
            
             $type="Education";
        }
        

        
        
        
        
                
    }
 if($byType=='Individuals'){
  
             if($tableCount==0){
         $query = Individual::select('*');
        if($byName!='')
        {
            $querystatus='TRUE';
          $query->where('first_name', 'LIKE',"%$byName%");
        }
        
        if($byCityName!='')
        {
             $querystatus='TRUE';
          $query->where('city_name','=',"$byCityName");
        }
        if($byCountryName!='Select')
        {
             $querystatus='TRUE';
          $query->where('country_name','=',"$byCountryName");
        }
        
        
           if( $querystatus=='FALSE')
           {
                $rCount = Individual::count();
              
           }else{
              $rCount = $query->count();  
           }
          
     
            if($rCount==0){ 
            $query = Individual::select('*');
             if($byName!='')
             {
                  $querystatus='TRUE';
                $query->where('second_name', 'LIKE',"%$byName%");
             }
         
             if($byCityName!='')
             {
                  $querystatus='TRUE';
               $query->where('city_name','=',"$byCityName");
             }
             if($byCountryName!='Select')
             {
            $querystatus='TRUE';
               $query->where('country_name','=',"$byCountryName");
             }
              
        if( $querystatus=='FALSE')
           {
                $rCount = Individual::count();
              
           }else{
              $rCount = $query->count();  
           }
        }
            
            
            
            $rowcount=$rCount;
            
            if( $querystatus=='FALSE')
           {
                $result4 = Individual::skip($skipRec)->take(3)->get();
              
           }else{
            $result4 = $query->skip($skipRec)->take(3)->get(); 
           }

             $type="Individual";
             $tableCount=3;
        }
 }
 if($byType=='Organization'){
     
          if($tableCount==0){
         $query = Organisation::select('*');
        if($byName!='')
        {
          $querystatus='TRUE';
          $query->where('first_name', 'LIKE',"%$byName%");
        }
        
        if($byCityName!='')
        {
            $querystatus='TRUE';
          $query->where('city_name','=',"$byCityName");
        }
        if($byCountryName!='Select')
        {
            $querystatus='TRUE';
          $query->where('country_name','=',"$byCountryName");
        }
        
        
           
         if( $querystatus=='FALSE')
           {
                $rCount = Organisation::count();
              
           }else{
              $rCount = $query->count();  
           }
            
         if($rCount==0){ 
            $query = Organisation::select('*');
             if($byName!='')
             {
                  $querystatus='TRUE';
                $query->where('second_name', 'LIKE',"%$byName%");
             }
         
             if($byCityName!='')
             {
                  $querystatus='TRUE';
               $query->where('city_name','=',"$byCityName");
             }
             if($byCountryName!='Select')
             {
                  $querystatus='TRUE';
               $query->where('country_name','=',"$byCountryName");
              }
         if( $querystatus=='FALSE')
           {
                $rCount = Organisation::count();
              
           }else{
              $rCount = $query->count();  
           }
            }
            
 
            $rowcount=$rCount;
            
         if( $querystatus=='FALSE')
           {
                $result4 = Organisation::skip($skipRec)->take(3)->get();
              
           }else{
            $result4 = $query->skip($skipRec)->take(3)->get(); 
           }
            
           
             $type="Organisation";
             $tableCount=3;
        }
     
     
 }
 
 if($byType=='Education'){
     
     
     
            if($tableCount==0){
         $query = Education::select('*');
        if($byName!='')
        {
             $querystatus='TRUE';
          $query->where('first_name', 'LIKE',"%$byName%");
        }
        
        if($byCityName!='')
        {
             $querystatus='TRUE';
          $query->where('city_name','=',"$byCityName");
        }
        if($byCountryName!='Select')
        {
             $querystatus='TRUE';
          $query->where('country_name','=',"$byCountryName");
        }
        
        
           
         if( $querystatus=='FALSE')
           {
                $rCount = Organisation::count();
              
           }else{
              $rCount = $query->count();  
           }
            
                 if($rCount==0){ 
            $query = Education::select('*');
             if($byName!='')
             {
                 $querystatus='TRUE';
                $query->where('second_name', 'LIKE',"%$byName%");
             }
         
             if($byCityName!='')
             {
                 $querystatus='TRUE';
               $query->where('city_name','=',"$byCityName");
             }
             if($byCountryName!='Select')
             {
                 $querystatus='TRUE';
               $query->where('country_name','=',"$byCountryName");
              }
         if( $querystatus=='FALSE')
           {
                $rCount = Education::count();
              
           }else{
              $rCount = $query->count();  
           }
            }
            
            
        
            $rowcount=$rCount;
                   if( $querystatus=='FALSE')
           {
                $result4 = Education::skip($skipRec)->take(2)->get();
              
           }else{
            $result4 = $query->skip($skipRec)->take(2)->get(); 
           }
           $tableCount=3;
            
             $type="Education";
        }
     
     
 }         
             
}
                
                

    $tableCount=$tableCount+1;
      
          if ($result4) {

                foreach($result4 as $row) {

                $fullName=$row['first_name'].' '.$row['second_name'];
        
                 $cityCountryName=$row['city_name'].' , '.$row['country_name'];
  
                  $profile_image=$row['profile_picture'];
                  $profile_image = 'ProfileImages/Images/'.$profile_image;
                  $user_email=$row['email_id'] ;
                  
                  ?>
                     <div class="row loginPanel" style="text-align:center;width:99%;margin-left:1%;">
                    <div class="row ">
                        <br>
                        <div class="col-2" style="margin-left:0%;"> 
                        <?php 
                    if(strlen($profile_image)>0){
                    ?>
                    
                     <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $user_email?> & email_ID_User=<?php echo $session_emailId?>" style="color: black;">
                                 <img src="{{$profile_image}}" alt="" width="90" height="80"
                        style="border-radius: 50%;"></a>
                     
                    <?php
                    }
                    ?>
                        </div>
                        <div class="col-sm-5" style="margin-left:0%;"> 
                        <div class="row">
             
                             <div class="col-sm-5" style="margin-left:0%;">  
                             
                              <a href="{{route('UserProfile')}}?email_ID_Visiter=<?php echo $user_email?> & email_ID_User=<?php echo $session_emailId?>" style="color: black;">
                                <lable><h3><b><?php echo $fullName.'  ('. $type.')' ; ?></b></h3></lable></a>
                           
                             </div>
                             
                             
                        </div>
                            <div class="row">
                            
                             <div class="col-sm-12" style="margin-left:0%;">  
                               <lavel><h3><b><?php echo $cityCountryName;?></b></h3></lavel>
                             </div>
                        </div>
                      <div class="row">
                            <?php
                                   $resultt=  Follower::where('email_id','=', $user_email)->get();
                        $followUpCount = $resultt->count();
                          if($followUpCount > 1000)
                          {
                              $firstV = $followUpCount/1000;
                              $secondV = round($firstV, 2);
                              $followUpCount = $secondV.'k';
                          }
                            ?>
                             <div class="col-sm-12" style="margin-left:0%;">  
                               <lavel><h3><b id="followCounting<?php echo $user_email?>"><?php echo $followUpCount;?></b><b> followers</b></h3></lavel>
                             </div>
                        </div>
                        </div>
                        
                                    <div class="col-sm-3"> 
                                   
                                  
                                     <?php
                                      $session_emailId = Session::get('emailId');
                                 
                          
                                    $isFollowe=  Follower::where([['email_id','=', $user_email],['follower_email_id','=', $session_emailId]])->get();
                                    $isFolloww="Follow";
                                     if (count($isFollowe)>0) {
                                            $isFolloww="UnFollow";
                                     }else
                                     {
                                            $isFolloww="Follow";
                                     }
                                     ?>
                                      <button onclick="addFollows('<?php echo $user_email?>');" type="button" style="width:30%; height:50px;" class="btn btn-warning"><h4><b  id="followLink<?php echo $user_email?>"><?php echo $isFolloww;?></b></h4></button>
                                      <br>
                                      <br>
                                    </div>
                        
                        
                    </div>             
                  </div>
                  <br>
                  <?php
                  
                  
                }
          }
            }
    ?>
     
    </div> 
    <div class="row text-center " style="text-align:center;width:100%;">
        <br>
                <br>
       <a href="SearchPagePrevious" style="font-size: 25px;margin-left:10px;color: red;"> <button type="button" class="btn btn-danger" style="width:25%;">Previous</button></a>&nbsp; &nbsp; 
        <?php
           $rowcount=$rowcount/8;
          
        for ($i=1;$i<=$rowcount;$i++){
            if($pageCount==$i){
          ?>  
            <b> <a href="SearchPageCount?pageNumber='<?php echo $i;?>'" style="font-size: 25px;margin-left:10px;color: red;"><?php echo $i;?></a> </b>
             
                <?php
        }else
        {
          ?>   
                        <b> <a href="SearchPageCount?pageNumber='<?php echo $i;?>'" style="font-size: 25px;margin-left:10px;color: blue;"><?php echo $i;?></a> </b>
              <?php
        }
        if($i==2){
            break;
        }
        }
        
        if($pageCount>2){
             ?>  
               <b> <a href="SearchPageCount?pageNumber='<?php echo $pageCount;?>'" style="font-size: 25px;margin-left:10px;color: red;"><?php echo $pageCount;?></a> </b>
           <?php   
        }
        ?>
          <b> <a href="SearchPageCount?pageNumber='<?php echo $i;?>'" style="font-size: 25px;margin-left:10px;color: blue;">..<?php echo round($rowcount);?></a> </b>
               &nbsp; &nbsp;        <a href="SearchPageNext" style="font-size: 25px;margin-left:10px;color: red;"> <button type="button" class="btn btn-danger" style="width:20%;">Next</button></a>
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
    
    </script>
    
    <script>





    $(document).ready(function () {

        $('#search_data').autocomplete({
            source: "{{ route('searchResult.get') }}",
            minLength: 1,
            select: function (event, ui) {
                $('#search_data').val(ui.item.value);
            }
        }).data('ui-autocomplete')._renderItem = function (ul, item) {
            return $("<li class='ui-autocomplete-row'></li>")
            .data("item.autocomplete", item)
            .append(item.label)
             
            .appendTo(ul);
        };

    });
</script>
    <script>
        
           function addFollows(personEmail){
var valueShow=document.getElementById('followLink'+personEmail).innerHTML;


if(valueShow=='Follow'){

              $.ajax({
           type:'POST',
           url:"{{ route('addFollows.post') }}",
           data:{'email_id':personEmail},
          success:function(response){
              
              document.getElementById('followLink'+personEmail).innerHTML ='UnFollow';
                    var countt=   document.getElementById('followCounting'+personEmail).innerHTML;
                    
                    if(countt.includes("k")){
                        
                     }else
                     {
                         var d = parseInt(countt);
                         d=d+1;
                           document.getElementById('followCounting'+personEmail).innerHTML=d+'';
                   
                     }
                     
              
       //
               
            
     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
     
        });
}else if(valueShow=='UnFollow'){
               $.ajax({
           type:'POST',
           url:"{{ route('addUnFollows.post') }}",
           data:{'email_id':personEmail},
          success:function(response){
              document.getElementById('followLink'+personEmail).innerHTML ='Follow';
                    var countt=   document.getElementById('followCounting'+personEmail).innerHTML;
                    if(countt.includes("k")){
                        
                    }else
                    {
                        var d = parseInt(countt);
                        d=d-1;
                          document.getElementById('followCounting'+personEmail).innerHTML=d+'';
                   
                    }
                     
              
       //
               
            
     
    },error:function(xhr, status, error){ 
        alert(xhr.responseText);
    }
        });
    
    
}
        }
    </script>
  <script>
            function redirectPage(selectObject){
                var value = selectObject.value;  
            
                window.location.replace(value);
            }
        </script>
   </body>

</html>