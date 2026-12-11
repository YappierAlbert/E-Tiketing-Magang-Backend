<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OfficerTicketController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'active');

        $query = Ticket::where(
            'assigned_to',
            $request->user()->id
        )->with([
            'user',
            'category',
            'attachments',
        ]);

        if ($status === 'active') {
            $query->whereIn('status', [
                Ticket::STATUS_IN_PROGRESS,
            ]);
        } elseif ($status) {
            $query->where('status', $status);
        }

        $tickets = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'officer.tickets.index',
            compact('tickets', 'status')
        );
    }

    public function show(Ticket $ticket)
    {
        abort_unless(
            $ticket->assigned_to === request()->user()->id,
            403
        );

        $ticket->load([
            'user',
            'category',
            'attachments',
            'assignedOfficer',
        ]);

        return view(
            'officer.tickets.show',
            compact('ticket')
        );
    }

    public function updateStatus(
        Ticket $ticket
    ) {
        abort_unless(
            $ticket->assigned_to === request()->user()->id,
            403
        );

        $status = request()->input('status');

        $allowedStatuses = [
            Ticket::STATUS_IN_PROGRESS,
            Ticket::STATUS_REJECTED,
        ];

        abort_unless(
            in_array($status, $allowedStatuses),
            422
        );

        abort_unless(
            in_array($ticket->status, [
                Ticket::STATUS_IN_PROGRESS,
            ]),
            422
        );

        if (
            $status === Ticket::STATUS_IN_PROGRESS
        ) {
            abort(422);
        }

        $data = [
            'status' => $status,
        ];

        $ticket->update($data);

        return redirect()
            ->route('officer.tickets.show', $ticket)
            ->with(
                'success',
                'Status ticket berhasil diperbarui.'
            );
    }
    public function uploadResult(
        Request $request,
        Ticket $ticket
    ) {
        abort_unless(
            $ticket->assigned_to === request()->user()->id,
            403
        );

        $request->validate([
            'attachment' => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
            ],
        ]);

        $file = $request->file('attachment');

        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();

        $fileName = Str::uuid() . '.' . $extension;

        $filePath = $file->storeAs(
            'tickets/' . $ticket->id . '/results',
            $fileName,
            'local'
        );

        $oldAttachment = $ticket->attachments()->first();
        if ($oldAttachment) {
            Storage::disk('local')->delete(
                $oldAttachment->file_path
            );
            $oldAttachment->delete();
        }

        $ticket->attachments()->create([
            'original_name' => $originalName,
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_by' => request()->user()->id,
            'type' => 'result',
        ]);

        $ticket->update([
            'status' => Ticket::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        return redirect()
            ->route('officer.tickets.show', $ticket)
            ->with(
                'success',
                'File hasil berhasil diunggah dan ticket diselesaikan.'
            );
    }
}
