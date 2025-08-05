<?php
if (strlen($uplaodedImagePath) > 0) {

    $imageArraySize = 0;
    $files=array() ;
    $path = public_path($uplaodedImagePath);
    try {
        $files = array_slice(scandir($path), 2);
        $imageArraySize = count($files);

    } catch (Exception $e) {

    }


    if ($imageArraySize > 4) {

        $ImgeUrl1 = $uplaodedImagePath . "\\" . $files[0];
        $ImgeUrl2 = $uplaodedImagePath . "\\" . $files[1];
        $ImgeUrl3 = $uplaodedImagePath . "\\" . $files[2];
        $ImgeUrl4 = $uplaodedImagePath . "\\" . $files[3];
        $imageArraySize = $imageArraySize - 4;

                                                                                                      ?>
<div class="single-message-box">
@if($messageSide=="left")
    <div class="single-message-box-inner left" data-bs-toggle="modal"
    data-bs-target="#chatImageDialogBox<?php echo $recRow['id'];?>">
    @else
    <div class="single-message-box-inner right" data-bs-toggle="modal"
    data-bs-target="#chatImageDialogBox<?php echo $recRow['id'];?>">
    <div class="avatar" style="width: 50px;height: 50px;overflow: hidden;border-radius: 50%;display: inline-block;border: 2px solid #ccc;"><img src="ProfileImages/Images/{{$recRow['profile_img']}}" alt="avatar" style="width: 100%;height: 100%;object-fit: cover;"></div>
    @endif

        <div class="single-message p-0 bg-transparent">
            <div class="chat-media-gallery more-than-four-item">
                <div class="item-box">
                    <img src={{$ImgeUrl1}} alt="img" />
                </div>
                <div class="item-box">
                    <img src={{$ImgeUrl2}} alt="img" />
                </div>
                <div class="item-box">
                    <img src={{$ImgeUrl3}} alt="img" />
                </div>
                <div class="item-box">
                    <img src={{$ImgeUrl4}} alt="img" />
                </div>
                <div class="number-layer">+{{$imageArraySize}}</div>
            </div>
        </div>
    </div>
</div>

<?php

    }

    ?>


<div class="modal fade" id="chatImageDialogBox<?php  echo $recRow['id'];?>" tabindex="-1"
    aria-labelledby="chatGalleryOneItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-center">
    <div class="modal-header" style="background-color:gray;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-left:auto;">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
        <div class="modal-content">
            <div class="modal-body">
                <div id="chatMediaGalleryCarousel<?php        echo $recRow['id'];?>" class="carousel slide"
                    data-bs-ride="carousel">
                    <div class="carousel-inner" data-interval="false" class="carousel slide pointer-event"
                        data-bs-ride="carousel">
                        <?php
                        $firstPic=FALSE;

                           foreach ($files as $imgName) {
                            $ImgeUrl = $uplaodedImagePath . "\\" .$imgName;
                            if($firstPic==FALSE){
                                $firstPic=TRUE;



                                ?>

                                 <div class="carousel-item active">
                                     <img src="{{$ImgeUrl}}" class="d-block w-100" alt="img" />
                                  </div>
                                <?php

                                   }else{


                                    ?>
                                   <div class="carousel-item">
                                     <img src="{{$ImgeUrl}}" class="d-block w-100" alt="img" />
                                  </div>

                                    <?php
                                     }
                                     }

                        ?>



                    </div>
                    <button class="carousel-control-prev" type="button" style="color:black;backgroun-color:gray;"
                        data-bs-target="#chatMediaGalleryCarousel<?php echo $recRow['id'];?>"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"
                            style="background-color: black;"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" style="color:black;" type="button" style="color:black;backgroun-color:gray;"
                        data-bs-target="#chatMediaGalleryCarousel<?php  echo $recRow['id'];?>"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"
                            style="background-color: black;"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>




<?php
}

  ?>