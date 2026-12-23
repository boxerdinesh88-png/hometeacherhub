<section class="bg-white py-5 mt-4">
    <div class="container">
        <div class="lp-kicker">Online classes and home tutoring</div>
        <h2 class="lp-title h4">HomeTeacherHub Online Learning Platform</h2>
        <p class="text-muted mb-3">We connect students and parents with home tutors and online teachers for school subjects, college courses and entrance exams. Search tutors yourself, or post your requirement and let suitable tutors contact you.</p>
        <div class="d-flex flex-wrap gap-3 small">
            @foreach([
                ['Privacy Policy', route('privacy')], ['Terms & Condition', route('terms')],
                ['Paid Subscriber Policy', route('policy', 'paid-subscriber')], ['Cookie Policy', route('policy', 'cookie')],
                ['Disclaimer Policy', route('policy', 'disclaimer')], ['Copyright Policy', route('policy', 'copyright')], ['Sitemap', route('sitemap')],
            ] as [$label, $url])
                <a class="text-success" href="{{ $url }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</section>
<footer class="site-footer">
    <div class="container">
        <div class="row row-cols-2 row-cols-lg-4 g-4">
            <div class="col">
                <strong class="text-white fs-5">HomeTeacherHub</strong>
                <p class="small mt-2 mb-2">The right teacher for every subject and class.</p>
                <div class="d-flex gap-3 fs-5">
                    @foreach(['instagram' => 'Instagram', 'youtube' => 'YouTube', 'twitter' => 'Twitter'] as $key => $label)
                        @if(config("site.$key"))<a href="{{ config("site.$key") }}" aria-label="{{ $label }}" rel="noopener"><i class="bi bi-{{ $key }}"></i></a>@endif
                    @endforeach
                </div>
            </div>
            <div class="col">
                <strong class="text-white">Programs</strong>
                @foreach($programs as [$label, $url])<a href="{{ $url }}">{{ $label }}</a>@endforeach
            </div>
            <div class="col">
                <strong class="text-white">Explore</strong>
                <a href="{{ route('teachers.search') }}">One-to-One Class</a>
                <a href="{{ route('tutor.register') }}">Tutor Section</a>
                <a href="{{ route('testimonials') }}">Testimonials</a>
                <a href="{{ route('payonline') }}">Pay Online</a>
                <a href="{{ route('about') }}">About</a>
            </div>
            <div class="col">
                <strong class="text-white">Company</strong>
                <a href="{{ route('contact') }}">Contact Us</a>
                <a href="{{ route('privacy') }}">Privacy &amp; Policy</a>
                <a href="{{ route('terms') }}">Term &amp; Condition</a>
                <a href="{{ route('testimonials') }}#faq">FAQ</a>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <small>© {{ date('Y') }} HomeTeacherHub. All rights reserved.</small>
    </div>
</footer>
