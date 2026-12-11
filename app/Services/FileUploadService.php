<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\Ticket;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class FileUploadService
{
    public function upload(
        Ticket $ticket,
        UploadedFile $file
    ): Attachment {
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();

        $fileName = Str::uuid() . '.' . $extension;

        $filePath = $file->storeAs(
            'tickets/' . $ticket->id,
            $fileName,
            'local'
        );

        return Attachment::create([
            'ticket_id' => $ticket->id,
            'original_name' => $originalName,
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ]);
    }
}
