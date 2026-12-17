<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NetworkLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NetworkAdminController extends Controller
{
    /**
     * Category choices shared by the form and validation.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'flagship' => 'Flagship gateway',
        'future_african' => 'Future African gateway',
        'international_hub' => 'International collection hub',
    ];

    public const STATUSES = [
        'development' => 'In development',
        'planned' => 'Planned',
        'potential' => 'Potential',
        'ready' => 'Ready',
        'live' => 'Live',
    ];

    public const FACILITY_TYPES = [
        'gateway' => 'Gateway',
        'collection_hub' => 'Collection & consolidation hub',
    ];

    public const OPERATORS = [
        'group' => 'Group-operated',
        'partner' => 'Partner-operated',
        'tbd' => 'To be determined',
    ];

    public function index(): View
    {
        return view('admin.network.index', [
            'locations' => NetworkLocation::ordered()->get()->groupBy('category'),
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
            'operators' => self::OPERATORS,
        ]);
    }

    public function create(): View
    {
        return view('admin.network.form', [
            'location' => new NetworkLocation(['category' => 'future_african', 'status' => 'planned']),
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
            'facilityTypes' => self::FACILITY_TYPES,
            'operators' => self::OPERATORS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        NetworkLocation::create($this->validated($request));

        return redirect()->route('dashboard.network.index')->with('status', 'Network location added.');
    }

    public function edit(NetworkLocation $location): View
    {
        return view('admin.network.form', [
            'location' => $location,
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
            'facilityTypes' => self::FACILITY_TYPES,
            'operators' => self::OPERATORS,
        ]);
    }

    public function update(Request $request, NetworkLocation $location): RedirectResponse
    {
        $location->update($this->validated($request));

        return redirect()->route('dashboard.network.index')->with('status', 'Network location updated.');
    }

    public function destroy(NetworkLocation $location): RedirectResponse
    {
        $location->delete();

        return redirect()->route('dashboard.network.index')->with('status', 'Network location removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'country' => ['required', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'in:'.implode(',', array_keys(self::CATEGORIES))],
            'facility_type' => ['required', 'in:'.implode(',', array_keys(self::FACILITY_TYPES))],
            'status' => ['required', 'in:'.implode(',', array_keys(self::STATUSES))],
            'operator_relationship' => ['required', 'in:'.implode(',', array_keys(self::OPERATORS))],
            'services' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:190'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
