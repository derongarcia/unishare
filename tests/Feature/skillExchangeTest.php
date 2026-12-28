<?php

use App\Models\ExchangeRequest;
use App\Models\Skill;
use App\Models\User;

// Helper: buat skill aktif milik $user
function makeSkill(User $user, array $override = []): Skill
{
    return $user->skills()->create(array_merge([
        'skill_name'       => 'Laravel',
        'category'         => 'programming',
        'experience_level' => 'intermediate',
        'learning_method'  => 'online',
        'availability'     => ['weekends'],
    ], $override));
}

test('tamu diarahkan ke login', function () {
    $this->get('/skills')->assertRedirect('/login');
});

test('user bisa menambah skill', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/skills', [
        'skill_name'       => 'Desain UI',
        'category'         => 'design',
        'experience_level' => 'beginner',
        'learning_method'  => 'online',
    ])->assertRedirect(route('skills.index'));

    $this->assertDatabaseHas('skills', ['user_id' => $user->id, 'skill_name' => 'Desain UI']);
});

test('nama skill wajib diisi', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/skills', ['category' => 'design'])
        ->assertSessionHasErrors(['skill_name', 'experience_level', 'learning_method']);
});

test('user lain tidak bisa edit atau hapus skill', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $skill = makeSkill($owner);

    $this->actingAs($other)->get(route('skills.edit', $skill))->assertForbidden();
    $this->actingAs($other)->delete(route('skills.destroy', $skill))->assertForbidden();

    $this->assertDatabaseHas('skills', ['id' => $skill->id]);
});

test('filter level hanya menampilkan level yang dipilih', function () {
    $owner = User::factory()->create();
    makeSkill($owner, ['skill_name' => 'Skill Pemula', 'experience_level' => 'beginner']);
    makeSkill($owner, ['skill_name' => 'Skill Mahir', 'experience_level' => 'advanced']);

    $this->actingAs(User::factory()->create())
        ->get('/skills?level=beginner')
        ->assertSee('Skill Pemula')
        ->assertDontSee('Skill Mahir');
});

test('halaman detail skill tampil', function () {
    $skill = makeSkill(User::factory()->create());

    $this->actingAs(User::factory()->create())
        ->get(route('skills.show', $skill))
        ->assertOk()
        ->assertSee('Kirim Request');
});

test('tidak bisa request skill sendiri', function () {
    $owner = User::factory()->create();
    $skill = makeSkill($owner);

    $this->actingAs($owner)->post(route('skills.request', $skill));

    $this->assertDatabaseCount('exchange_requests', 0);
});

test('alur request: kirim, diterima pemilik', function () {
    $owner     = User::factory()->create();
    $requester = User::factory()->create();
    $skill     = makeSkill($owner);

    $this->actingAs($requester)->post(route('skills.request', $skill), ['message' => 'Halo!']);
    $request = ExchangeRequest::first();
    expect($request->status)->toBe('pending');

    // User lain (bukan pemilik) tidak boleh menerima
    $this->actingAs($requester)
        ->patch(route('exchange-requests.update', $request), ['status' => 'accepted'])
        ->assertForbidden();

    $this->actingAs($owner)
        ->patch(route('exchange-requests.update', $request), ['status' => 'accepted']);
    expect($request->fresh()->status)->toBe('accepted');
});

test('pengirim bisa membatalkan, orang lain tidak', function () {
    $owner     = User::factory()->create();
    $requester = User::factory()->create();
    $request   = ExchangeRequest::create([
        'requester_id' => $requester->id,
        'skill_id'     => makeSkill($owner)->id,
        'status'       => 'pending',
    ]);

    $this->actingAs($owner)->patch(route('exchange-requests.cancel', $request))->assertForbidden();

    $this->actingAs($requester)->patch(route('exchange-requests.cancel', $request));
    expect($request->fresh()->status)->toBe('cancelled');
});