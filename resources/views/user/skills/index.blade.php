<x-layouts.user title="Skill Exchange" active="skills">
    @push('styles')
        @vite('resources/css/pages/skills.css')
    @endpush

    @push('scripts')
        @vite('resources/js/pages/skills.js')
    @endpush

    <div class="container-fluid px-3 px-lg-4 py-4 skills-page">
        <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-2">Exchange Your Skills</h1>
                <p class="text-secondary mb-0">
                    Teach what you know and find someone who can teach you.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('skills.add') }}" class="btn btn-add px-4 py-3">
                    + Add Your Skill
                </a>

                <a href="{{ route('skills.requests') }}" class="btn btn-outline-success px-4 py-3">
                    Incoming Requests
                </a>

                <a href="{{ route('skills.sessions') }}" class="btn btn-outline-success px-4 py-3">
                    My Sessions
                </a>
            </div>
        </header>

        <main>
            {{-- notif --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <section class="mb-5" aria-label="Search and filter skills">
                <form action="{{ route('skills.index') }}" method="GET" class="row g-3 search-form">
                    <div class="col-12 col-md-6 col-lg-7">
                        <label for="skill-search" class="visually-hidden">
                            Search skills or students
                        </label>

                        <input 
                            type="search" 
                            id="skill-search"
                            name="search"
                            class="form-control form-control-lg"
                            placeholder="Search skills or students..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-6 col-md-3 col-lg-3">
                        <label for="skill-filter" class="visually-hidden">
                            Filter by skill
                        </label>
                        
                        {{-- filter kategori --}}
                        <select id="skill-filter" name="skill" class="form-select form-select-lg">
                            <option value="">All Categories</option>
                            <option value="programming" {{ request('skill') == 'programming' ? 'selected' : '' }}>Programming</option>
                            <option value="design" {{ request('skill') == 'design' ? 'selected' : '' }}>Design</option>
                            <option value="data" {{ request('skill') == 'data' ? 'selected' : '' }}>Data</option>
                            <option value="communication" {{ request('skill') == 'communication' ? 'selected' : '' }}>Communication</option>
                            <option value="business" {{ request('skill') == 'business' ? 'selected' : '' }}>Business</option>
                            <option value="content" {{ request('skill') == 'content' ? 'selected' : '' }}>Content</option>
                            <option value="finance" {{ request('skill') == 'finance' ? 'selected' : '' }}>Finance</option>
                            <option value="practical" {{ request('skill') == 'practical' ? 'selected' : '' }}>Practical</option>
                            <option value="lifestyle" {{ request('skill') == 'lifestyle' ? 'selected' : '' }}>Lifestyle</option>
                        </select>
                        <div class="col-12 col-md-3">
                            <select name="level" class="form-select form-select-lg">
                                <option value="">All Levels</option>
                                @foreach (['beginner', 'intermediate', 'advanced'] as $level)
                                <option value="{{ $level }}" {{ request('level') === $level ? 'selected' : '' }}>{{ ucfirst($level) }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label for="skill-sort" class="visually-hidden">
                            Sort recommendations
                        </label>

                        <select id="skill-sort" name="sort" class="form-select form-select-lg">
                            <option value="match" {{ request('sort', 'match') == 'match' ? 'selected' : '' }}>
                                Best Match
                            </option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>
                                Newest
                            </option>
                        </select>
                    </div>
                </form>
            </section>

            <section class="mb-5" aria-labelledby="recommendations-title">
                <header class="mb-4">
                    <h2 id="recommendations-title" class="h5 fw-bold mb-2">
                        Best matches for you
                    </h2>
                    <p class="text-secondary medium mb-0">
                        People who match your learning goals
                    </p>
                </header>

                @php
                    
                @endphp

                <div class="d-flex flex-column gap-3 student-list">
                    @foreach ($students as $student)
                        @forelse ($students as $student)
                            <article class="card border-0 shadow-sm rounded-4 student-card">
                                <div class="card-body p-3 p-lg-4">
                                    <div class="row align-items-center g-4">

                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="student-avatar avatar-green" aria-hidden="true">
                                                    {{ strtoupper(substr($student->user->name ?? 'U', 0, 2)) }}
                                                </div>

                                                <div>
                                                    <h3 class="h6 fw-bold mb-1">
                                                        <a href="{{ route('users.show', $student->user) }}" class="text-reset text-decoration-none">{{ $student->user->name }}</a>
                                                    </h3>
                                                    <p class="text-secondary small mb-0">
                                                        Can Share
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 col-lg-4">
                                            <div class="d-flex flex-wrap align-items-center gap-3">
                                                <span class="badge rounded-2 skill-teach px-3 py-2">
                                                    {{ $student->skill_name }}
                                                </span>

                                                <span class="text-secondary small">
                                                    Looking For
                                                </span>

                                                <span class="badge rounded-2 skill-learn px-3 py-2">
                                                    {{ $student->skill_to_learn ?: 'Not specified' }}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-12 col-lg-4">
                                            <div class="d-flex flex-column flex-sm-row justify-content-lg-end align-items-sm-center gap-4">

                                                <span class="text-secondary small">
                                                    {{ ucfirst($student->experience_level) }}
                                                </span>

                                                <div class="d-flex gap-2">
                                                   <a href="{{ route('skills.show', $student) }}" class="btn btn-success btn-sm px-3 py-2">Detail</a>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="text-center py-5">
                                <p class="text-secondary mb-0">
                                    No skills found. Try another search or add your own skill!
                                </p>
                            </div>
                        @endforelse
                    @endforeach
                </div>
            </section>

            <section aria-labelledby="my-skills-title">
                <header class="mb-4">
                    <h2 id="my-skills-title" class="h5 fw-bold mb-0">
                        Your Skills
                    </h2>
                </header>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-lg-4">
                        <dl class="row g-4 mb-0">

                            <div class="col-12 col-lg-6">
                                <dt class="text-secondary small fw-normal mb-2">
                                    Skills you offer
                                </dt>

                                <dd class="mb-0 d-flex flex-column gap-2">
                                    @forelse ($mySkills as $skill)
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border rounded-3 p-3 bg-light">

                                            <span class="badge rounded-2 skill-teach px-3 py-2">
                                                {{ $skill->skill_name }}
                                            </span>

                                            <div class="d-flex gap-2">
                                                <a href="{{ route('skills.edit', $skill->id) }}"
                                                class="btn btn-outline-primary btn-sm px-3">
                                                    Edit
                                                </a>

                                                <form action="{{ url('/skills/' . $skill->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this skill?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>

                                        </div>
                                    @empty
                                        <span class="text-secondary small">
                                            You haven't added any skills yet.
                                        </span>
                                    @endforelse
                                </dd>

                            </div>

                            <div class="col-12 col-lg-6">
                                <dt class="text-secondary small fw-normal mb-2">
                                    Skills you want to learn
                                </dt>


                                <dd class="mb-0 d-flex flex-column gap-2">
                                    @forelse ($mySkills->whereNotNull('skill_to_learn')->where('skill_to_learn', '!=', '') as $skill)
                                        <div class="d-flex align-items-center border rounded-3 p-3 bg-light">
                                            <span class="badge rounded-2 skill-learn px-3 py-2">
                                                {{ $skill->skill_to_learn }}
                                            </span>
                                        </div>
                                    @empty
                                        <div class="border rounded-3 p-3 bg-light">
                                            <span class="text-secondary small">
                                                No learning goals added yet.
                                            </span>
                                        </div>
                                    @endforelse
                                </dd>

                            </div>

                        </dl>
                    </div>
                </div>
            </section>
        </main>
    </div>
</x-layouts.user>