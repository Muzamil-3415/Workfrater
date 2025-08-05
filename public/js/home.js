

function updateProfileImageFromPrevious() {
    
    var imageName = document.getElementById('imageName').value;
   // document.getElementById("original_profile_image").src = "ProfileImages/Images/" + imageName;
    window.location = "{{ route('UpdateProfileImageFromOldImages.get') }}?imageName=" + imageName;
}

function selectOldProfileImage(image_name) {
    $('#previousImages').modal('hide');
    document.getElementById('imageName').value = image_name;
    document.getElementById("updateProfileImage").src = "ProfileImages/Images/" + image_name;
    document.getElementById('confirmUploadFromOld').style.display = "flex";

}
function PreviewImagetOnChange() {
    var fileName = document.getElementById('customFile').value;
    
    if (fileName.includes(".png") || fileName.includes(".jpg") || fileName.includes(".jpeg")) {
        var oFReader = new FileReader();
        oFReader.readAsDataURL(document.getElementById("customFile").files[0]);
        oFReader.onload = function(oFREvent) {
            document.getElementById("updateProfileImage").src = oFREvent.target.result;
        };
    } else {
        document.getElementById('customFile').value = null;
    }
    document.getElementById('confirmUploadFromOld').style.display = "none";
   document.getElementById('confirmUpload').style.display = "block";

};

function PreviewCoverImagetOnChange() {
    document.getElementById('customCoverFile').width
    var fileName = document.getElementById('customCoverFile').value;
    
    if (fileName.includes(".png") || fileName.includes(".jpg") || fileName.includes(".jpeg")) {
        var oFReader = new FileReader();
        oFReader.readAsDataURL(document.getElementById("customCoverFile").files[0]);
        oFReader.onload = function(oFREvent) {
            const img = new Image();
            img.src=oFREvent.target.result;
            
            img.onload = function() {
                var width = this.width;
                var height = this.height;
                if(width > 600){
                    document.getElementById("coverImageSizeMessage").style.display="block";
                    document.getElementById("updateCoverImage").src ="images/home-banner.jpg";
                }else{
                    document.getElementById("coverImageSizeMessage").style.display="none";
                    document.getElementById("updateCoverImage").src = oFREvent.target.result;
                }
            };
        };
    } else {
        document.getElementById('customCoverFile').value = null;
    }
    document.getElementById('confirmUploadFromOld').style.display = "none";
   document.getElementById('confirmUpload').style.display = "block";

};

// Adding Post Function ...............................................................................................
var count = 0;

function UploadClick() {

    var len = document.getElementById("uploadImg").files.length;
    if (len == 0) {

        document.getElementById('uploadImg').click();
    } else {

        len = document.getElementById("uploadImg1").files.length;
        if (len == 0) {
            document.getElementById('uploadImg1').click();
        } else {
            len = document.getElementById("uploadImg2").files.length;
            if (len == 0) {
                document.getElementById('uploadImg2').click();
            } else {
                len = document.getElementById("uploadImg3").files.length;
                if (len == 0) {
                    document.getElementById('uploadImg3').click();
                } else {
                    len = document.getElementById("uploadImg4").files.length;
                    if (len == 0) {
                        document.getElementById('uploadImg4').click();
                    } else {
                        len = document.getElementById("uploadImg5").files.length;
                        if (len == 0) {
                            document.getElementById('uploadImg5').click();
                        } else {
                            len = document.getElementById("uploadImg6").files.length;
                            if (len == 0) {
                                document.getElementById('uploadImg6').click();
                            } else {
                                len = document.getElementById("uploadImg7").files.length;
                                if (len == 0) {
                                    document.getElementById('uploadImg7').click();
                                } else {
                                    len = document.getElementById("uploadImg8").files.length;

                                    if (len == 0) {
                                        document.getElementById('uploadImg8').click();
                                    }

                                }
                            }

                        }
                    }
                }
            }
        }

    }

}


function clearImages() {
    var element = document.getElementById("subPanelHolderImg");
    $('#imageAppender').empty();
    document.getElementById('uploadImg').value = "";
    document.getElementById('uploadImg1').value = "";
    document.getElementById('uploadImg2').value = "";
    document.getElementById('uploadImg3').value = "";
    document.getElementById('uploadImg4').value = "";
    document.getElementById('uploadImg5').value = "";
    document.getElementById('uploadImg6').value = "";
    document.getElementById('uploadImg7').value = "";
    document.getElementById('uploadImg8').value = "";

    element.style.display = "none";

    var element = document.getElementById("imgUploaderView");
    element.style.display = "block";

}

function PreviewImage() {

    $('#imageAppender').empty();
    document.getElementById("subPanelHolderImg").style.display = "block";

    var element = document.getElementById("imgUploaderView");
    element.style.display = "none";
    count = count + 1;


    var imageFiles = document.getElementById("uploadImg");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {



        var elem = document.createElement("img");
        elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
        elem.setAttribute("height", "100");
        elem.setAttribute("width", "110");
        elem.setAttribute("alt", "Flower");

        document.getElementById("imageAppender").appendChild(elem);
        document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
    }

    imageFiles = document.getElementById("uploadImg1");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {

        var elem = document.createElement("img");
        elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
        elem.setAttribute("height", "100");
        elem.setAttribute("width", "110");
        elem.setAttribute("alt", "Flower");

        document.getElementById("imageAppender").appendChild(elem);
        document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
    }
    imageFiles = document.getElementById("uploadImg2");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {

        var elem = document.createElement("img");
        elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
        elem.setAttribute("height", "100");
        elem.setAttribute("width", "110");
        elem.setAttribute("alt", "Flower");

        document.getElementById("imageAppender").appendChild(elem);
        document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
    }

    imageFiles = document.getElementById("uploadImg4");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {

        var elem = document.createElement("img");
        elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
        elem.setAttribute("height", "100");
        elem.setAttribute("width", "110");
        elem.setAttribute("alt", "Flower");

        document.getElementById("imageAppender").appendChild(elem);
        document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
    }
    imageFiles = document.getElementById("uploadImg5");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {

        var elem = document.createElement("img");
        elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
        elem.setAttribute("height", "100");
        elem.setAttribute("width", "110");
        elem.setAttribute("alt", "Flower");

        document.getElementById("imageAppender").appendChild(elem);
        document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
    }


    imageFiles = document.getElementById("uploadImg6");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {

        var elem = document.createElement("img");
        elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
        elem.setAttribute("height", "100");
        elem.setAttribute("width", "110");
        elem.setAttribute("alt", "Flower");

        document.getElementById("imageAppender").appendChild(elem);
        document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
    }

    imageFiles = document.getElementById("uploadImg7");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {

        var elem = document.createElement("img");
        elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
        elem.setAttribute("height", "100");
        elem.setAttribute("width", "110");
        elem.setAttribute("alt", "Flower");

        document.getElementById("imageAppender").appendChild(elem);
        document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
    }
    imageFiles = document.getElementById("uploadImg8");
    filesLength = imageFiles.files.length;
    for (var i = 0; i < filesLength; i++) {

        var elem = document.createElement("img");
        elem.setAttribute("src", URL.createObjectURL(imageFiles.files[i]));
        elem.setAttribute("height", "100");
        elem.setAttribute("width", "110");
        elem.setAttribute("alt", "Flower");

        document.getElementById("imageAppender").appendChild(elem);
        document.getElementById("imageAppender").appendChild(document.createTextNode("  "));
    }
   
};
//Addign Social Media Links.........................................................

function showFacebook() {
    //document.getElementById("personalFacebook").style.display = "flex";
    var linkUrl = document.getElementById("facebookURL").value;
    if (linkUrl.includes('http://') == false && linkUrl.includes('https://') == false) {
        linkUrl = 'https://' + linkUrl;
    }
    document.getElementById("personalFacebookUrl").innerHTML = linkUrl;
    document.getElementById('personalFacebookUrl').href = document.getElementById("facebookURL").value;
    document.getElementById('facebookImageUrl').href = document.getElementById("facebookURL").value;
    
    addSocialLinkToDB(document.getElementById("facebookURL").value, "facebook");
}


function linkdin() {
    //document.getElementById("personalLinkdin").style.display = "flex";
    var linkUrl = document.getElementById("linkdinURL").value;
    if (linkUrl.includes('http://') == false && linkUrl.includes('https://') == false) {
        linkUrl = 'https://' + linkUrl;
    }
    document.getElementById("personalLinkdinUrl").innerHTML = linkUrl;
    document.getElementById('personalLinkdinUrl').href = document.getElementById("linkdinURL").value;
    document.getElementById('linkedinImageUrl').href = document.getElementById("linkdinURL").value;
    addSocialLinkToDB(document.getElementById("linkdinURL").value, "linkdin");
}

function instagram() {
   // document.getElementById("personalInstagram").style.display = "flex";
    var linkUrl = document.getElementById("instagramURL").value;
    if (linkUrl.includes('http://') == false && linkUrl.includes('https://') == false) {
        linkUrl = 'https://' + linkUrl;
    }
    document.getElementById("personalInstagramUrl").innerHTML = linkUrl;
    document.getElementById('personalInstagramUrl').href = document.getElementById("instagramURL").value;
    document.getElementById('instagramImageUrl').href = document.getElementById("instagramURL").value;
    
    addSocialLinkToDB(document.getElementById("instagramURL").value, "instagram");
}

function youtube() {
    //document.getElementById("personalYoutube").style.display = "flex";
    var linkUrl = document.getElementById("youtubeURL").value;
    if (linkUrl.includes('http://') == false && linkUrl.includes('https://') == false) {
        linkUrl = 'https://' + linkUrl;
    }
    document.getElementById("personalYoutubeUrl").innerHTML = linkUrl;
    document.getElementById('personalYoutubeUrl').href = document.getElementById("youtubeURL").value;
    document.getElementById('youtubeImageUrl').href = document.getElementById("youtubeURL").value;
    addSocialLinkToDB(document.getElementById("youtubeURL").value, "youtube");
}

function github() {
  //  document.getElementById("personalGithub").style.display = "flex";
    var linkUrl = document.getElementById("githubURL").value;
    if (linkUrl.includes('http://') == false && linkUrl.includes('https://') == false) {
        linkUrl = 'https://' + linkUrl;
    }
    document.getElementById("personalGithubUrl").innerHTML = linkUrl;
    document.getElementById('personalGithubUrl').href = document.getElementById("githubURL").value;
    document.getElementById('githubImageUrl').href = document.getElementById("githubURL").value;
    
    
    addSocialLinkToDB(document.getElementById("githubURL").value, "github");
}



function twitter() {
   // document.getElementById("personaltwiter").style.display = "flex";
    var linkUrl = document.getElementById("twitterURL").value;
    if (linkUrl.includes('http://') == false && linkUrl.includes('https://') == false) {
        linkUrl = 'https://' + linkUrl;
    }
    document.getElementById("personaltwiterUrl").innerHTML = linkUrl;
    document.getElementById('personaltwiterUrl').href = document.getElementById("twitterURL").value;
    document.getElementById('twiterImageUrl').href = document.getElementById("twitterURL").value;
    
    addSocialLinkToDB(document.getElementById("twitterURL").value, "twitter");
}

//.......................................................................................
//Post Like Function ..............................................................
function LikeFunction(postID) {
    var email_id = document.getElementById("postEmailid").value;
    var post_liker_email_id = document.getElementById("postEmailid").value;


    $.ajax({

        type: 'POST',
        url: "{{ route('LikePost.post') }}",

        data: {
            'email_id': email_id,
            'postID': postID
        },
        success: function(data) {


            if (data == 'done') {
                document.getElementById("likeButton" + postID).src =
                    "ProfileImages/icons/likegreen.png";

                var countt = document.getElementById("likeCounting" + postID).textContent;
                if (countt.length == 0) {
                    countt = "1";
                } else {
                    var b = parseInt(countt);
                    b = b + 1;
                    countt = b + "";
                }
                document.getElementById("likeCounting" + postID).textContent = countt;

            }
            if (data == 'unlike') {

                document.getElementById("likeButton" + postID).src = "ProfileImages/icons/like.png";

                var countt = document.getElementById("likeCounting" + postID).textContent;
                if (countt.length == 0) {
                    countt = "1";
                } else {
                    var b = parseInt(countt);
                    b = b - 1;
                    countt = b + "";
                }
                document.getElementById("likeCounting" + postID).textContent = countt;
            }

        },
        error: function(xhr, status, error) {
            alert(xhr.responseText);
        }
    });


}



//Edit Working Experience............................
function stillWorkingWorkingExp(id) {


    if (id == 'stillWorkingWorkingExp1') {
        document.getElementById("stillWorkingWorkingExp2").checked = false;
        document.getElementById("stillWorkingWorkingExp3").checked = false;
        if (document.getElementById("stillWorkingWorkingExp1").checked == false) {
            document.getElementById("yeartoWorkExp1").style.display = 'block';
            document.getElementById("stillWorkingWorkingExp1").value = 0;
        } else {
            document.getElementById("yeartoWorkExp1").style.display = 'none';
            document.getElementById("stillWorkingWorkingExp1").value = 1;
        }
        document.getElementById("yeartoWorkExp2").style.display = 'block';
        document.getElementById("yeartoWorkExp3").style.display = 'block';
    }
    if (id == 'stillWorkingWorkingExp2') {
        document.getElementById("stillWorkingWorkingExp1").checked = false;
        document.getElementById("stillWorkingWorkingExp3").checked = false;
        if (document.getElementById("stillWorkingWorkingExp2").checked == false) {
            document.getElementById("yeartoWorkExp2").style.display = 'block';
            document.getElementById("stillWorkingWorkingExp2").value = 0;
        } else {
            document.getElementById("yeartoWorkExp2").style.display = 'none';
            document.getElementById("stillWorkingWorkingExp2").value = 1;
        }

        document.getElementById("yeartoWorkExp1").style.display = 'block';
        document.getElementById("yeartoWorkExp3").style.display = 'block';

    }
    if (id == 'stillWorkingWorkingExp3') {
        document.getElementById("stillWorkingWorkingExp1").checked = false;
        document.getElementById("stillWorkingWorkingExp2").checked = false;

        if (document.getElementById("stillWorkingWorkingExp3").checked == false) {
            document.getElementById("yeartoWorkExp3").style.display = 'block';
            document.getElementById("stillWorkingWorkingExp3").value = 0;
        } else {
            document.getElementById("yeartoWorkExp3").style.display = 'none';
            document.getElementById("stillWorkingWorkingExp3").value = 1;
        }
        document.getElementById("yeartoWorkExp1").style.display = 'block';
        document.getElementById("yeartoWorkExp2").style.display = 'block';
    }

}



function stillWorking(id) {

    if (id == 'stillworking1') {
        document.getElementById("stillworking2").checked = false;
        document.getElementById("stillworking3").checked = false;
        if (document.getElementById("stillworking1").checked == false) {
            document.getElementById("yearto1").style.display = 'block';
            document.getElementById("stillworking1").value = 0;
        } else {
            document.getElementById("yearto1").style.display = 'none';
            document.getElementById("stillworking1").value = 1;
        }
        document.getElementById("yearto2").style.display = 'block';
        document.getElementById("yearto3").style.display = 'block';
    }
    if (id == 'stillworking2') {
        document.getElementById("stillworking1").checked = false;
        document.getElementById("stillworking3").checked = false;
        if (document.getElementById("stillworking2").checked == false) {
            document.getElementById("yearto2").style.display = 'block';
            document.getElementById("stillworking2").value = 0;
        } else {
            document.getElementById("yearto2").style.display = 'none';
            document.getElementById("stillworking2").value = 1;
        }

        document.getElementById("yearto1").style.display = 'block';
        document.getElementById("yearto3").style.display = 'block';

    }
    if (id == 'stillworking3') {
        document.getElementById("stillworking1").checked = false;
        document.getElementById("stillworking2").checked = false;

        if (document.getElementById("stillworking3").checked == false) {
            document.getElementById("yearto3").style.display = 'block';
            document.getElementById("stillworking3").value = 0;
        } else {
            document.getElementById("yearto3").style.display = 'none';
            document.getElementById("stillworking3").value = 1;
        }
        document.getElementById("yearto1").style.display = 'block';
        document.getElementById("yearto2").style.display = 'block';
    }

}











