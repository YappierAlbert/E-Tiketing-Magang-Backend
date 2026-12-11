<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function download(Attachment $attachment)
    {
        $ticket = $attachment->ticket;
        $user = request()->user();

        if (
            $user->role->name !== 'Super Admin' &&
            $user->role->name !== 'Helpdesk'
        ) {
            if (
                $user->role->name === 'Pemohon' &&
                $ticket->user_id !== $user->id
            ) {
                abort(403);
            }

            if (
                $user->role->name === 'Petugas' &&
                $ticket->assigned_to !== $user->id
            ) {
                abort(403);
            }

            if (!in_array($user->role->name, [
                'Pemohon',
                'Petugas',
            ])) {
                abort(403);
            }
        }

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($attachment->file_path),
            404
        );

        return response()->download(
            $disk->path($attachment->file_path),
            $attachment->original_name
        );
    }
}
