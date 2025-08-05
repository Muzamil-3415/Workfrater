<?php
$seenIcon = (!!$seen ? 'check-double' : 'check');
$timeAndSeen = "<span data-time='$created_at' class='message-time'>
        ".($isSender ? "<span class='fas fa-$seenIcon' seen'></span>" : '' )." <span class='time'>$timeAgo</span>
    </span>";
?>
<style>
    
    .message-card.mc-sender .message{
        background: white !important;
        color: black !important;
    }
    
</style>
<div class="message-card @if($isSender) mc-sender @endif" data-id="{{ $id }}">
    {{-- Delete Message Button --}}
    {{-- Card --}}
    <div class="message-card-content">
        @php
            $messageData = App\Models\ChMessage::where('id', $id)->first();
            $formatData = formatMessageForReturn($messageData);
        @endphp
        <div class="image-wrapper" style="text-align: {{$isSender ? 'end' : 'start'}}">
            {!! $formatData !!}
            {!! $timeAndSeen !!}
        </div>
    </div>
    @if ($isSender)
        <div class="actions">
            <i style="margin-top: -10px" class="fas fa-trash delete-btn" data-id="{{ $id }}"></i>
        </div>
    @endif
</div>
