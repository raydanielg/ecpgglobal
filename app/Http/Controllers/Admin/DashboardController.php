<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\MediaAsset;
use App\Models\NewsletterSubscriber;
use App\Models\PartnershipEnquiry;
use App\Models\Policy;
use App\Models\Post;
use App\Models\SecurityEvent;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $days = (int) $request->query('days', 30);
        abort_unless(in_array($days, [1, 7, 30, 90], true), 404);
        $since = now()->subDays($days)->startOfDay();

        $enquiriesByStatus = PartnershipEnquiry::where('created_at', '>=', $since)
            ->selectRaw('status, count(*) as n')
            ->groupBy('status')->pluck('n', 'status');

        $enquiryTrend = PartnershipEnquiry::where('created_at', '>=', $since)
            ->selectRaw('date(created_at) as day, count(*) as n')
            ->groupBy('day')->orderBy('day')->pluck('n', 'day');

        return view('dashboard', [
            'days' => $days,
            'metrics' => [
                'enquiries_total' => PartnershipEnquiry::where('created_at', '>=', $since)->count(),
                'enquiries_new' => PartnershipEnquiry::where('status', 'new')->count(),
                'enquiries_review' => PartnershipEnquiry::where('status', 'under_review')->count(),
                'enquiries_followup' => PartnershipEnquiry::where('status', 'follow_up')
                    ->orWhere(fn ($q) => $q->whereNotNull('follow_up_at')->where('follow_up_at', '<=', now()->addDays(2))->whereNotIn('status', ['completed', 'archived', 'closed']))->count(),
                'posts_published' => Post::whereNotNull('published_at')->count(),
                'posts_drafts' => Post::whereNull('published_at')->count(),
                'policies_published' => Policy::where('status', 'published')->count(),
                'policies_drafts' => Policy::where('status', '!=', 'published')->count(),
                'media_assets' => MediaAsset::count(),
                'media_pending' => MediaAsset::where('status', 'pending')->count(),
                'subscribers' => NewsletterSubscriber::whereNull('unsubscribed_at')->count(),
                'admins' => User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN, User::ROLE_EDITOR])->count(),
                'failed_logins' => SecurityEvent::where('type', SecurityEvent::TYPE_LOGIN_FAILED)->where('created_at', '>=', $since)->count(),
            ],
            'enquiryTrend' => $enquiryTrend,
            'enquiriesByStatus' => $enquiriesByStatus,
            'recentEnquiries' => PartnershipEnquiry::latest()->take(5)->get(),
            'recentAudit' => AdminAuditLog::with('user')->latest()->take(8)->get(),
            'recentSecurity' => SecurityEvent::latest()->take(6)->get(),
        ]);
    }
}
