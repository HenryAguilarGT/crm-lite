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
        $user = auth()->user();
        $isAdmin = $user->isAdmin();

        $queryBase = function ($model) use ($isAdmin, $user) {
            return $isAdmin ? $model : $model->where('assigned_user_id', $user->id);
        };

        $stats = [
            'companies' => (clone $queryBase(Company::query()))->count(),
            'contacts' => (clone $queryBase(Contact::query()))->count(),
            'leads' => (clone $queryBase(Lead::query()))->count(),
            'leads_won' => (clone $queryBase(Lead::query()))->where('status', 'ganado')->count(),
            'leads_lost' => (clone $queryBase(Lead::query()))->where('status', 'perdido')->count(),
            'pending_activities' => Activity::where('is_completed', false)
                ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id))
                ->count(),
            'upcoming_activities' => Activity::where('is_completed', false)
                ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id))
                ->whereNotNull('scheduled_at')
                ->where('scheduled_at', '>=', now())
                ->count(),
            'total_value' => (clone $queryBase(Lead::query()))->where('status', 'abierto')->sum('estimated_value'),
        ];

        $recentContacts = Contact::with('company')
            ->when(! $isAdmin, fn ($q) => $q->where('assigned_user_id', $user->id))
            ->orderBy('created_at', 'desc')
            ->limit(5)->get();

        $recentLeads = Lead::with(['contact', 'company'])
            ->when(! $isAdmin, fn ($q) => $q->where('assigned_user_id', $user->id))
            ->orderBy('created_at', 'desc')
            ->limit(5)->get();

        return view('dashboard', compact('stats', 'recentContacts', 'recentLeads'));
    }
}
