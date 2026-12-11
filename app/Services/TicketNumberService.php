<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Ticket;

class TicketNumberService
{
    public function generate(Category $category): string
    {
        $date = now()->format('Ymd');

        $prefix = $category->code;

        $lastTicket = Ticket::where('category_id', $category->id)
            ->whereDate('created_at', now()->toDateString())
            ->orderByDesc('id')
            ->first();

        if ($lastTicket) {

            $lastNumber = (int) substr(
                $lastTicket->ticket_number,
                -4
            );

            $nextNumber = $lastNumber + 1;

        } else {

            $nextNumber = 1;

        }

        return sprintf(
            '%s-%s-%04d',
            $prefix,
            $date,
            $nextNumber
        );
    }
}
