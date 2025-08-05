

                                                        <div class="modal fade" id="ChatGroupBlockUserFromGroup{{$InboxUserArrayData['ChatGroupId']}}" tabindex="-1" role="dialog" style="max-height: 80vh;"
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
                                                                            @if($chatGroupInfoRow['IsUserBlock']=='NO')
                                                                            <a  href="#" onclick="blockUserFromGroup('{{$InboxUserArrayData['ChatGroupId']}}','{{$chatGroupInfoRow['receiver_email_id']}}','YES');" class="single-item">
                                                                            @else
                                                                            <a  href="#" onclick="blockUserFromGroup('{{$InboxUserArrayData['ChatGroupId']}}','{{$chatGroupInfoRow['receiver_email_id']}}','NO');" class="single-item">
                                                                            @endif
                                                                                                                        <div class="icon-box" style="float:left;color:black;">
                                                                                                                            <i class="fa fa-user" aria-hidden="true"></i>
                                                                                                                        </div>
                                                                                                                     
                                                                                                                       @if($chatGroupInfoRow['IsUserBlock']=='NO')
                                                                                                                        <div class="content-box" style="float:left;margin-left:10px;">
                                                                                                                            <div>Block User</div>
                                                                                                                        </div>
                                                                                                                        @else
                                                                                                                        <div class="content-box" style="float:left;margin-left:10px;">
                                                                                                                            <div>UnBlock User</div>
                                                                                                                        </div>
                                                                                                                        @endif
                                                                             </a>

                                                                                
                                                                                
                                                                                </div>
                                                                        </div>
                                                                    @endforeach
                                                                    @endif

                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>


                                                    	<!-- Delete Conversation modal -->
