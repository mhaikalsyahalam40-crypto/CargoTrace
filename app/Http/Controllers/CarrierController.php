<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CarrierController extends Controller
{
    /**
     * Display all carriers.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Carrier::class);
        $query = Carrier::query();

        // Search carrier
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('service_type', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $carriers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => Carrier::count(),
            'active' => Carrier::where('is_active', true)->count(),
            'inactive' => Carrier::where('is_active', false)->count(),
        ];

        return view('carriers.index', compact(
            'carriers',
            'stats'
        ));
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        Gate::authorize('create', Carrier::class);

        return view('carriers.create');
    }

    /**
     * Store new carrier.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Carrier::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'service_type' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        Carrier::create($validated);

        return redirect()
            ->route('admin.carriers.index')
            ->with('success', 'Carrier successfully added.');
    }

    /**
     * Display carrier details.
     */
    public function show(Carrier $carrier): View
    {
        Gate::authorize('view', $carrier);
        $carrier->load('shipments');

        return view('carriers.show', compact('carrier'));
    }

    /**
     * Show edit form.
     */
    public function edit(Carrier $carrier): View
    {
        Gate::authorize('update', $carrier);

        return view('carriers.edit', compact('carrier'));
    }

    /**
     * Update carrier.
     */
    public function update(
        Request $request,
        Carrier $carrier
    ): RedirectResponse {
        Gate::authorize('update', $carrier);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'service_type' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $carrier->update($validated);

        return redirect()
            ->route('admin.carriers.index')
            ->with('success', 'Carrier successfully updated.');
    }

    /**
     * Delete carrier.
     */
    public function destroy(Carrier $carrier): RedirectResponse
    {
        Gate::authorize('delete', $carrier);
        $carrier->delete();

        return redirect()
            ->route('admin.carriers.index')
            ->with('success', 'Carrier successfully deleted.');
    }
}
