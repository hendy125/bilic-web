<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ContactMessage;
use App\Models\Program;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'programs'        => Program::count(),
            'activities'      => Activity::count(),
            'messages_total'  => ContactMessage::count(),
            'messages_unread' => ContactMessage::unread()->count(),
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentActivities = Activity::latest()->take(5)->get();

        return view('admin.dashboard.index', compact('stats', 'recentMessages', 'recentActivities'));
    }
}
