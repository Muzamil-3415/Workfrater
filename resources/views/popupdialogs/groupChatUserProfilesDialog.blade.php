

<div class="modal fade" id="ChatGroupUserProfiles{{$InboxUserArrayData['ChatGroupId']}}" tabindex="-1" role="dialog" style="max-height: 80vh;"
                                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document" style="max-height: 80vh; ">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                
                                                                    <div><h4>Chat Group Users</h4></div>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body" style="overflow-y: auto;" id="UserAppends">
                                                                    @if(isset($chatGroupInfo))
                                                                @foreach ($chatGroupInfo as $chatGroupInfoRow)  
                                                                        <div class="row" style="margin-top:3px;border-bottom:1px solid #EEEAE9;">
                                                                            <div class="col-2 d-flex justify-content-center align-items-center custom-height"><img
                                                                                    src="ProfileImages\Images\{{$chatGroupInfoRow['ProfilePicture']}}"
                                                                                    style="width:50px;height:50px;border-radius:50%;"></div>
                                                                            <div class="col-4">
                                                                                <p style="padding:0px;margin:0px;">
                                                                                    {{$chatGroupInfoRow['fullName']}}
                                                                                </p>
                                                                                <p style="padding:0px;margin:0px;font-size:12px;">    {{$chatGroupInfoRow['receiver_email_id']}}</p>
                                                                            </div>
                                                                        
                                                                            <div class="col-4 d-flex justify-content-center align-items-center custom-height" >
                                                                            <a  href="{{ route('UserProfile') }}?profileUserEmailID=<?php    echo  $chatGroupInfoRow['receiver_email_id']; ?>"  target="_blank" class="single-item">
                                                                                                                        <div class="icon-box" style="float:left;color:black;">
                                                                                                                            <i class="fa fa-user" aria-hidden="true"></i>
                                                                                                                        </div>
                                                                                                                        <div class="content-box" style="float:left;margin-left:10px;">
                                                                                                                            <div>View Profile</div>
                                                                                                                        </div>
                                                                                                                    </a>
                                                                                
                                                                                
                                                                                </div>
                                                                        </div>
                                                                    @endforeach
                                                                    @endif

                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>