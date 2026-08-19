<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Dashboard;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->view('dashboard/index', [
            'title' => 'Painel Administrativo',
            'user' => Auth::user(),
            'counters' => Dashboard::counters(),
            'appointments' => Dashboard::upcomingAppointments(),
        ]);
    }
}
