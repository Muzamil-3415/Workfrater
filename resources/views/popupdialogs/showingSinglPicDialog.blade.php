<?php
if (strlen($uplaodedImagePath) > 0) {

    $imageArraySize = 0;
    $path = public_path($uplaodedImagePath);
    try {
        $files = array_slice(scandir($path), 2);
        $imageArraySize = count($files);

    } catch (Exception $e) {

    }
    if ($imageArraySize == 1) {

            $ImgeUrl = $uplaodedImagePath . "\\" . $files[0];
                                                                                                        ?>

<div class="single-message-box">
    @if($messageSide=="left")

    <div class="single-message-box-inner left" data-bs-toggle="modal"
    data-bs-target="#chatImageDialogBox<?php echo $recRow['id'];?>">

    @else
    <div class="single-message-box-inner right" data-bs-toggle="modal"
    data-bs-target="#chatImageDialogBox<?php echo $recRow['id'];?>">
    <div class="avatar"><img src="ProfileImages/Images/{{$recRow['profile_img']}}" alt="avatar"></div>
    @endif



        <div class="single-message p-0 bg-transparent">
            <div class="chat-media-gallery one-item">
                <div class="item-box">
                    <img src={{$ImgeUrl}} alt="img" />
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="chatImageDialogBox<?php echo $recRow['id'];?>" tabindex="-1"
    aria-labelledby="chatGalleryOneItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-center">
    <div class="modal-header" style="background-color:gray;">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left:auto;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

        <div class="modal-content">
            <div class="modal-body">
                <div id="chatMediaGalleryCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" data-interval="false" class="carousel slide pointer-event"
                        data-bs-ride="carousel">
                        <div class="carousel-item active">
                            <img src="{{$ImgeUrl}}" class="d-block w-100" alt="img" />
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php

    }
}

  ?>

