<x-master>
    <section id="team" class="team section-bg">
      <div class="container">

        <div class="section-title">
          <h2>News and Updates</h2>
          </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            @forelse($blogs as $blog)
  <div class="col">
    <div class="card h-100">
      <img src="tampan-google/tampan.png" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">{{$blog->title}}</h5>
        <p class="card-text">{{ Str::words($blog->body, 30, '...')}}</p>
      </div>
    </div>
  </div>
  @empty
  <div class="col-8">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="text-muted">No Updates at the moment, kindly check back!</h5>
      </div>
    </div>
  </div>
  @endforelse
</div>

      </div>
    </section>
</x-master>