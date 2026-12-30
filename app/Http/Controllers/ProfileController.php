<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    //Tampilkan Profile
    public function show(?User $user = null): View{
        $user = $user ?? auth()->user();
        $user->load('profile'); 
        
        $skills = $user->skills()->where('is_active', true)->latest()->get();
        $skillsToLearn = $skills->pluck('skill_to_learn')->filter()->unique()->values();
        $skillReviews = $user->receivedReviews()->with('reviewer')->get();
        $BorrowReviews = $user->receivedBorrowReviews()->with('reviewer')->get();
        
        $reviews = $skillReviews->concat($BorrowReviews)->sortByDesc('created_at')->values();
        $averageRating = $reviews->avg('rating');
        $totalReviews = $reviews->count();

        $isOwner = auth()->id() === $user->id;

        return view('user.profile.index', compact(
            'user', 'skills', 'skillsToLearn', 'reviews', 'averageRating', 'totalReviews', 'isOwner'
        ));

    }

    // Form edit profile dan password

    public function edit():View{
        $user = auth()->user()->load('profile');
        return view('user.profile.edit', compact('user'));
    }

    // simpan edit
    public function update(Request $request): RedirectResponse{
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'faculty' => ['nullable', 'string', 'max:100'],
            'study_program' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,png,jpeg,webp', 'max:2048'],

        ]);

        $user->update(['name' => $validated['name']]); //menyimpan nama di table user

        //table profile
        $profileData = [
            'faculty' => $validated['faculty'] ?? null,
            'study_program' => $validated['study_program'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ];
        //simpan file baru buang file lama
        if($request->hasFile('photo')){
            if($user->profile?->photo){
                Storage::disk('public')->delete($user->profile->photo);
            }
            $profileData['photo'] = $request->file('photo')->store('profiles', 'public');
        }
            $user->profile()->updateOrCreate([], $profileData);
            return redirect()->route('profile')->with('status', 'profil berhasil diperbarui');
        
    }  

    //ganti password
    public function updatePassword(Request $request):RedirectResponse{
        $validated = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update(['password' => $validated['password']]);
        return back()->with('status', 'password berhasil diganti');
    }
}
