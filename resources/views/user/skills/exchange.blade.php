<x-layouts.user title="Exchange Requests" active="skills">
    @push('styles')
        @vite('resources/css/pages/skills.css')
    @endpush

    <div class="container-fluid px-3 px-lg-4 py-4">

    <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-2">Incoming Requests</h1>
            <p class="text-secondary mb-0">
                Manage requests from students who want to learn your skills.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('skills.sessions') }}"
            class="btn btn-outline-success px-4 py-3">
                My Sessions
            </a>
        </div>
    </header>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="d-flex flex-column gap-3">

            @forelse ($incomingRequests as $exchangeRequest)

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="d-flex flex-column flex-md-row
                                    justify-content-between gap-3">

                            <div>
                                <h5 class="fw-bold mb-1">
                                    {{ $exchangeRequest->requester->name }}
                                </h5>

                                <p class="text-secondary small mb-3">
                                    Sent a request to learn:
                                </p>

                                <div class="mb-3">
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        {{ $exchangeRequest->skill->skill_name }}
                                    </span>
                                </div>

                                @if ($exchangeRequest->message)
                                    <p class="mb-2">
                                        <strong>Message:</strong>
                                        {{ $exchangeRequest->message }}
                                    </p>
                                @endif

                                <p class="text-secondary small mb-0">
                                    {{ $exchangeRequest->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <div class="d-flex flex-column align-items-md-end gap-2">

                                @if ($exchangeRequest->status === 'pending')

                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>

                                    <div class="d-flex gap-2">

                                        <form action="{{ route('exchange-requests.update', $exchangeRequest->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="accepted">

                                            <button type="submit"
                                                    class="btn btn-success btn-sm">
                                                Accept
                                            </button>
                                        </form>

                                        <form action="{{ route('exchange-requests.update', $exchangeRequest->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to reject this request?')">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="rejected">

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-sm">
                                                Reject
                                            </button>
                                        </form>

                                    </div>

                                @elseif ($exchangeRequest->status === 'accepted')

                                    <span class="badge bg-success">
                                        Accepted
                                    </span>

                                    @if (!$exchangeRequest->session)

                                        <form
                                            action="{{ route('exchange-requests.schedule', $exchangeRequest->id) }}"
                                            method="POST"
                                            class="mt-3"
                                        >
                                            @csrf

                                            <h6>Schedule Exchange Session</h6>

                                            <div class="mb-2">
                                                <label class="form-label">Session Date</label>
                                                <input
                                                    type="date"
                                                    name="session_date"
                                                    class="form-control"
                                                    min="{{ date('Y-m-d') }}"
                                                    required
                                                >
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Session Time</label>
                                                <input
                                                    type="time"
                                                    name="session_time"
                                                    class="form-control"
                                                    required
                                                >
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Meeting Method</label>
                                                <select name="meeting_method" class="form-select" required>
                                                    <option value="">Choose method</option>
                                                    <option value="online">Online</option>
                                                    <option value="in_person">In Person</option>
                                                </select>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label">Meeting Link / Location</label>
                                                <input
                                                    type="text"
                                                    name="meeting_details"
                                                    class="form-control"
                                                    placeholder="Enter meeting link or location"
                                                    required
                                                >
                                            </div>

                                            <button type="submit" class="btn btn-primary btn-sm">
                                                Schedule Session
                                            </button>
                                        </form>

                                    @else

                                        <p class="text-success mt-2 mb-0">
                                            A session has already been scheduled.
                                        </p>

                                    @endif                           

                                @elseif ($exchangeRequest->status === 'rejected')

                                    <span class="badge bg-danger">
                                        Rejected
                                    </span>

                                @elseif ($exchangeRequest->status === 'completed')

                                    <span class="badge bg-primary">
                                        Completed
                                    </span>

                                    @elseif ($exchangeRequest->status === 'cancelled')
                                    <span class="badge text-bg-secondary">Dibatalkan oleh pengirim</span>

                                @endif

                            </div>

                        </div>

                    </div>
                </div>

            @empty

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5">
                        <h5 class="fw-bold">No incoming requests yet</h5>

                        <p class="text-secondary mb-0">
                            When someone requests to learn your skills,
                            their requests will appear here.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

    </div>

    @push('scripts')
        @vite('resources/js/pages/skills.js')
    @endpush

    <section class="mt-5">
    <h2 class="h5 fw-bold mb-3">Request yang Saya Kirim</h2>

    @php
        $badge = ['pending' => 'warning', 'accepted' => 'success', 'rejected' => 'danger',
                  'completed' => 'primary', 'cancelled' => 'secondary'];
    @endphp

    @forelse ($myRequests as $myRequest)
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <a href="{{ route('skills.show', $myRequest->skill) }}" class="fw-semibold text-decoration-none">
                        {{ $myRequest->skill->skill_name }}
                    </a>
                    <div class="small text-secondary">ke {{ $myRequest->skill->user->name }} · {{ $myRequest->created_at->format('d M Y') }}</div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge text-bg-{{ $badge[$myRequest->status] }}">{{ ucfirst($myRequest->status) }}</span>

                    @if (in_array($myRequest->status, ['pending', 'accepted']))
                        <form method="POST" action="{{ route('exchange-requests.cancel', $myRequest) }}"
                              onsubmit="return confirm('Batalkan request ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p class="text-secondary">Kamu belum mengirim request.</p>
    @endforelse
</section>
</x-layouts.user>