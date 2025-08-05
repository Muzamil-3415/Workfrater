<?php
use Chatify\Facades\ChatifyMessenger as Chatify;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\ChAttachment;

if (!function_exists('getJsonLocalization')) {
    function getJsonLocalization($file, $key)
    {

        $locale = app()->getLocale();
        $filePath = resource_path("lang/$locale/$file.json");

        if (file_exists($filePath)) {
            $data = json_decode(file_get_contents($filePath), true);
            return data_get($data, $key);
        }
        return null;
    }
}

function formatMessageForReturn($message)
{
    // Get attachments for this message
    $attachments = ChAttachment::where('message_id', $message->id)->get();

    $attachmentsHTML = '';
    foreach ($attachments as $attachment) {
        // Determine if it's an image
        $isImage = Str::startsWith($attachment->type, 'image/');

        if ($isImage) {

            $attachmentUrl =Storage::disk(config('chatify.storage_disk_name', 'public'))->url(
                config('chatify.attachments.folder', 'attachments') . '/' . $attachment->file
            );
            $attachmentUrl = Chatify::getAttachmentUrl($attachment->file);
            $attachmentsHTML .= '
                <div class="message-attachment image">
                    <a href="'.$attachmentUrl.'" target="_blank">
                        <div class="image-file chat-image" style="background-image: url(\''.$attachmentUrl.'\')"></div>
                    </a>
                    <div class="attachment-name">'.$attachment->original_name.'</div>
                </div>';
        } else {
            $attachmentUrl = Storage::disk(config('chatify.storage_disk_name', 'public'))->url(
                config('chatify.attachments.folder', 'attachments') . '/' . $attachment->file
            );

            $attachmentsHTML .= '
                <div class="message-attachment file">
                    <a href="'.$attachmentUrl.'" target="_blank">
                        <span class="fas fa-file"></span> '.$attachment->original_name.'
                    </a>
                </div>';
        }
    }

    // Construct and return the message HTML
    return '
        <div class="message-card mc-sender" data-id="'.$message->id.'">
            <div class="message-card-content">
                <div class="message">
                    '.($message->body ? nl2br($message->body) : '').'
                    '.$attachmentsHTML.'
                </div>
            </div>
        </div>';
}
