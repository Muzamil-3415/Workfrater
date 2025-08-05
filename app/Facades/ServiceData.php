<?php

namespace App\Facades;
use App\Models\ChatGroup;
use App\Models\UserModel;
use App\Models\Organisation;

use Illuminate\Support\Facades\Session;
class ServiceData
{

  public static function isUserIsOwnerOfChatGroup($chatGroupId)
  {
    $LikeInfo = "";
    $ownerName = "";
    $session_emailId = Session::get('emailId');
    $chatGroup = ChatGroup::where('chat_group_id', '=', $chatGroupId)->get();
    if (count($chatGroup) > 0) {
      foreach ($chatGroup as $roww) {
        $ownerName = $roww["owner_email"];
        break;

      }
    }
    if ($session_emailId == $ownerName) {
      return "Yes";
    } else {
      return "No";
    }

  }


  public static function checkIsUserIsActive($chatGroupId)
  {
    $session_emailId = Session::get('emailId');
    $chatGroup = ChatGroup::where('chat_group_id', '=', $chatGroupId)->get();
    if (count($chatGroup) == 1) {
      foreach ($chatGroup as $roww) {
        $email_id = $roww["owner_email"];
        if ($session_emailId != $email_id) {
          $resultInd = UserModel::where('email_id', $email_id)->get();
          if (count($resultInd) > 0) {
            foreach ($resultInd as $row) {
              return $row["account_status"];
            }
          }

          // else {
          //   $resultInd = Organisation::where('email_id', $email_id)->get();
          //   if (count($resultInd) > 0) {
          //     foreach ($resultInd as $row) {
          //       return $row["account_status"];
          //     }
          //   }

          // }
        } else {
          $email_id = $roww["participant_email"];

          if ($session_emailId != $email_id) {
            $resultInd = UserModel::where('email_id', $email_id)->get();
            if (count($resultInd) > 0) {
              foreach ($resultInd as $row) {
                return $row["account_status"];
              }
            }
            // else {
            //   $resultInd = Organisation::where('email_id', $email_id)->get();
            //   if (count($resultInd) > 0) {
            //     foreach ($resultInd as $row) {
            //       return $row["account_status"];
            //     }
            //   }

            // }
          }
        }
      }
    } else {
      return 'Active';
    }
  }


}



?>