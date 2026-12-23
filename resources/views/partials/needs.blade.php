<style>
    .subject-tile { background: #fff; border-radius: 14px; padding: 20px 8px; text-align: center; box-shadow: 0 4px 14px rgba(7,59,51,.07); height: 100%; color: #0b2e27; text-decoration: none; display: block; transition: transform .15s; }
    .subject-tile:hover, .subject-tile:focus-visible { color: #0f6b5a; transform: translateY(-3px); }
    .subject-tile i { font-size: 1.8rem; color: #12705f; display: block; margin-bottom: 6px; }
    .need-tabs .nav-link { color: #0b2e27; border-radius: 999px; padding: 8px 28px; }
    .need-tabs .nav-link.active { background: #0f7a67; }
</style>
{{-- Subjects and classes --}}
<section class="lp-section text-center">
    <h2 class="lp-title mb-4">Tutors According to <span>your needs</span></h2>
    <ul class="nav nav-pills need-tabs justify-content-center mb-4" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#by-subject" type="button" role="tab" aria-controls="by-subject" aria-selected="true">Subjects</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#by-class" type="button" role="tab" aria-controls="by-class" aria-selected="false">Classes</button></li>
    </ul>
    <div class="tab-content mb-4">
        <div class="tab-pane show active" id="by-subject" role="tabpanel">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                @foreach([
                    ['Mathematics', 'bi-calculator'], ['Biology', 'bi-flower1'], ['Economics', 'bi-graph-up'], ['History', 'bi-clock-history'], ['Science', 'bi-rocket-takeoff'],
                    ['Physics', 'bi-lightning'], ['Business Studies', 'bi-briefcase'], ['Political Science', 'bi-bank'], ['Hindi', 'bi-book'], ['English', 'bi-translate'],
                    ['Chemistry', 'bi-droplet-half'], ['French', 'bi-chat-quote'], ['Computer Science', 'bi-pc-display'], ['Accounts', 'bi-journal-check'], ['Geography', 'bi-globe'],
                ] as [$name, $icon])
                    <div class="col"><a href="{{ route('teachers.search', ['subject' => $name]) }}" class="subject-tile"><i class="bi {{ $icon }}"></i>{{ $name }}</a></div>
                @endforeach
            </div>
        </div>
        <div class="tab-pane" id="by-class" role="tabpanel">
            <div class="row row-cols-2 row-cols-md-3 g-3">
                @foreach(array_combine(\App\Http\Controllers\PublicController::CLASSES, ['bi-balloon', 'bi-pencil', 'bi-backpack', 'bi-book', 'bi-award', 'bi-mortarboard']) as $name => $icon)
                    <div class="col"><a href="{{ route('teachers.search', ['class' => $name]) }}" class="subject-tile"><i class="bi {{ $icon }}"></i>{{ $name }}</a></div>
                @endforeach
            </div>
        </div>
    </div>
    <a href="{{ route('teachers.search') }}" class="btn btn-hth m-1">Search Teachers</a>
    <a href="{{ route('students') }}" class="btn btn-outline-success m-1">Search Students</a>
    <a href="{{ route('forms') }}" class="btn btn-outline-success m-1">Post Requirement</a>
    <a href="{{ route('tutor.register') }}" class="btn btn-outline-success m-1">Register as Tutor</a>
</section>
