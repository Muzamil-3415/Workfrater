

<div class="modal fade" id="ConfirmDeleteChatGroup{{$InboxUserArrayData['ChatGroupId']}}" tabindex="-1" role="dialog" style="max-height: 80vh;"
                                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document" style="max-height: 80vh; ">
                                                            <div class="modal-content">
                                                                <div class="modal-header">

                                                                    <div><h4>Delete Chat Group</h4></div>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body" style="overflow-y: auto;" >
                                                                   Are you sure you want to delete the chat group?

                                                                </div>
                                                                <div class="modal-footer">
                                                                    <!-- No button - dismisses the modal -->
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                                                    <form method="POST" action="{{route('DeleteChatGroup')}}">
                                                                    @csrf
                                                                    <!-- Yes button - handle deletion -->
                                                                     <input type="hidden" value="{{$InboxUserArrayData['ChatGroupId']}}" name="chatGroupId">
                                                                    <button type="submit" class="btn btn-danger" >Yes</button>

                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    	<!-- Delete Conversation modal -->
