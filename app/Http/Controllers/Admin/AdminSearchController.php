<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnershipEnquiry;
use App\Models\Policy;
use App\Models\Post;
use Illuminate\Http\Request;

class AdminSearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $results = ['enquiries' => collect(), 'posts' => collect(), 'policies' => collect()];

        if (strlen($q) >= 2) {
            $results['enquiries'] = PartnershipEnquiry::where(fn ($w) => $w->where('full_name', 'like', "%{$q}%")->orWhere('company_name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))
                ->latest()->take(8)->get();
            $results['posts'] = Post::where('title', 'like', "%{$q}%")->latest()->take(8)->get();
            $results['policies'] = Policy::where('title', 'like', "%{$q}%")->latest()->take(8)->get();
        }

        return view('admin.search', ['q' => $q, 'results' => $results]);
    }
}
