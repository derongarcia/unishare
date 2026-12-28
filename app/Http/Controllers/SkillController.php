<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;

class SkillController extends Controller
{
    public function index(Request $request){
        $query = Skill::with('user')->where('is_active', true);
        
        if (auth()->check()){
            $query->where('user_id', '!=', auth()->id());
        }

        # search by skillname
        if($request->filled('search')){
            $search = $request->search;

            $query->where(function ($q) use ($search){
                $q->where('skill_name', 'like', "%{$search}%")->orWhere('skill_to_learn', 'like', "%{$search}%")->orWhereHas('user', function ($userQuery) use ($search){
                    $userQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        # search by kategori
        if(in_array($request->level, ['beginner', 'intermediate', 'advanced'])){
            $query->where('experience_level', $request->level);
        }
        if($request->filled('skill')){
            $query->where('category', $request->skill);
        }

        # sort
        if($request->sort === 'newest'){
            $query->latest();
        }
        else{
            $query->orderBy('skill_name');
        }

        $students = $query->get();

        $mySkills = auth()->check() ? auth()->user()->skills()->where('is_active', true)->get() : collect();

        return view('user.skills.index', compact('students', 'mySkills'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'skill_name' => 'required|string|max:255',
            'category' => 'required|string',
            'experience_level' => 'required|in:beginner,intermediate,advanced',
            'skill_to_learn' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'availability' => 'nullable|array',
            'availability.*' => 'in:weekdays,weekends,flexible',
            'learning_method' => 'required|in:online,in_person,both'
        ]);

        $validated['availability'] = $validated['availability'] ?? [];
        $request->user()->skills()->create($validated);

        return redirect()->route('skills.index')->with('success', 'Your skill has been added successfully!');
    }

    public function edit(Skill $skill){
        abort_unless($skill->user_id === auth()->id(), 403);

        return view('user.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill){
        abort_unless($skill->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'skill_name' => 'required|string|max:255',
            'category' => 'required|string',
            'experience_level' => 'required|in:beginner,intermediate,advanced',
            'skill_to_learn' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'availability' => 'nullable|array',
            'availability.*' => 'in:weekdays,weekends,flexible',
            'learning_method' => 'required|in:online,in_person,both',
        ]);

        $validated['availability'] = $validated['availability'] ?? [];
        $skill->update($validated);

        return redirect()->route('skills.index')->with('success', 'Skill updated successfully!');
    }

    public function destroy(Skill $skill){
        abort_unless((int) $skill->user_id === (int) auth()->id(), 403, 'Unauthorized action.');
        $skill->delete();

        return redirect()->route('skills.index')->with('success', 'Skill deleted successfully.');
    }

    public function show(Skill $skill){
        abort_if(! $skill->is_active && $skill->user_id !== auth()->id(), 404); //skill nonaktif hanya bisa dilihat pemilik

        $skill->load('user.profile');

        $owner         = $skill->user;
        $averageRating = $owner->receivedReviews()->avg('rating');
        $totalReviews  = $owner->receivedReviews()->count();
        $isOwner       = $owner->id === auth()->id();

        // Sudah pernah kirim request yang masih pending
        $alreadyRequested = $skill->exchangeRequests()
            ->where('requester_id', auth()->id())
            ->where('status', 'pending')
            ->exists();

        return view('user.skills.show', compact('skill', 'owner', 'averageRating', 'totalReviews', 'isOwner', 'alreadyRequested'));
    }
}
