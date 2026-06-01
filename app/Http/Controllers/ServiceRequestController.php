<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Models\Service;
use App\Models\Booking;
use App\Models\Guest;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function create(Request $request)
    {
        $services = \App\Models\Catalog::services()->active()->ordered()->get()->groupBy('category');
        $amenities = \App\Models\Catalog::amenities()->active()->ordered()->chargeable()->get();
        $bookings = Booking::with('guest')
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->where('check_out', '>=', today()) // exclude past bookings
            ->orderBy('check_in', 'desc')
            ->get();
        $selectedBooking = $request->filled('booking_id')
            ? Booking::with('guest')->find($request->booking_id)
            : null;

        return view('service-requests.create', compact('services', 'amenities', 'bookings', 'selectedBooking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id'              => 'required|exists:bookings,id',
            'status'                  => 'required|in:pending,approved,completed',
            'services'                => 'required|array|min:1',
            'services.*.id'           => 'required|exists:amenities_and_services,id',
            'services.*.amount'       => 'nullable|numeric|min:0',
            'services.*.description'  => 'nullable|string|max:1000',
        ]);

        $bookingId = $request->booking_id;
        // Front desk operators auto-approve — they're creating it on behalf of the guest in person
        $status = auth()->guard('web')->user()?->isFrontDesk() ? 'approved' : $request->status;
        $names     = [];

        // Suppress per-item bill emails — send one consolidated email after the loop
        \App\Observers\ServiceRequestObserver::$suppressEmail = true;

        foreach ($request->services as $item) {
            $service = \App\Models\Catalog::findOrFail($item['id']);
            $sr = ServiceRequest::create([
                'booking_id'         => $bookingId,
                'service_id'         => $service->id,
                'created_by_user_id' => auth()->id(),
                'service_type'       => $service->category,
                'description'        => $item['description'] ?? $service->description ?? $service->name,
                'amount'             => isset($item['amount']) && $item['amount'] !== '' ? $item['amount'] : $service->price,
                'status'             => $status,
            ]);
            $names[] = $service->name;

            \App\Models\ActivityLog::log(
                'service_request_created',
                "Service request #{$sr->id} created for booking #{$bookingId} – {$service->name}"
            );
        }

        \App\Observers\ServiceRequestObserver::$suppressEmail = false;

        // Send one consolidated bill-updated email after all items are saved
        $bill = \App\Models\Bill::where('booking_id', $bookingId)->first();
        if ($bill) {
            $observer = new \App\Observers\ServiceRequestObserver();
            $observer->sendUpdatedBillEmailPublic($bill->fresh());
        }

        $label = count($names) === 1 ? "\"{$names[0]}\"" : count($names) . ' items';
        return redirect()->route('service-requests.index')
            ->with('success', "Created {$label} for booking #{$bookingId}.");
    }

    public function index(Request $request)
    {
        $query = ServiceRequest::with('booking.guest', 'service');
        
        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Get all service requests
        $allRequests = $query->latest()->get();
        
        // Group by date AND booking
        $groupedRequests = $allRequests->groupBy(function($request) {
            return $request->created_at->format('Y-m-d') . '|' . $request->booking_id;
        });
        
        // Paginate the groups (10 groups per page)
        $perPage = 10;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $groupsCollection = collect($groupedRequests);
        $currentPageGroups = $groupsCollection->slice(($currentPage - 1) * $perPage, $perPage);
        
        $paginatedGroups = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageGroups,
            $groupsCollection->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => request()->query()]
        );
        
        return view('service-requests.index', [
            'serviceRequests' => $allRequests,
            'groupedRequests' => $currentPageGroups,
            'paginatedGroups' => $paginatedGroups
        ]);
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $serviceRequest->load('booking.guest', 'service');
        return view('service-requests.show', compact('serviceRequest'));
    }

    public function updateStatus(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'status'      => 'required|in:completed,rejected',
            'amount'      => 'nullable|numeric|min:0',
            'staff_notes' => 'nullable|string',
        ]);

        $oldStatus = $serviceRequest->status;

        // When triggered from the quick-action buttons (silent=1), skip email and bill sync
        if ($request->boolean('silent')) {
            \App\Observers\ServiceRequestObserver::$suppressEmail = true;
            $serviceRequest->updateQuietly($validated);
            \App\Observers\ServiceRequestObserver::$suppressEmail = false;
        } else {
            $serviceRequest->update($validated);
        }

        \App\Models\ActivityLog::log(
            'service_request_updated',
            "Service request #{$serviceRequest->id} status changed from {$oldStatus} to {$validated['status']}"
        );

        return redirect()->back()->with('success', 'Service request updated successfully');
    }

    /**
     * Rebuild bill charges and totals from approved/completed service requests.
     * Rejected requests are excluded from the bill.
     */
    public function syncBillCharges(\App\Models\Bill $bill): void
    {
        $approvedRequests = \App\Models\ServiceRequest::where('booking_id', $bill->booking_id)
            ->whereIn('status', ['approved', 'completed'])
            ->get();

        $serviceCharges = $approvedRequests->sum('amount');

        // Rebuild charges array — keep the room line, replace service/amenity lines
        $charges = collect($bill->charges ?? [])
            ->filter(fn($c) => ($c['category'] ?? '') === 'room')
            ->values()
            ->toArray();

        foreach ($approvedRequests as $sr) {
            $charges[] = [
                'description'        => $sr->description,
                'amount'             => (float) $sr->amount,
                'category'           => in_array($sr->service_type, ['amenity', 'extras']) ? 'amenity' : 'service',
                'service_request_id' => $sr->id,
            ];
        }

        $bill->update([
            'additional_charges' => $serviceCharges,
            'total_amount'       => $bill->room_charges + $serviceCharges,
            'charges'            => $charges,
        ]);
    }

    public function destroy(ServiceRequest $serviceRequest)
    {
        $serviceRequest->delete();

        \App\Models\ActivityLog::log(
            'service_request_deleted',
            "Service request #{$serviceRequest->id} deleted"
        );

        return redirect()->route('service-requests.index')->with('success', 'Service request deleted successfully');
    }
}
