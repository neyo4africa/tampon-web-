<x-master>
    <!-- ======= Breadcrumbs ======= -->
<section class="breadcrumbs">
  <div class="container">

    <div class="d-flex justify-content-between align-items-center">
      <h2> Personal Member Page</h2>
      <ol>
        <li><a href="{{url('/')}}">Home</a></li>
        <li><a href="{{url('all-members')}}">All Member</a></li>
        <li>{{$member->name}}</li>
      </ol>
    </div>
 <!-- ======= Portfolio Details Section ======= -->
 <section id="portfolio-details" class="portfolio-details">
      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-8">
            <div class="portfolio-details-slider swiper">
              <div class="swiper-wrapper align-items-center">

                <!-- <div class="swiper-slide">
                  <img src="{{asset('tampan-google')}}/{{$member->avatar??'tampan.png'}}" alt="{{$member->name}}" class="img-thumbnail" style="border-top-left-radius:40px; border-bottom-right-radius:40px" >
                </div> -->

                <div class="swiper-slide">
                  <img src="{{asset($member->avatar??'tampan.png')}}" alt="" class="img-thumbnail" style="border-top-left-radius:40px; border-bottom-right-radius:40px">
                </div>

                <!-- <div class="swiper-slide">
                  <img src="{{asset('tampan-google')}}/{{$member->avatar??'tampan.png'}}" alt="" class="img-thumbnail" style="border-top-left-radius:40px; border-bottom-right-radius:40px">
                </div> -->

              </div>
              <div class="swiper-pagination"></div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="portfolio-info">
              <h3>Member information</h3>
              <ul>
                <li><strong>Name</strong>: {{$member->name}} </li>
                <li><strong>Postion</strong>:{{$member->post}}</li>
                <li><strong>State of Practice</strong>: {{$member->state->name}}</li>
                <li><strong>Number of film produced</strong>: {{$member->films}}</li>
                <li><strong>Local Govt:</strong>:  {{$member->lga->name}}</li>
                <li><strong>Guild</strong>: {{$member->guilds}}</li>
                <li><strong>Gender</strong>: {{$member->gender}}</li>
                <li><strong>Member since</strong>:{{$member->joinedyear}}</li>
                <li><a href="#" class="btn btn-outline-success" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ContactModal">contact me</a></li>
              </ul>
            </div>
            <div class="portfolio-description">
              <h2>Biography</h2>
              <p>
            {{$member->films}}
            </p>
            </div>
            <a href="{{route('members.edit', $member->id)}}" class="btn btn-outline-success">Edit</a>
            <a href="{{route('members.destroy', $member->id)}}" class="btn btn-danger" >Delete Member</a>
          </div>

        </div>

      </div>
    </section><!-- End Portfolio Details Section -->

  </div>
</section><!-- End Breadcrumbs -->
<!-- Modal -->
<div class="modal fade" id="ContactModal" tabindex="-1" aria-labelledby="ContactModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="ContactModalLabel">Contact Name</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
    <form action="" method="post">
      <div class="modal-body">
      <div class="form-floating">
  <input type="text" class="form-control"  placeholder="Emmanual" id="floatingInputValue">
  <label for="floatingInputValue">Full Name</label>
  <br>
      </form>
      <div class="form-floating">
  
  <input type="email" class="form-control" id="floatingInputValue" placeholder="name@example.com">
  <label for="floatingInputValue">Email Address</label>
<br>
      </div>
      <div class="form-floating">
      
  <input type="text" class="form-control" id="floatingInputValue" placeholder="hello.com">
  <label for="floatingInputValue">Subject</label>
  <br>
      </div>
      <div class="form-floating">
      
  <input type="number" class="form-control" id="floatingInputValue" placeholder="070 ___ __">
  <label for="floatingInputValue">Phone Number</label>
  <br>
  <div class="form-floating">
  <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea"></textarea>
  <label for="floatingTextarea">Comments</label>
</div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success">Submit</button>
      </div>
    </div>
    </form>
  </div>
</div>

</x-master>