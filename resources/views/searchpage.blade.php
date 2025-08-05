<?php
   session_start();

   use App\Models\Education;
   use App\Models\FollowerCount;
   use App\Models\Individual;
   use App\Models\Organisation;
   use App\Models\PostData;
   use App\Models\PostLike;
   use App\Models\Follower;
   use App\Models\comments_adds;
    $collapserCounter=0;
   $userInfo = Session::get('userInfo');
           $session_emailId = Session::get('emailId');
           
                     $result4 = Individual::where('email_id', $session_emailId)->get();
                     $statusDes='Individual';
                      if (count($result4)==0) {
                                $statusDes='Organisation';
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
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>

  <script type="text/javascript" src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
  <script type="text/javascript" src="https://threejs.org/examples/js/libs/stats.min.js"></script>
  <script src="js/countrypicker.js"></script>

  <script type="text/javascript" src="js/custom.js"></script>
  <script type="text/javascript" src="js//url.js"></script>
   </head>
   <script>
      var isScroll=false;
          window.addEventListener("wheel", event => {
           
       if(isScroll==true){
           return;
       }
              if (event.deltaY < 0)
       {
        console.log('scrolling up');
      
         document.getElementById('iam').scrollTop -= 30;
       }
       else if (event.deltaY > 0)
       {
        console.log('scrolling down');
           document.getElementById('iam').scrollTop += 30;
       }
              
              
      
      });
      
      function mouseEnter(){
      isScroll=true;
      }
      function mouseOut(){
          isScroll=false;
      }
      
   </script>
   <body>
      <?php
         if($userInfo["acountType"]=="org")
         {
           
         ?>
      @include('homedesktopheaderorg')
      <?php 
         }else
         {
                ?>
      @include('homedesktopheader')
      <?php 
         }
         ?>
      <div class="container-fluid app-wrapper-container">
      <div class="row row-with-left-sidebar">
         <div class="col-md-3 left-col">
            <div class="left-col-inner">
               <div class="text-center mb-4">
                  <img src="logos//logo1.png" alt="" width="150"> 
               </div>
               <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
                  <h5>Search Result</h5>
                  <form action="searchRec" method="POST" style="margin-top:10px;">
                     @csrf
                     <div class="mb-2">
                        <input type="text" class="form-control" id="searchName" name="searchName"  placeholder="Enter Name">   
                     </div>
                     <div class="mb-2">
                        <select class="form-select" style="width:100%;height:40px;" id="type" name="type">
                           <option  value="All" selected>All</option>
                           <option value="Individuals">Individuals</option>
                           <option value="Education">Education</option>
                           <option value="Organization">Organization</option>
                        </select>
                     </div>
                     <div class="mb-2">
                        <input type="text" class="form-control" id="cityName" name="cityName"  placeholder="Enter City">   
                     </div>
                     <div class="mb-2">
                        <select class="form-select" style="width:100%;height:40px;" id="countryName"  name="countryName">
                           <option selected value="Select">Select Country</option>
                           <option  value="USA">USA</option>
                           <option value="Canada">Canada</option>
                        </select>
                     </div>
                     <div>
                        <button type="submit" class="wf-btn wf-btn-secondary w-100">Update</button>  
                     </div>
                  </form>
                  <!--<div class="row p-0">-->
                  <!--   <div class="col-sm-3"><img  style="margin-left:10px; border-radius: 50%;" src="ProfileImages/icons/all.png" alt="jacket" width="50" height="50" data-bs-toggle="dropdown" class="dropdown-toggle"></div>  -->
                  <!--     <div class="col-sm-3">   <h3> <a href="All">All</a> </h3></div>  -->
                  <!--</div>-->
                  <!-- <b-->
                  <!--     <div class="row">-->
                  <!--   <div class="col-sm-3"><img  style="margin-left:10px; border-radius: 50%;" src="ProfileImages/icons/individual.png" alt="jacket" width="50" height="50" data-bs-toggle="dropdown" class="dropdown-toggle"></div>  -->
                  <!--     <div class="col-sm-3">   <h3> <a href="Individuals">Individuals</a> </h3></div>  -->
                  <!--</div>-->
                  <!--<b-->
                  <!--        <div class="row">-->
                  <!--   <div class="col-sm-3"><img  style="margin-left:10px; border-radius: 50%;" src="ProfileImages/icons/education.png" alt="jacket" width="50" height="50" data-bs-toggle="dropdown" class="dropdown-toggle"></div>  -->
                  <!--     <div class="col-sm-3">   <h3> <a href="Education">Education</a> </h3></div>  -->
                  <!--</div>-->
                  <!--  <b-->
                  <!--              <div class="row">-->
                  <!--   <div class="col-sm-3"><img  style="margin-left:10px; border-radius: 50%;" src="ProfileImages/icons/organization.png" alt="jacket" width="50" height="50" data-bs-toggle="dropdown" class="dropdown-toggle"></div>  -->
                  <!--     <div class="col-sm-3">   <h3> <a href="Organization">Organization</a> </h3></div>  -->
                  <!--</div>-->
               </div>
            </div>
         </div>
         <div class="col-md-9 center-col">
            <div>
               <div class="postPanel" id="iam">
                  <?php 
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
                      $myValue= session::get('ViewSearch');
                         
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
                              
                                 $myValue= session::get('ViewSearch');   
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
                      
                                 $result4 = Individual::skip($skipRec)->take(1)->get();
                               
                            }else{
                     
                             $result4 = $query->skip($skipRec)->take(1)->get(); 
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
                     
                     //           $countyName=   $data['countyName'] ;
                     //             $cityName=    $data['cityName'] ;
                     //               $myValueByTag= session::get('ViewSearchByTag');
                                 
                     //      if($myValueByTag=='All'){       
                     //               session::put('countryName', $countyName);
                     //               session::put('cityName', $cityName);
                     //  if($tableCount==0){
                          
                          
                     //     $rCount = Individual::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
                     //     $rowcount=$rCount;
                     //      $result4 = Individual::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(3)->get(); 
                     //      $type="Individual";
                     // }
                     //   if($tableCount==1){
                     //       $rCount = Organisation::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
                     //     $rowcount=$rowcount+$rCount;
                     //      $result4 = Organisation::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(3)->get(); 
                     //       $type="Organisation";
                     // }
                     
                     //   if($tableCount==2){
                     //          $rCount = Education::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
                     //     $rowcount=$rowcount+$rCount;
                     //      $result4 = Education::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(2)->get(); 
                     //          $type="Education";
                     // }
                     //      }
                     //      if($myValueByTag=='Ind'){
                     //      $rCount = Individual::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
                     //      $rowcount=$rCount;
                     //      $result4 = Individual::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(8)->get(); 
                     //      $type="Individual";
                     //      $i=3;
                     //      }
                     //      if($myValueByTag=='Edu'){
                     //      $rCount = Education::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
                     //      $rowcount=$rCount;
                     //      $result4 = Education::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(8)->get(); 
                     //      $type="Education";
                     //      $i=3;
                     //      }      
                     //          if($myValueByTag=='Org'){
                     //      $rCount = Organisation::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->count();
                     //      $rowcount=$rCount;
                     //      $result4 = Organisation::where([['country_name','=', "$countyName"],['city_name','=', "$cityName"]])->skip($skipRec)->take(8)->get(); 
                     //      $type="Organisation";
                     //      $i=3;
                     //      }         
                                 
                                 
                              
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
                  <div>

                    <div class="profile-avatar-box border mb-4 align-items-start">
                      <div class="img-box">
                        <?php 
                          if(strlen($profile_image)>0){
                          ?>
                     
                      <form id="<?php echo $user_email ?>" method="POST" action="UserProfile">
                        @csrf
                        <input type="hidden" value="<?php echo $user_email ?>" name="email_ID_Visiter">
                        <input type="hidden" value="<?php echo $session_emailId ?>" name="email_ID_User">
                    
                        </form>
                     

                          <a class="no-decoration" style="cursor:pointer" onclick="document.getElementById('<?php echo $user_email ?>').submit();">
                            <img src="{{$profile_image}}"class="user-img">
                          </a>



                        <?php
                          }
                        ?>
                      </div>
                      <div class="user-info-box">
                        <h4 class="fw-bold mb-1">
                          <a onclick="document.getElementById('<?php echo $user_email ?>').submit();" class="no-decoration text-primary" style="cursor:pointer">
                            <?php echo $fullName.'  ('. $type.')' ; ?>
                          </a>
                        </h4>
                        <p class="mb-0 text-mini"><?php echo $cityCountryName;?></p>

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
                        <p class="mb-0 text-mini" id="followCounting<?php echo $user_email?>"><?php echo $followUpCount;?> Followers</p>

                        <div class="text-end mt-4">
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
                            <button onclick="addFollows('<?php echo $user_email?>');" type="button" class="wf-btn wf-btn-secondary">
                                <span id="followLink<?php echo $user_email?>"><?php echo $isFolloww;?></span>
                            </button>
                            <button type="button" class="wf-btn wf-btn-primary">
                                <span id="followLink<?php echo $user_email?>">Messaage</span>
                            </button>
                        </div>
                        
                      </div>
                    </div>

                  </div>
                  <?php
                     }
                     }
                     
                     $result4=null;
                     }

                
                     ?>

                  

                  <div class="row w-100 g-0 align-items-center">
                    <div class="col-4">
                     <?php
                          $textCount=$rowcount/8;
                    
                     if($textCount>0){
                        ?>
                         <a href="SearchPagePrevious" class="wf-btn wf-btn-secondary">Previous</a>
                        <?php
                     }
                     ?>
                     
                    </div>
                    <div class="col-4 text-center text-mini">
                      <?php
                        $rowcount=$rowcount/8;
                 
                
                       



                        for ($i=1;$i<=$rowcount;$i++){
                          

                           if($pageCount==1){
                              if($i==5){
                                 ?>
                                     ........<a class="wf-btn p-2 rounded border" style="min-width:40px" href="SearchPageCount?pageNumber='<?php echo $rowcount;?>'"><?php echo $rowcount;?></a>
                                 <?php 
                               break;
                              }
                              ?>

                              <a class="wf-btn p-2 rounded border" style="min-width:40px" href="SearchPageCount?pageNumber='<?php echo $i;?>'"><?php echo $i;?></a>
                            
                              <?php
                           } else if( $i==$pageCount-1 || $i==$pageCount-2 || $i==$pageCount || $i==$pageCount+1 || $i==$pageCount+2)
                           {
                              ?>

                                  <a class="wf-btn p-2 rounded border" style="min-width:40px" href="SearchPageCount?pageNumber='<?php echo $i;?>'"><?php echo $i;?></a>
                    
                               <?php
                            }
                            if($i==$rowcount){
                              ?>
                                    ....... <a class="wf-btn p-2 rounded border" style="min-width:40px" href="SearchPageCount?pageNumber='<?php echo $rowcount;?>'"><?php echo $rowcount;?></a>
                                 <?php 
                            }
                     }
                      ?>
                    </div>
                    <div class="col-4 text-end">
         
                    <?php
                      
                     
                     if($textCount>0){
                
                        ?>
                         <a href="SearchPageNext" class="wf-btn wf-btn-secondary">Next</a>
                        <?php
                     }
                     ?>
                     
                    </div>
                  </div>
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



         <!-- HEADER SIDEBAR -->
      <div class="sidebar-profile-info-slide">
         <div class="slide-close-icon"><img src="logos/cross.png" alt="img" width="20" /></div>
         <div class="text-center mb-4">
                  <img src="logos//logo1.png" alt="" width="150"> 
               </div>
               <div onmousemove="mouseEnter(event)" onmouseout="mouseOut()">
                  <h5>Search Result</h5>
                  <form action="searchRec" method="POST" style="margin-top:10px;">
                     @csrf
                     <div class="mb-2">
                        <input type="text" class="form-control" id="searchName" name="searchName"  placeholder="Enter Name">   
                     </div>
                     <div class="mb-2">
                        <select class="form-select" style="width:100%;height:40px;" id="type" name="type">
                           <option  value="All" selected>All</option>
                           <option value="Individuals">Individuals</option>
                           <option value="Education">Education</option>
                           <option value="Organization">Organization</option>
                        </select>
                     </div>
                     <div class="mb-2">
                        <input type="text" class="form-control" id="cityName" name="cityName"  placeholder="Enter City">   
                     </div>
                     <div class="mb-2">
                        <select class="form-select" style="width:100%;height:40px;" id="countryName"  name="countryName">
                           <option selected value="Select">Select Country</option>
                           <option  value="USA">USA</option>
                           <option value="Canada">Canada</option>
                        </select>
                     </div>
                     <div>
                        <button type="submit" class="wf-btn wf-btn-secondary w-100">Update</button>  
                     </div>
                  </form>
                  <!--<div class="row p-0">-->
                  <!--   <div class="col-sm-3"><img  style="margin-left:10px; border-radius: 50%;" src="ProfileImages/icons/all.png" alt="jacket" width="50" height="50" data-bs-toggle="dropdown" class="dropdown-toggle"></div>  -->
                  <!--     <div class="col-sm-3">   <h3> <a href="All">All</a> </h3></div>  -->
                  <!--</div>-->
                  <!-- <b-->
                  <!--     <div class="row">-->
                  <!--   <div class="col-sm-3"><img  style="margin-left:10px; border-radius: 50%;" src="ProfileImages/icons/individual.png" alt="jacket" width="50" height="50" data-bs-toggle="dropdown" class="dropdown-toggle"></div>  -->
                  <!--     <div class="col-sm-3">   <h3> <a href="Individuals">Individuals</a> </h3></div>  -->
                  <!--</div>-->
                  <!--<b-->
                  <!--        <div class="row">-->
                  <!--   <div class="col-sm-3"><img  style="margin-left:10px; border-radius: 50%;" src="ProfileImages/icons/education.png" alt="jacket" width="50" height="50" data-bs-toggle="dropdown" class="dropdown-toggle"></div>  -->
                  <!--     <div class="col-sm-3">   <h3> <a href="Education">Education</a> </h3></div>  -->
                  <!--</div>-->
                  <!--  <b-->
                  <!--              <div class="row">-->
                  <!--   <div class="col-sm-3"><img  style="margin-left:10px; border-radius: 50%;" src="ProfileImages/icons/organization.png" alt="jacket" width="50" height="50" data-bs-toggle="dropdown" class="dropdown-toggle"></div>  -->
                  <!--     <div class="col-sm-3">   <h3> <a href="Organization">Organization</a> </h3></div>  -->
                  <!--</div>-->
               </div>
      </div>
   </body>
      @include('messageAjaxHomePage') 
     @include('CheckVideoCallStatus')
 
</html>