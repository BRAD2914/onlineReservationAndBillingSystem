<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Catalog;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Catalog::services()->ordered()->get();
        $amenities = Catalog::amenities()->ordered()->get();
        $serviceCategories = Catalog::getServiceCategories();
        
        return view('services.index', compact('services', 'amenities', 'serviceCategories'));
    }

    public function create()
    {
        $categories = Catalog::getServiceCategories();
        return view('services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'        => 'required|in:service,amenity',
            'name'        => 'required|string|max:255',
            'category'    => 'required_if:type,service|nullable|string|max:100',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'unit'        => 'required|string|max:100',
            'is_active'   => 'boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        
        // Auto-set category for amenities based on price
        if ($validated['type'] === 'amenity') {
            $validated['category'] = ((float)$validated['price'] > 0) ? 'extras' : 'amenity';
        }

        Catalog::create($validated);

        \App\Models\ActivityLog::log(
            $validated['type'] . '_created',
            ucfirst($validated['type']) . " created: {$validated['name']}"
        );

        return redirect()->route('services.index')->with('success', ucfirst($validated['type']) . ' created successfully');
    }

    public function edit(Catalog $service)
    {
        $categories = Catalog::getServiceCategories();
        return view('services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Catalog $service)
    {
        $validated = $request->validate([
            'type'        => 'required|in:service,amenity',
            'name'        => 'required|string|max:255',
            'category'    => 'required_if:type,service|nullable|string|max:100',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'unit'        => 'required|string|max:100',
            'is_active'   => 'boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? $service->sort_order;
        
        // Auto-set category for amenities based on price
        if ($validated['type'] === 'amenity') {
            $validated['category'] = ((float)$validated['price'] > 0) ? 'extras' : 'amenity';
        }

        $service->update($validated);

        \App\Models\ActivityLog::log(
            $validated['type'] . '_updated',
            ucfirst($validated['type']) . " updated: {$validated['name']}"
        );

        return redirect()->route('services.index')->with('success', ucfirst($validated['type']) . ' updated successfully');
    }

    public function destroy(Catalog $service)
    {
        $name = $service->name;
        $type = $service->type;
        $service->delete();

        \App\Models\ActivityLog::log(
            $type . '_deleted',
            ucfirst($type) . " deleted: {$name}"
        );

        return redirect()->route('services.index')->with('success', ucfirst($type) . ' deleted successfully');
    }

    public function toggleStatus(Catalog $service)
    {
        $service->update(['is_active' => !$service->is_active]);

        \App\Models\ActivityLog::log(
            $service->type . '_status_toggled',
            ucfirst($service->type) . " {$service->name} " . ($service->is_active ? 'activated' : 'deactivated')
        );

        return redirect()->back()->with('success', ucfirst($service->type) . ' status updated successfully');
    }
}
