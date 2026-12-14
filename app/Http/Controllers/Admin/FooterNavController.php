<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterNavGroup;
use App\Models\FooterNavLink;
use App\View\Composers\FooterComposer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FooterNavController extends Controller
{
    public function index(): View
    {
        return view('admin.footer.nav', [
            'groups' => FooterNavGroup::ordered()->with('links')->get(),
        ]);
    }

    public function storeGroup(Request $request): RedirectResponse
    {
        FooterNavGroup::create($this->validatedGroup($request));

        FooterComposer::flush();

        return back()->with('status', 'Navigation group created.');
    }

    public function updateGroup(Request $request, FooterNavGroup $group): RedirectResponse
    {
        $group->update($this->validatedGroup($request));

        FooterComposer::flush();

        return back()->with('status', 'Navigation group updated.');
    }

    public function destroyGroup(FooterNavGroup $group): RedirectResponse
    {
        $group->delete();

        FooterComposer::flush();

        return back()->with('status', 'Navigation group deleted.');
    }

    public function storeLink(Request $request): RedirectResponse
    {
        FooterNavLink::create($this->validatedLink($request));

        FooterComposer::flush();

        return back()->with('status', 'Link added.');
    }

    public function updateLink(Request $request, FooterNavLink $link): RedirectResponse
    {
        $link->update($this->validatedLink($request));

        FooterComposer::flush();

        return back()->with('status', 'Link updated.');
    }

    public function destroyLink(FooterNavLink $link): RedirectResponse
    {
        $link->delete();

        FooterComposer::flush();

        return back()->with('status', 'Link removed.');
    }

    private function validatedGroup(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function validatedLink(Request $request): array
    {
        $data = $request->validate([
            'footer_nav_group_id' => ['required', 'exists:footer_nav_groups,id'],
            'label' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:500', 'regex:/^(https?:\/\/|\/|#)/'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
