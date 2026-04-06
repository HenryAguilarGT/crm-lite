<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Lead;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'companies' => Company::count(),
            'contacts' => Contact::count(),
            'leads' => Lead::count(),
            'leads_won' => Lead::where('status', 'ganado')->count(),
            'leads_lost' => Lead::where('status', 'perdido')->count(),
            'pending_activities' => Activity::where('is_completed', false)->count(),
            'upcoming_activities' => Activity::where('is_completed', false)
                ->whereNotNull('scheduled_at')
                ->where('scheduled_at', '>=', now())
                ->count(),
            'total_value' => Lead::where('status', 'abierto')->sum('estimated_value'),
        ];

        $recentContacts = Contact::with('company')->orderBy('created_at', 'desc')->limit(5)->get();
        $recentLeads = Lead::orderBy('created_at', 'desc')->limit(5)->get();

        return view('dashboard', compact('stats', 'recentContacts', 'recentLeads'));
    }
}
