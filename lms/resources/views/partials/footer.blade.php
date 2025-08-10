<footer class="border-top mt-auto py-4 bg-light">
  <div class="container d-flex flex-wrap justify-content-between align-items-center">
    <p class="mb-0 text-muted">© {{ date('Y') }} MyLMS. All rights reserved.</p>
    <ul class="nav">
      <li class="nav-item"><a href="{{ route('about') }}" class="nav-link px-2 text-muted">About</a></li>
      <li class="nav-item"><a href="{{ route('courses.index') }}" class="nav-link px-2 text-muted">Courses</a></li>
      <li class="nav-item"><a href="{{ route('contact') }}" class="nav-link px-2 text-muted">Contact</a></li>
    </ul>
  </div>
</footer>