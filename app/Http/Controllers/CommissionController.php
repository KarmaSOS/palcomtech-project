<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Commission;
use App\Models\CommissionRequest;
/**
 * Controller responsible for managing commissions and commission requests.
 *
 * This controller handles commission creation, update, deletion,
 * request submission, inbox display, request viewing, acceptance, refusal,
 * and read-state handling for rejected requests.
 */
class CommissionController extends Controller
{
    /**
     * Save a new commission entry created by the authenticated user.
     *
     * Validates required commission fields, optionally stores an uploaded image,
     * and creates a Commission record belonging to the current user.
     */
    public function store(Request $request)
    {
        // Validate commission form input before creating the model.
        $request->validate([
            'title' => 'required',
            'price' => 'required',
            'slots' => 'required|integer|min:1',
            'status' => 'required|in:open,closed',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
        ]);
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('commissions', 'public');
            }
        }
        Commission::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'slots' => $request->slots,
            'status' => $request->status,
            'image' => $imagePaths ? json_encode($imagePaths) : null,
        ]);
        return back();
    }
    /**
     * Show the commission request form for a public commission.
     *
     * Only non-owners can request a commission, and the commission must be open
     * with available slots.
     */
    public function requestForm(Commission $commission)
    {
        if ($commission->user_id === auth()->id()) {
            abort(403);
        }
        if ($commission->status !== 'open' || $commission->slots_taken >= $commission->slots) {
            return redirect()->back()->with('error', 'This commission is not currently available for requests.');
        }
        $commission->load('user');
        return view('commission.request', compact('commission'));
    }
    /**
     * Handle submission of a new commission request.
     *
     * Validates the request payload, stores an optional reference image,
     * and saves the request record for the commission owner to review.
     */
    public function submitRequest(Request $request, Commission $commission)
    {
        if ($commission->user_id === auth()->id()) {
            abort(403);
        }
        if ($commission->status !== 'open' || $commission->slots_taken >= $commission->slots) {
            return redirect()->back()->with('error', 'This commission is no longer available.');
        }
        $validated = $request->validate([
            'description' => 'nullable|string|max:500',
            'reference_images' => 'nullable|array',
            'reference_images.*' => 'image|max:2048',
            'accepted_tos' => 'accepted',
        ]);
        $imagePaths = [];
        if ($request->hasFile('reference_images')) {
            foreach ($request->file('reference_images') as $file) {
                $imagePaths[] = $file->store('commission_requests', 'public');
            }
        }
        CommissionRequest::create([
            'commission_id' => $commission->id,
            'from_user_id' => auth()->id(),
            'to_user_id' => $commission->user_id,
            'description' => $validated['description'] ?? null,
            'reference_image' => $imagePaths ? json_encode($imagePaths) : null,
            'accepted_tos' => true,
            'status' => 'pending',
        ]);
        return redirect()->route('profile.show', $commission->user_id)->with('success', 'Commission request sent successfully.');
    }
    /**
     * Display the commission inbox for the authenticated user.
     *
     * Shows requests received by the user and rejected notifications for
     * requests they sent.
     */
    public function inbox()
    {
        $incomingRequests = CommissionRequest::where('to_user_id', auth()->id())
            ->where('status', 'pending')
            ->with(['commission', 'fromUser'])
            ->latest()
            ->get();
        $rejectedRequests = CommissionRequest::where('from_user_id', auth()->id())
            ->where('status', 'refused')
            ->where('is_read', false)
            ->with(['commission', 'toUser'])
            ->latest()
            ->get();
        $allRejectedRequests = CommissionRequest::where('to_user_id', auth()->id())
            ->where('status', 'refused')
            ->with(['commission', 'toUser'])
            ->latest()
            ->get();
        $acceptedRequests = CommissionRequest::where('to_user_id', auth()->id())
            ->where('status', 'accepted')
            ->with(['commission', 'toUser'])
            ->latest()
            ->get();
        $historyRequests = CommissionRequest::where('from_user_id', auth()->id())
            ->with(['commission', 'toUser'])
            ->latest()
            ->get();
        return view('commission.inbox', compact('incomingRequests', 'rejectedRequests', 'allRejectedRequests', 'acceptedRequests', 'historyRequests'));
    }
    /**
     * Display the rejection form for a pending commission request.
     *
     * Only the commission owner can refuse a request, and only while it is pending.
     */
    public function rejectForm(CommissionRequest $commissionRequest)
    {
        if (auth()->id() !== $commissionRequest->to_user_id) {
            abort(403);
        }
        if ($commissionRequest->status !== 'pending') {
            return redirect()->route('commission.inbox');
        }
        $commissionRequest->load(['commission', 'fromUser']);
        return view('commission.reject', ['request' => $commissionRequest]);
    }
    /**
     * Mark a rejected commission request notification as read.
     *
     * This keeps the rejected notification count accurate for the requester.
     */
    public function markAsRead(CommissionRequest $commissionRequest)
    {
        if (auth()->id() !== $commissionRequest->from_user_id) {
            abort(403);
        }
        $commissionRequest->is_read = true;
        $commissionRequest->save();
        return redirect()->back();
    }
    /**
     * Show details for a single commission request.
     *
     * Both the requester and the commission owner can view this page.
     * If the requester views a refused request, it is marked as read automatically.
     */
    public function showRequest(CommissionRequest $commissionRequest)
    {
        if (auth()->id() !== $commissionRequest->to_user_id && auth()->id() !== $commissionRequest->from_user_id) {
            abort(403);
        }
        if (auth()->id() === $commissionRequest->from_user_id && $commissionRequest->status === 'refused' && !$commissionRequest->is_read) {
            $commissionRequest->is_read = true;
            $commissionRequest->save();
        }
        $commissionRequest->load(['commission.user', 'fromUser']);
        return view('commission.show_request', ['request' => $commissionRequest]);
    }
    /**
     * Accept a pending commission request.
     *
     * This updates the request status, reserves a slot on the commission, and
     * redirects to WhatsApp if contact information is available.
     */
    public function acceptRequest(CommissionRequest $commissionRequest)
    {
        if (auth()->id() !== $commissionRequest->to_user_id) {
            abort(403);
        }
        if ($commissionRequest->status !== 'pending') {
            return redirect()->back();
        }
        $commission = $commissionRequest->commission;
        if ($commission->slots_taken >= $commission->slots) {
            return redirect()->back()->with('error', 'No slots remain for this commission.');
        }
        $commissionRequest->status = 'accepted';
        $commissionRequest->save();
        $commission->slots_taken += 1;
        if ($commission->slots_taken >= $commission->slots) {
            $commission->status = 'closed';
        }
        $commission->save();
        $targetNumber = $commissionRequest->fromUser->wa_number ?: auth()->user()->wa_number;
        if ($targetNumber) {
            $phone = preg_replace('/\D+/', '', $targetNumber);
            return redirect()->away('https://wa.me/' . $phone);
        }
        return redirect()->route('commission.inbox')->with('success', 'Request accepted. No WhatsApp number found for continuation.');
    }
    /**
     * Refuse a pending commission request.
     *
     * Stores an optional rejection reason, marks the request as refused, and
     * preserves the unread state for the requester.
     */
    public function refuseRequest(Request $request, CommissionRequest $commissionRequest)
    {
        if (auth()->id() !== $commissionRequest->to_user_id) {
            abort(403);
        }
        if ($commissionRequest->status !== 'pending') {
            return redirect()->back();
        }
        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);
        $commissionRequest->status = 'refused';
        $commissionRequest->rejection_reason = $validated['rejection_reason'] ?? null;
        $commissionRequest->is_read = false;
        $commissionRequest->save();
        return redirect()->route('commission.inbox')->with('success', 'Request has been refused.');
    }
    /**
     * Delete a commission belonging to the authenticated user.
     *
     * Only the owner can remove their commission.
     */
    public function destroy($id)
    {
        $commission = Commission::findOrFail($id);
        if ($commission->user_id !== auth()->id()) {
            abort(403);
        }
        $commission->delete();
        return redirect()->back();
    }
    /**
     * Update an existing commission.
     *
     * Validates updated fields, optionally replaces the image, and saves changes.
     */
    public function update(Request $request, $id)
    {
        $commission = Commission::findOrFail($id);
        if ($commission->user_id !== auth()->id()) {
            abort(403);
        }
        $originalStatus = $commission->status;
        $request->validate([
            'title' => 'required',
            'price' => 'required',
            'slots' => 'required|integer|min:1',
            'status' => 'required|in:open,closed',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
        ]);
        $commission->title = $request->title;
        $commission->description = $request->description;
        $commission->price = $request->price;
        $commission->slots = $request->slots;
        $commission->status = $request->status;
        if ($originalStatus === 'closed' && $request->status === 'open') {
            $commission->slots_taken = 0;
        }
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('commissions', 'public');
            }
            $commission->image = $imagePaths ? json_encode($imagePaths) : null;
        }
        $commission->save();
        return redirect()->back();
    }
}
