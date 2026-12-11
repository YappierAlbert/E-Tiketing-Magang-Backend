<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class TicketService
{
    public function __construct(
        protected TicketNumberService $ticketNumberService,
        protected FileUploadService $fileUploadService
    ) {
    }

    public function createTicket(
        User $user,
        Category $category,
        string $instanceName,
        string $title,
        string $description,
        UploadedFile $attachment
    ): Ticket {
        return DB::transaction(function () use (
            $user,
            $category,
            $instanceName,
            $title,
            $description,
            $attachment
        ) {
            $ticketNumber = $this->ticketNumberService
                ->generate($category);

            $ticket = Ticket::create([
                'ticket_number' => $ticketNumber,
                'user_id' => $user->id,
                'instance_name' => $instanceName,
                'category_id' => $category->id,
                'title' => $title,
                'description' => $description,
                'status' => Ticket::STATUS_IN_PROGRESS,
            ]);

            $this->fileUploadService->upload(
                $ticket,
                $attachment
            );

            return $ticket;
        });
    }
}
