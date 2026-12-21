<footer class="lp-footer mb-4">
    <div class="row g-4">
        <div class="col-lg-4">
            <h5 class="text-white">HomeTeacherHub Online Learning Platform</h5>
            <p class="small">Connecting students with trusted home tutors and online teachers across India. Find the right teacher for every subject and class.</p>
            <div class="d-flex gap-3 fs-5">
                <i class="bi bi-facebook"></i><i class="bi bi-instagram"></i><i class="bi bi-twitter-x"></i><i class="bi bi-linkedin"></i>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <strong class="text-white">Quick Links</strong>
            <a href="{{ route('forms') }}">Find Teachers</a>
            <a href="{{ route('tutor.register') }}">Tutor Section</a>
            <a href="{{ route('login') }}">Sign In</a>
        </div>
        <div class="col-6 col-lg-2">
            <strong class="text-white">Support</strong>
            <a href="#">FAQ</a>
            <a href="#">Contact Us</a>
            <a href="#">Privacy Policy</a>
        </div>
        <div class="col-6 col-lg-2">
            <strong class="text-white">Cities</strong>
            <a href="{{ route('forms') }}">Delhi</a>
            <a href="{{ route('forms') }}">Mumbai</a>
            <a href="{{ route('forms') }}">Bangalore</a>
        </div>
        <div class="col-6 col-lg-2">
            <strong class="text-white">For Tutors</strong>
            <a href="{{ route('tutor.register') }}">Register</a>
            <a href="{{ route('login') }}">Dashboard</a>
        </div>
    </div>
    <hr class="border-secondary my-4">
    <small>© {{ date('Y') }} HomeTeacherHub. All rights reserved.</small>
</footer>
