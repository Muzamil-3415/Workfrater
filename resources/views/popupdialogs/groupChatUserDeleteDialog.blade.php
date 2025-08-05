

<div class="modal fade" id="ChatGroupDeleteUserFromGroup{{$InboxUserArrayData['ChatGroupId']}}" tabindex="-1" role="dialog" style="max-height: 80vh;"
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
                                                                            <a  href="#"  target="_blank" onclick="setGroupIdandRecEmailAdd('{{$InboxUserArrayData['ChatGroupId']}}','{{$chatGroupInfoRow['receiver_email_id']}}');" class="single-item" data-bs-toggle="modal" data-bs-target="#deleteConversationModalForGroup">
                                                                                                                        <div class="icon-box" style="float:left;color:black;">
                                                                                                                            <i class="fa fa-user" aria-hidden="true"></i>
                                                                                                                        </div>
                                                                                                                        <div class="content-box" style="float:left;margin-left:10px;">
                                                                                                                            <div>Delete User</div>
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


                                                    	<!-- Delete Conversation modal -->
			<div class="modal fade" id="deleteConversationModalForGroup" tabindex="-1" aria-labelledby="deleteConversationModalLabel" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="deleteConversationModalLabel">Delete User</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
							<div class="text-center">
								<p>Are your sure you want to delete this conversation?</p>
								<div class="d-flex gap-1 justify-content-center">
									<button type="button" class="wf-btn wf-btn-primary text-mini" data-bs-dismiss="modal">Cancel</button>
									<button type="button" class="wf-btn wf-btn-danger text-mini" onclick="DeleteUserFromGroup();">Yes</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>