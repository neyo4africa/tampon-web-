<x-master>
    <style>
.container {
  position: relative;
  width: 100%;
  padding: 0 15px; /* Adjust spacing between columns */
}

.image {
  opacity: 1;
  display: block;
  width: 100%;
  height: auto;
  transition: .5s ease;
  backface-visibility: hidden;
}

.middle {
  transition: .5s ease;
  opacity: 0;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  -ms-transform: translate(-50%, -50%);
  text-align: center;
}



.text {
  color: white;
  font-size: 16px;
  padding: 16px 32px;
}
</style>
    <main id="main">

<!-- ======= Breadcrumbs ======= -->
<section class="breadcrumbs">
  <div class="container">
 @if(!empty($member))
    <div class="d-flex justify-content-between align-items-center">
       
      <h2>{{$member->name}} Member</h2>
     
      <ol>
        <li><a href="{{url('/')}}">Home</a></li>
        <li>{{$member->name}} Member</li>
      </ol>
    </div>
 @endif
  </div>
</section><!-- End Breadcrumbs -->

    
<section id="Member" class="team section-bg">
      <div class="container">
      
        @if($member->count() < 1)
        <div class="section-title">
          <h2>No {{$off->title}} Member yet!</h2>
        </div section-title>
        @else
        <div class="section-title">
          <h2>{{$member->name}} </h2>
        </div section-title>
<!-- first row of the membership -->
                    <div class="row">
            @forelse($member->members as $off)
            <div class="col-lg-4 col-md-6 mt-4">
    <div class="container" style="background-image:url({{asset('assets/img/team/bg.png')}}); 
    background-size:cover; padding:20px; outline:2px lightgreen solid">
      <h3 class="text-capitalize" style="text-align:right; color: #fff;"><b>{{$member->name}}</b></h3>
        <img src="{{asset($off->avatar??'tampan.png')}}" height="200" alt="Avatar" 
        class="image" style="outline:solid green 3px; max-width:100%; margin-top:10px; 
        border-top-right-radius:35px; border-bottom-left-radius:35px; height:300px;">
        
        <div style="background-color: #04AA6D; outline:solid green 3px; max-width:100%; margin-top:10px; 
        border-top-right-radius:35px; border-bottom-left-radius:35px;>
          <a href="#" style="text-decoration: none;" class="text-light">
          <div class="text">
          <b><h6 class="text-capitalize">{{$off->name}}</h6></b>
              <b>{{$off->title}}</b></br>
              <a href="{{route('memberDetail', $off->id)}}" style="text-decoration: none;" class="text-light">
                view biodata
               </a>
          <!--</div>-->
        </div>
          </a>
 </div>
        </div>
      </div>
    
    <!--</div>-->
    <!--</div>-->
    
          <!--<div class="col-lg-4 col-md-6 d-flex align-items-stretch">-->
          <!--  <div class="member">-->
          <!--    <img src="{{asset('tampan-google')}}/{{$member->avatar??'tampan.png'}}" width="800" height="200" alt="{{$member->name}}">-->
          <!--    <h4>{{$member->name}}</h4>-->
          <!--   <span>{{$off->title}}</span>-->
              
             
          <!--    <a href="{{route('memberDetail', $member->id)}}">-->
          <!--     view biodata <i class="bi bi-eye"></i>-->
          <!--    </a>-->
          <!--  </div>-->
          <!--</div>-->
        @empty
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
            <div class="member">
              <h4>No Member yet!</h4>
            </div>
          </div>
          
          @endforelse

      </div>

@endif
</div>
       <!-- pagination  -->

<!-- paginantion end -->
    </section>
<!--end of first row of the membership -->



  
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</main>
</x-master>