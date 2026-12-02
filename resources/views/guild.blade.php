<x-master>
    <main id="main">

<!-- ======= Breadcrumbs ======= -->
<section class="breadcrumbs">
  <div class="container">

    <div class="d-flex justify-content-between align-items-center">
      <h2>TAMPAN Guild of {{$guild->name}}</h2>
      <ol>
        <li><a href="{{url('/')}}">Home</a></li>
        <li>TAMPAN Guild of {{$guild->name}}</li>
      </ol>
    </div>

  </div>
</section><!-- End Breadcrumbs -->

    
<section id="Member" class="team section-bg">
      <div class="container">
        <div class="section-title">
          <h2>TAMPAN Guild of {{$guild->name}}</h2>
        </div>
<!-- first row of the membership -->
        <div class="row">
            @foreach($guilds as $member)
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
            <div class="member">
              <img src="{{asset($member->avatar??'tampan.png')}}" width="800" height="200" alt="{{$member->name}}">
              <h4>{{$member->name}}</h4>
              <span>{{$guild->discription}}</span>
              <a href="{{route('memberDetail', $member->id)}}">
               view biodata <i class="bi bi-eye"></i>
              </a>
            </div>
          </div>
          
          @endforeach

        </div>
        </div>
     

<!-- paginantion end -->
    </section>
<!--end of first row of the membership -->



  
</main>
</x-master>