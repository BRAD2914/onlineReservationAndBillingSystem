<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\Catalog;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::latest()->paginate(15);

        // Build price history from each room's JSON column
        $allHistory = collect();
        foreach (Room::whereNotNull('price_history')->get() as $room) {
            foreach (array_reverse($room->price_history ?? []) as $entry) {
                $allHistory->push((object) array_merge($entry, [
                    'room_number' => $room->room_number,
                    'room_type'   => $room->room_type,
                    'room'        => $room,
                ]));
            }
        }
        $allHistory = $allHistory->sortByDesc('changed_at')->values();

        if ($request->filled('ph_room_type')) {
            $allHistory = $allHistory->filter(fn($e) => $e->room_type === $request->ph_room_type)->values();
        }

        $roomTypes   = Room::select('room_type')->distinct()->orderBy('room_type')->pluck('room_type');
        $latestRates = Room::all()->mapWithKeys(fn($r) => [
            $r->room_type => (object)['new_rate' => $r->rate_per_night, 'room_type' => $r->room_type]
        ]);

        // Paginate manually
        $page        = $request->get('ph_page', 1);
        $perPage     = 15;
        $priceHistory = new \Illuminate\Pagination\LengthAwarePaginator(
            $allHistory->forPage($page, $perPage)->values(),
            $allHistory->count(),
            $perPage,
            $page,
            ['pageName' => 'ph_page', 'path' => route('rooms.index'), 'query' => $request->query()]
        );

        // Amenities & Services catalog for the catalog tab
        $allAmenities = Catalog::amenities()->ordered()->get();
        $allServices  = Catalog::services()->ordered()->get();

        return view('rooms.index', compact('rooms', 'priceHistory', 'roomTypes', 'latestRates', 'allAmenities', 'allServices'));
    }

    // ── Amenity CRUD ─────────────────────────────────────────────────

    public function storeAmenity(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'price'      => 'required|numeric|min:0',
            'unit'       => 'required|string|max:50',
            'icon'       => 'nullable|string|max:50',
            'is_active'  => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);
        $validated['type']       = 'amenity';
        $validated['category']   = ((float)$request->input('price', 0) > 0) ? 'extras' : 'amenity';
        $validated['is_active']  = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        Catalog::create($validated);
        return redirect()->route('rooms.index', ['tab' => 'catalog'])->with('success', 'Amenity added successfully');
    }

    public function updateAmenity(Request $request, Catalog $amenity)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:100',
            'price'      => 'required|numeric|min:0',
            'unit'       => 'required|string|max:50',
            'icon'       => 'nullable|string|max:50',
            'is_active'  => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $amenity->update($validated);
        return redirect()->route('rooms.index', ['tab' => 'catalog'])->with('success', 'Amenity updated successfully');
    }

    public function destroyAmenity(Catalog $amenity)
    {
        $amenity->delete();
        return redirect()->route('rooms.index', ['tab' => 'catalog'])->with('success', 'Amenity deleted');
    }

    // ── Service CRUD ─────────────────────────────────────────────────

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'unit'        => 'required|string|max:100',
            'icon'        => 'nullable|string|max:100',
            'is_active'   => 'boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
        $validated['type']       = 'service';
        $validated['is_active']  = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        Catalog::create($validated);
        return redirect()->route('rooms.index', ['tab' => 'catalog'])->with('success', 'Service added successfully');
    }

    public function updateService(Request $request, Catalog $service)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'unit'        => 'required|string|max:100',
            'icon'        => 'nullable|string|max:100',
            'is_active'   => 'boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $service->update($validated);
        return redirect()->route('rooms.index', ['tab' => 'catalog'])->with('success', 'Service updated successfully');
    }

    public function destroyService(Catalog $service)
    {
        $service->delete();
        return redirect()->route('rooms.index', ['tab' => 'catalog'])->with('success', 'Service deleted');
    }

    public function create()
    {
        $amenities = Catalog::amenities()->active()->ordered()->get();
        return view('rooms.create', compact('amenities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number'    => 'required|string|max:50|unique:rooms,room_number',
            'room_type'      => 'required|in:Standard,Deluxe,Twin,Single,Function Hall',
            'rate_per_night' => 'required|numeric|min:0',
            'capacity'       => 'required|integer|min:1',
            'status'         => 'required|in:available,occupied,maintenance,blocked',
            'description'    => 'nullable|string',
            'floor'          => 'nullable|string|max:50',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'amenity_ids'    => 'nullable|array',
            'amenity_ids.*'  => 'exists:amenities_and_services,id',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room = Room::create($validated);
        if ($request->filled('amenity_ids')) {
            $room->syncAmenities($request->input('amenity_ids'));
        }
        $room->recordPriceChange(null, (float) $validated['rate_per_night']);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully');
    }

    public function show(Room $room)
    {
        $room->load('bookings');
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $amenities = Catalog::amenities()->active()->ordered()->get();
        return view('rooms.edit', compact('room', 'amenities'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_number'    => 'required|string|max:50|unique:rooms,room_number,' . $room->id,
            'room_type'      => 'required|in:Standard,Deluxe,Twin,Single,Function Hall',
            'rate_per_night' => 'required|numeric|min:0',
            'capacity'       => 'required|integer|min:1',
            'status'         => 'required|in:available,occupied,maintenance,blocked',
            'description'    => 'nullable|string',
            'floor'          => 'nullable|string|max:50',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'amenity_ids'    => 'nullable|array',
            'amenity_ids.*'  => 'exists:amenities_and_services,id',
        ]);

        if ($request->hasFile('image')) {
            if ($room->image) {
                Storage::disk('public')->delete($room->image);
            }
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $originalRate = $room->rate_per_night;
        $room->update($validated);
        $room->syncAmenities($request->input('amenity_ids', []));

        // if rate changed, sync all rooms of the same type and record history on each
        if ((float)$validated['rate_per_night'] !== (float)$originalRate) {
            $siblings = Room::where('room_type', $validated['room_type'])->where('id', '!=', $room->id)->get();
            foreach ($siblings as $sibling) {
                $siblingOldRate = $sibling->rate_per_night;
                $sibling->update(['rate_per_night' => $validated['rate_per_night']]);
                $sibling->recordPriceChange((float) $siblingOldRate, (float) $validated['rate_per_night']);
            }
            $room->recordPriceChange((float) $originalRate, (float) $validated['rate_per_night']);
        }

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully');
    }

    public function block(Request $request, Room $room)
    {
        $validated = $request->validate([
            'block_reason'  => 'required|string|max:500',
            'blocked_from'  => 'nullable|date',
            'blocked_until' => 'nullable|date|after_or_equal:blocked_from',
            'auto_unblock'  => 'nullable|boolean',
        ]);

        $blockedFrom  = $validated['blocked_from'] ?? now()->format('Y-m-d');
        $blockedUntil = $validated['blocked_until'] ?? null;
        $autoUnblock  = $validated['auto_unblock'] ?? false;

        $room->update([
            'status'        => 'blocked',
            'block_reason'  => $validated['block_reason'],
            'blocked_from'  => $blockedFrom,
            'blocked_until' => $blockedUntil,
            'auto_unblock'  => $autoUnblock && $blockedUntil !== null,
        ]);

        $periodText      = $blockedUntil ? "from {$blockedFrom} to {$blockedUntil}" : "from {$blockedFrom} (indefinite)";
        $autoUnblockText = ($autoUnblock && $blockedUntil) ? " Auto-unblock: Yes" : "";

        \App\Models\ActivityLog::log('room_blocked', "Room {$room->room_number} blocked {$periodText}. Reason: {$validated['block_reason']}.{$autoUnblockText}");

        return redirect()->back()->with('success', "Room {$room->room_number} has been blocked {$periodText}");
    }

    public function unblock(Room $room)
    {
        $room->update([
            'status'        => 'available',
            'block_reason'  => null,
            'blocked_from'  => null,
            'blocked_until' => null,
            'auto_unblock'  => false,
        ]);

        \App\Models\ActivityLog::log('room_unblocked', "Room {$room->room_number} unblocked and set to available");

        return redirect()->back()->with('success', "Room {$room->room_number} is now available");
    }

    public function blockingIndex()
    {
        $rooms = Room::latest()->paginate(15);
        return view('rooms.blocking.index', compact('rooms'));
    }

    public function blockingCreate(Room $room)
    {
        return view('rooms.blocking.create', compact('room'));
    }

    public function blockedRooms()
    {
        $blockedRooms = Room::where('status', 'blocked')->latest()->paginate(15);
        return view('rooms.blocking.blocked', compact('blockedRooms'));
    }
}
