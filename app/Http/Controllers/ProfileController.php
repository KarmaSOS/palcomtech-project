<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class ProfileController extends Controller
{
    public function show($id)
    {
        $user = User::with(['posts.images'])
                    ->findOrFail($id);
        return view('profile.profile', compact('user'));
    }
    public function edit($id)
    {
        abort_if((int) $id !== auth()->id(), 403);
        $user = User::findOrFail($id);
        return view('profile.edit_prof', compact('user'));
    }
    public function update(Request $request, $id)
    {
        abort_if((int) $id !== auth()->id(), 403);
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'profile_picture' => 'nullable|image|max:2048',
            'wa_number' => 'nullable|string|max:32',
            'bio' => 'nullable|string|max:500',
        ]);
        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $validated['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }
        if (array_key_exists('email', $validated) && $validated['email'] !== null) {
            $validated['email'] = strtolower($validated['email']);
        }
        $user->update($validated);
        return redirect()->route('profile.show', $user->id)
                         ->with('success', 'Profile updated successfully.');
    }
    public function tos($id)
    {
        abort_if((int) $id !== auth()->id(), 403);
        $user = User::findOrFail($id);
        return view('profile.tos', compact('user'));
    }
    public function updateTos(Request $request, $id)
    {
        abort_if((int) $id !== auth()->id(), 403);
        $user = User::findOrFail($id);
        $validated = $request->validate([
            // The rich-text editor sends HTML, so the limit is on the markup size.
            'terms_of_service' => 'nullable|string|max:30000',
        ]);
        // Never trust HTML coming from the browser: whitelist-sanitise it before saving.
        $clean = HtmlSanitizer::clean($validated['terms_of_service'] ?? '');
        $user->update([
            'terms_of_service' => HtmlSanitizer::isBlank($clean) ? null : $clean,
        ]);
        return redirect()->route('profile.show', $user->id)
                         ->with('success', 'Terms of Service updated successfully.');
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $currentUser = auth()->user();
        abort_if(!($currentUser instanceof User) || ($currentUser->id !== $user->id && !$currentUser->isAdmin()), 403);
        $user->delete();
        if (auth()->id() === $user->id) {
            auth()->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('login');
        }
        return redirect('/')->with('success', 'Account deleted successfully.');
    }
}
