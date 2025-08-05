<?php

namespace App\Facades;

use App\Models\PostJob;
use Illuminate\Support\Facades\Session;

class GetJobPostData
{
   public static function checkIsUserApplyForJob($isPostIsJobPost, $postedPersonEmail, $jobId)
   {


      //  $email_id = Session::get('emailId');
      if ($isPostIsJobPost = "Yes") {

         $result4 = PostJob::where([['email_address', $postedPersonEmail], ['job_id', $jobId]])->get();


      }



      return $result4;



   }
}

?>