<x-master>
    <main id="main">

<!-- ======= Breadcrumbs ======= -->
<section class="breadcrumbs">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
       
      <h2>TAMPAN Members</h2>
     
      <ol>
        <li><a href="{{url('/')}}">Home</a></li>
        <li>TAMPAN Members</li>
      </ol>
    </div>
  </div>
</section><!-- End Breadcrumbs -->

    
<section id="Member" class="team section-bg">
      <div class="container">
<a href="{{route('states.name', $members->first()->state->name)}}" class="btn btn-outline-success">{{$members->first()->state->name}}</a>

      
        <div class="section-title">
          <h2>All <span style="color: green">{{$members->first()->lga->name}}</span> Local Govt. Members</h2>
        </div>
<!-- first row of the membership -->
        <div class="row">
            @forelse($members as $member)
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
            <div class="member" style="background-image: url(assets/img/gaw.jpg); background-size:contain;">
              <img src="{{asset($member->avatar??'tampan.png')}}" width="700" height="200" alt="{{$member->name}}" style="outline:green 3px solid;">
              <h4 class="text-light">{{$member->name}}</h4>
              <span class="text-light">{{$member->lga->name}}</span>
              <a href="{{route('memberDetail', $member->id)}}" class="text-light">
               view biodata <i class="bi bi-eye"></i>
              </a>
            </div>
          </div>
        @empty
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
            <div class="member">
              <h4>No Member yet!</h4>
            </div>
          </div>
          
          @endforelse

        </div>
        </div>
       
       <!-- pagination  -->
       

<!-- paginantion end -->
    </section>
<!--end of first row of the membership -->



  
</main>
</x-master>