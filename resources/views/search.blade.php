<x-master>
    <main id="main">

    
<section id="Member" class="team section-bg">
      <div class="container">
          @if(!empty($members->first()->state))
<a href="{{route('cmember', $members->first()->state)}}" class="btn btn-outline-success">All {{$members->first()->state->name}} Members</a>
@endif
        @if($members->count() < 1)
        <div class="section-title">
          <h2>No Member yet!</h2>
        </div>
        @else
        <div class="section-title">
          <h2>{{$members->first()->lga->name}} Local Government</h2>
        </div>
<!-- first row of the membership -->
        <div class="row">
            @forelse($members as $member)
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
            <div class="member">
              <img src="{{asset($member->photo??'tampan.png')}}" width="800" height="200" alt="{{$member->name}}">
              <h4>{{$member->name}}</h4>
              <span>{{$member->lga->name}}</span>
              <a href="{{route('memberDetail', $member->id)}}">
               <i class="bi bi-eye"></i>
              </a>
              
              <!--<form action="{{url('admin')}}" method="post">-->
              <!--    @csrf-->
              <!--    <input type="hidden" name="member_id" value="{{$member->id}}">-->
              <!--    <select class="form-control" name="office_id">-->
              <!--        <option>Make an Administrator</option>-->
              <!--        @foreach(\App\Models\Office::all() as $office)-->
              <!--        <option value="{{$office->id}}">{{$office->title}}</option>-->
              <!--        @endforeach-->
              <!--        </select>-->
              <!--    <button type="submit">-->
              <!-- <i class="bi bi-plus"></i>-->
              <!--</button>-->
              <!--</form>-->
              
            </div>
          </div>
        @empty
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
            <div class="member">
              <h4>Can't find the member you are searching for, kindly contact admin!</h4>
            </div>
          </div>
          
          @endforelse

        </div>
        </div>
        @endif
       <!-- pagination  -->


<!-- paginantion end -->
    </section>
<!--end of first row of the membership -->



  
</main>
</x-master>