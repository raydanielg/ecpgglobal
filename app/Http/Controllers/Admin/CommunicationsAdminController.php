<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class CommunicationsAdminController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.communications.index', [
            'emails' => EmailLog::latest()->paginate(20)->withQueryString(),
            'subscribers' => NewsletterSubscriber::latest()->take(10)->get(),
            'subscriberCount' => NewsletterSubscriber::whereNull('unsubscribed_at')->count(),
            'mailer' => config('mail.default'),
            'from' => config('mail.from.address'),
        ]);
    }
}
