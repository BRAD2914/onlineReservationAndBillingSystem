<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bill;
use App\Models\ServiceRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function feed(Request $request)
    {
        return response()->json($this->buildFeed($request));
    }

    public function markAllRead(Request $request)
    {
        $ids = $request->input('ids', []);
        $request->session()->put('notifications_read_ids', $ids);
        return response()->json(['success' => true]);
    }

    private function buildFeed(Request $request = null): array
    {
        $notifications = collect();
        $today    = Carbon::today();
        $now      = Carbon::now();

        // ── STAFF ────────────────────────────────────────────────────
        if (auth()->guard('web')->check()) {

            // 1. Pending payment proofs — most urgent
            $pendingProofs = Bill::where('payment_proof_status', 'pending')
                ->whereNotNull('payment_proof')
                ->with('booking')
                ->orderByDesc('payment_proof_uploaded_at')
                ->limit(10)
                ->get();

            foreach ($pendingProofs as $bill) {
                $notifications->push([
                    'id'      => 'proof-' . $bill->id,
                    'type'    => 'proof',
                    'icon'    => 'file-invoice',
                    'color'   => '#7c3aed',
                    'bg'      => '#ede9fe',
                    'title'   => 'Payment Proof Awaiting Verification',
                    'message' => ($bill->booking?->guest_name ?? 'Guest') . ' — Bill #' . str_pad($bill->id, 6, '0', STR_PAD_LEFT) . ' · ₱' . number_format($bill->total_amount, 2),
                    'time'    => $bill->payment_proof_uploaded_at?->diffForHumans() ?? 'Recently',
                    'link'    => route('bills.show', $bill->id),
                    'badge'   => 'Action Required',
                    'badge_color' => '#7c3aed',
                ]);
            }

            // 2. Check-ins today
            $checkInsToday = Booking::whereIn('status', ['confirmed', 'pending'])
                ->whereDate('check_in', $today)
                ->with('guest')
                ->orderBy('check_in_time')
                ->get();

            foreach ($checkInsToday as $b) {
                $notifications->push([
                    'id'      => 'ci-' . $b->id,
                    'type'    => 'check_in',
                    'icon'    => 'sign-in-alt',
                    'color'   => '#059669',
                    'bg'      => '#d1fae5',
                    'title'   => 'Check-in Today',
                    'message' => $b->guest_name . ($b->room_number ? ' — Room ' . $b->room_number : ' — Unassigned') . ' · 2:00 PM',
                    'time'    => 'Today',
                    'link'    => route('rooming-chart.index'),
                    'badge'   => ucfirst($b->status),
                    'badge_color' => $b->status === 'confirmed' ? '#059669' : '#d97706',
                ]);
            }

            // 3. Check-outs today
            $checkOutsToday = Booking::where('status', 'checked_in')
                ->whereDate('check_out', $today)
                ->with('guest')
                ->get();

            foreach ($checkOutsToday as $b) {
                $notifications->push([
                    'id'      => 'co-' . $b->id,
                    'type'    => 'check_out',
                    'icon'    => 'sign-out-alt',
                    'color'   => '#d97706',
                    'bg'      => '#fef3c7',
                    'title'   => 'Check-out Today',
                    'message' => $b->guest_name . ' — Room ' . $b->room_number . ' · 12:00 PM',
                    'time'    => 'Today',
                    'link'    => route('rooming-chart.index'),
                    'badge'   => 'Checked In',
                    'badge_color' => '#d97706',
                ]);
            }

            // 4. New online bookings (last 24h) — unassigned
            $newBookings = Booking::where('booking_source', 'online')
                ->where('created_at', '>=', $now->copy()->subHours(24))
                ->orderByDesc('created_at')
                ->limit(8)
                ->get();

            foreach ($newBookings as $b) {
                $notifications->push([
                    'id'      => 'new-' . $b->id,
                    'type'    => 'new_booking',
                    'icon'    => 'calendar-plus',
                    'color'   => '#2563eb',
                    'bg'      => '#dbeafe',
                    'title'   => 'New Online Booking',
                    'message' => $b->guest_name . ' — ' . ($b->room_type ?? 'Room') . ' · ' . $b->check_in->format('M d, Y'),
                    'time'    => $b->created_at->diffForHumans(),
                    'link'    => route('bookings.index'),
                    'badge'   => ucfirst($b->status),
                    'badge_color' => '#2563eb',
                ]);
            }

            // 5. Confirmed unassigned bookings (need room assignment)
            $unassigned = Booking::where('status', 'confirmed')
                ->whereNull('room_number')
                ->orderBy('check_in')
                ->limit(5)
                ->get();

            foreach ($unassigned as $b) {
                $notifications->push([
                    'id'      => 'unassigned-' . $b->id,
                    'type'    => 'unassigned',
                    'icon'    => 'map-marker-alt',
                    'color'   => '#dc2626',
                    'bg'      => '#fee2e2',
                    'title'   => 'Room Assignment Needed',
                    'message' => $b->guest_name . ' — ' . ($b->room_type ?? 'Room') . ' · Check-in ' . $b->check_in->format('M d, Y'),
                    'time'    => 'Check-in ' . $b->check_in->diffForHumans(),
                    'link'    => route('rooming-chart.index'),
                    'badge'   => 'Unassigned',
                    'badge_color' => '#dc2626',
                ]);
            }

            // 6. Pending service requests
            $pendingSR = ServiceRequest::where('status', 'pending')
                ->with(['booking', 'service'])
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            foreach ($pendingSR as $sr) {
                $notifications->push([
                    'id'      => 'sr-' . $sr->id,
                    'type'    => 'service_request',
                    'icon'    => 'concierge-bell',
                    'color'   => '#0891b2',
                    'bg'      => '#cffafe',
                    'title'   => 'Pending Service Request',
                    'message' => ($sr->service?->name ?? ucwords(str_replace('_', ' ', $sr->service_type))) . ' — ' . ($sr->booking?->guest_name ?? 'Guest'),
                    'time'    => $sr->created_at->diffForHumans(),
                    'link'    => route('service-requests.show', $sr->id),
                    'badge'   => 'Pending',
                    'badge_color' => '#0891b2',
                ]);
            }

            // 7. Overdue unpaid bills (checked-out guests)
            $overdueBills = Bill::where(function($q) {
                    $q->where('payment_status', '!=', 'paid')
                      ->orWhereRaw('paid_amount < total_amount');
                })
                ->whereHas('booking', fn($q) => $q->where('status', 'checked_out'))
                ->with('booking')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get()
                ->filter(fn($b) => $b->payment_status !== 'paid'); // re-filter using accessor

            foreach ($overdueBills as $bill) {
                $balance = $bill->total_amount - ($bill->paid_amount ?? 0);
                $notifications->push([
                    'id'      => 'bill-' . $bill->id,
                    'type'    => 'bill',
                    'icon'    => 'exclamation-circle',
                    'color'   => '#dc2626',
                    'bg'      => '#fee2e2',
                    'title'   => 'Overdue Balance',
                    'message' => ($bill->booking?->guest_name ?? 'Guest') . ' — Bill #' . str_pad($bill->id, 6, '0', STR_PAD_LEFT) . ' · ₱' . number_format($balance, 2) . ' unpaid',
                    'time'    => $bill->created_at->diffForHumans(),
                    'link'    => route('bills.show', $bill->id),
                    'badge'   => ucfirst($bill->payment_status),
                    'badge_color' => '#dc2626',
                ]);
            }
        }

        // ── GUEST ────────────────────────────────────────────────────
        if (auth()->guard('guest')->check()) {
            $guest = auth()->guard('guest')->user();

            // Payment proof status updates (last 7 days)
            $proofUpdates = Bill::where('guest_id', $guest->id)
                ->whereIn('payment_proof_status', ['verified', 'rejected'])
                ->where('updated_at', '>=', $now->copy()->subDays(7))
                ->orderByDesc('updated_at')
                ->limit(5)
                ->get();

            foreach ($proofUpdates as $bill) {
                $verified = $bill->payment_proof_status === 'verified';
                $notifications->push([
                    'id'      => 'gproof-' . $bill->id,
                    'type'    => 'proof',
                    'icon'    => $verified ? 'check-circle' : 'times-circle',
                    'color'   => $verified ? '#059669' : '#dc2626',
                    'bg'      => $verified ? '#d1fae5' : '#fee2e2',
                    'title'   => $verified ? 'Payment Confirmed!' : 'Payment Proof Rejected',
                    'message' => $verified
                        ? 'Your booking is confirmed. See you soon!'
                        : 'Please re-upload a clearer proof of payment.',
                    'time'    => $bill->updated_at->diffForHumans(),
                    'link'    => route('guest.bills.show', $bill->id),
                    'badge'   => $verified ? 'Verified' : 'Rejected',
                    'badge_color' => $verified ? '#059669' : '#dc2626',
                ]);
            }

            // Upcoming check-ins
            $upcoming = Booking::where('guest_id', $guest->id)
                ->whereIn('status', ['confirmed', 'pending'])
                ->whereDate('check_in', '>=', $today)
                ->whereDate('check_in', '<=', $today->copy()->addDays(7))
                ->orderBy('check_in')
                ->get();

            foreach ($upcoming as $b) {
                $days  = $today->diffInDays($b->check_in);
                $label = $days === 0 ? 'Today!' : ($days === 1 ? 'Tomorrow' : "In {$days} days");
                $notifications->push([
                    'id'      => 'gup-' . $b->id,
                    'type'    => 'upcoming_soon',
                    'icon'    => 'calendar-check',
                    'color'   => '#059669',
                    'bg'      => '#d1fae5',
                    'title'   => 'Upcoming Check-in',
                    'message' => ($b->room_number ? 'Room ' . $b->room_number : ($b->room_type ?? 'Room')) . ' · ' . $b->check_in->format('M d, Y'),
                    'time'    => $label,
                    'link'    => route('guest.bookings.show', $b->id),
                    'badge'   => ucfirst($b->status),
                    'badge_color' => '#059669',
                ]);
            }

            // Unpaid bills
            $guestBills = Bill::where('guest_id', $guest->id)
                ->where(function($q) {
                    $q->where('payment_status', '!=', 'paid')
                      ->orWhereRaw('paid_amount < total_amount');
                })
                ->orderByDesc('created_at')
                ->limit(3)
                ->get()
                ->filter(fn($b) => $b->payment_status !== 'paid');

            foreach ($guestBills as $bill) {
                $balance = $bill->total_amount - ($bill->paid_amount ?? 0);
                $notifications->push([
                    'id'      => 'gbill-' . $bill->id,
                    'type'    => 'bill',
                    'icon'    => 'file-invoice-dollar',
                    'color'   => '#dc2626',
                    'bg'      => '#fee2e2',
                    'title'   => 'Payment Required',
                    'message' => 'Bill #' . str_pad($bill->id, 6, '0', STR_PAD_LEFT) . ' — ₱' . number_format($balance, 2) . ' due',
                    'time'    => $bill->created_at->diffForHumans(),
                    'link'    => route('guest.bills.show', $bill->id),
                    'badge'   => ucfirst($bill->payment_status),
                    'badge_color' => '#dc2626',
                ]);
            }
        }

        $order = [
            'proof'           => 0,
            'check_in'        => 1,
            'check_out'       => 2,
            'unassigned'      => 3,
            'new_booking'     => 4,
            'service_request' => 5,
            'bill'            => 6,
            'upcoming_soon'   => 7,
        ];

        $sorted = $notifications
            ->unique('id')
            ->sortBy(fn($n) => $order[$n['type']] ?? 99)
            ->values();

        $readIds     = $request?->session()->get('notifications_read_ids', []) ?? [];
        $unreadCount = $sorted->filter(fn($n) => !in_array($n['id'], $readIds, true))->count();

        return [
            'notifications' => $sorted->take(30)->values(),
            'count'         => $unreadCount,
            'all_ids'       => $sorted->pluck('id')->values(),
        ];
    }
}
