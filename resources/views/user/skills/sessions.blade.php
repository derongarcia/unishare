
<x-layouts.user title="My Exchange Sessions" active="skills">

    <main class="container py-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-2">My Exchange Sessions</h2>
                <p class="text-secondary mb-0">
                    View your scheduled skill exchange sessions.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('skills.requests') }}"
                class="btn btn-outline-success px-4 py-3">
                    Incoming Requests
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endif

        @forelse ($sessions as $session)

            @php
                $exchangeRequest = $session->exchangeRequest;
                $isOwner = auth()->id() === $exchangeRequest->skill->user_id;
                $isRequester = auth()->id() === $exchangeRequest->requester_id;

                $hasConfirmed = $isOwner
                    ? $session->owner_confirmed
                    : $session->requester_confirmed;
            @endphp

            <div class="card mb-3 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5>
                                {{ $exchangeRequest->skill->skill_name }}
                            </h5>

                            <p class="text-muted mb-1">
                                Skill Owner:
                                {{ $exchangeRequest->skill->user->name }}
                            </p>

                            <p class="text-muted mb-1">
                                Requester:
                                {{ $exchangeRequest->requester->name }}
                            </p>
                        </div>

                        @if ($session->status === 'completed')
                            <span class="badge bg-success">Completed</span>
                        @else
                            <span class="badge bg-primary">Scheduled</span>
                        @endif
                    </div>

                    <hr>

                    <p class="mb-1">
                        <strong>Date:</strong>
                        {{ $session->session_date->format('d M Y') }}
                    </p>

                    <p class="mb-1">
                        <strong>Time:</strong>
                        {{ \Carbon\Carbon::parse($session->session_time)->format('H:i') }}
                    </p>

                    <p class="mb-1">
                        <strong>Method:</strong>
                        {{ $session->meeting_method === 'online' ? 'Online' : 'In Person' }}
                    </p>

                    <p class="mb-3">
                        <strong>Meeting Details:</strong>
                        {{ $session->meeting_details }}
                    </p>

                    <div class="mb-3">
                        <strong>Completion Confirmation</strong>

                        <p class="mb-1">
                            Skill Owner:
                            {{ $session->owner_confirmed ? 'Confirmed' : 'Waiting' }}
                        </p>

                        <p class="mb-1">
                            Requester:
                            {{ $session->requester_confirmed ? 'Confirmed' : 'Waiting' }}
                        </p>
                    </div>

                    @if ($session->status !== 'completed')

                        @if (!$hasConfirmed)
                            <form
                                action="{{ route('exchange-sessions.confirm', $session->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-success btn-sm">
                                    Confirm Completion
                                </button>
                            </form>
                        @else
                            <span class="text-success">
                                You have confirmed this session.
                            </span>
                        @endif


                    @else
                        <p class="text-success mb-3">
                            <strong>Exchange successfully completed!</strong>
                        </p>

                        @php
                            $myReview = $exchangeRequest->reviews
                                ->firstWhere('reviewer_id', auth()->id());
                        @endphp

                        @if ($myReview)
                            <div class="alert alert-info mb-0">
                                You have already reviewed this exchange.

                                <div class="mt-2">
                                    <strong>Your Rating:</strong>
                                    {{ $myReview->rating }}/5 ⭐
                                </div>

                                @if ($myReview->comment)
                                    <p class="mb-0 mt-1">
                                        {{ $myReview->comment }}
                                    </p>
                                @endif
                            </div>
                        
                        @else
                            <form
                                action="{{ route('exchange-reviews.store', $exchangeRequest->id) }}"
                                method="POST"
                                class="mt-3"
                            >
                                @csrf

                                <h6 class="fw-bold">Rate Your Exchange Partner</h6>
                                <div class="mb-3">
                                    <label class="form-label">Rating</label>

                                    <select name="rating" class="form-select" required>
                                        <option value="">Select rating</option>
                                        <option value="5">5 - Excellent ⭐⭐⭐⭐⭐</option>
                                        <option value="4">4 - Very Good ⭐⭐⭐⭐</option>
                                        <option value="3">3 - Good ⭐⭐⭐</option>
                                        <option value="2">2 - Fair ⭐⭐</option>
                                        <option value="1">1 - Poor ⭐</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Review (Optional)</label>
                                    <textarea
                                        name="comment"
                                        class="form-control"
                                        rows="3"
                                        maxlength="1000"
                                        placeholder="Share your experience with this exchange partner..."
                                    ></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm">
                                    Submit Review
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

        @empty

            <div class="text-center py-5">
                <h5>No sessions yet</h5>
                <p class="text-muted">
                    Your scheduled exchange sessions will appear here.
                </p>
            </div>

        @endforelse

    </main>

</x-layouts.user>