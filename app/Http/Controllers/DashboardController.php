<?php

namespace App\Http\Controllers;

use App\Enums\RoleEnum;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $role = $user->role->name;

        return match ($user->role->name) {
            RoleEnum::SUPER_ADMIN->value => view(
                'dashboard.admin',
                [
                    'role' => $role,
                    'totalUsers' => User::count(),
                    'totalCategories' => Category::count(),
                    'totalTickets' => Ticket::count(),
                ]
            ),

            RoleEnum::HELPDESK->value => view(
                'dashboard.helpdesk',
                [
                    'role' => $role,
                    'totalTickets' => Ticket::count(),
                    'unassigned' => Ticket::whereNull(
                        'assigned_to'
                    )->count(),
                    'inProgress' => Ticket::where(
                        'status',
                        Ticket::STATUS_IN_PROGRESS
                    )->count(),
                    'completed' => Ticket::where(
                        'status',
                        Ticket::STATUS_COMPLETED
                    )->count(),

                    'rejected' => Ticket::where(
                        'status',
                        Ticket::STATUS_REJECTED
                    )->count(),
                ]
            ),

            RoleEnum::PETUGAS->value => view(
                'dashboard.petugas',
                [
                    'role' => $role,
                    'totalTickets' => Ticket::where(
                        'assigned_to',
                        $user->id
                    )->count(),
                    'inProgress' => Ticket::where(
                        'assigned_to',
                        $user->id
                    )
                        ->where(
                            'status',
                            Ticket::STATUS_IN_PROGRESS
                        )
                        ->count(),
                    'completed' => Ticket::where(
                        'assigned_to',
                        $user->id
                    )
                        ->where(
                            'status',
                            Ticket::STATUS_COMPLETED
                        )
                        ->count(),
                    'rejected' => Ticket::where(
                        'assigned_to',
                        $user->id
                    )
                        ->where(
                            'status',
                            Ticket::STATUS_REJECTED
                        )
                        ->count(),
                ]
            ),

            RoleEnum::PEMOHON->value => view(
                'dashboard.pemohon',
                [
                    'role' => $role,
                    'totalTickets' => Ticket::where(
                        'user_id',
                        $user->id
                    )->count(),
                    'inProgress' => Ticket::where(
                        'user_id',
                        $user->id
                    )
                        ->where(
                            'status',
                            Ticket::STATUS_IN_PROGRESS
                        )
                        ->count(),
                    'completed' => Ticket::where(
                        'user_id',
                        $user->id
                    )
                        ->where(
                            'status',
                            Ticket::STATUS_COMPLETED
                        )
                        ->count(),
                    'rejected' => Ticket::where(
                        'user_id',
                        $user->id
                    )
                        ->where(
                            'status',
                            Ticket::STATUS_REJECTED
                        )
                        ->count(),
                ]
            ),
            default => abort(403)
        };
    }
}
