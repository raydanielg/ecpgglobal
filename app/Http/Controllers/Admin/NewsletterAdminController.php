<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NewsletterAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.footer.subscribers', [
            'subscribers' => NewsletterSubscriber::latest('created_at')->paginate(20),
            'activeCount' => NewsletterSubscriber::subscribed()->count(),
        ]);
    }

    public function destroy(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back()->with('status', 'Subscriber removed.');
    }
}
