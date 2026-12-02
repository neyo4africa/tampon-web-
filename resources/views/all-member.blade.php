<x-master>
    <div class="container">
        <div class="row">
            <button class="btn btn-outline-success mb-5" data-bs-toggle="modal" data-bs-target="#CreateModal">Add New Member</button>
            @foreach($members as $member)
            <div class="col-3">
                  <a href="{{route('members.show', $member->id)}}" class="list-group-item">{{$member->name}}</a>
            </div>
            @endforeach
        </div>
    </div>
    
    
    
    <!-- Create Modal -->
<div class="modal fade" id="CreateModal" tabindex="-1" aria-labelledby="CreateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="CreateModalLabel">Add New Member</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
    <form action="{{route('members.store')}}" method="post" enctype="multipart/form-data">
        @csrf
      <div class="modal-body">
          <div class="form-floating mb-3">
              <input type="text" class="form-control" name="name"  placeholder="Full Name Here..." id="floatingInputValue">
              <label for="floatingInputValue">Full Name</label>
      </div>
      <div class="form-floating mb-3">
          <input type="email" class="form-control" name="email" id="floatingInputValue" placeholder="name@example.com">
          <label for="floatingInputValue">Email Address</label>
      </div>
      
      <div class="form-floating mb-3">
          <select class="form-control" name="gender" id="floatingInputValue">
          <label for="floatingInputValue">Gender</label>
          <option >Select Gender</option>
          <option value="Female">Female</option>
          <option value="Male">Male</option>
          </select>
      </div>
      <div class="form-floating mb-3">
          <select class="form-control" name="lga" id="floatingInputValue">
          <label for="floatingInputValue">Local Govt. of Practice</label>
          <option >Select Local Govt. of Practice</option>
          @foreach($lgas as $lga)
          <option value="{{$lga->id}}">{{$lga->name}}</option>
          @endforeach
          </select>
      </div>
      <input type="hidden" name="status" value="1">
      <div class="form-floating mb-3">
          <input type="text" class="form-control" name="tampan_id" id="floatingInputValue" placeholder="Tampan Id">
          <label for="floatingInputValue">Tampan Id</label>
    </div>
      
      <div class="form-floating mb-3">
          <input type="text" class="form-control" name="phone" id="floatingInputValue" placeholder="070 ___ __">
          <label for="floatingInputValue">Phone Number</label>
    </div>
    
    <div class="form-floating mb-3">
          <input type="file" class="form-control" name="avatar" id="floatingInputValue">
          <label for="floatingInputValue">Profile Image</label>
    </div>
    
    <div class="form-floating mb-3">
          <select class="form-control" name="marital" id="floatingInputValue">
          <label for="floatingInputValue">Marital Status</label>
          <option >Select Marital Status</option>
          <option value="Single">Single</option>
          <option value="Married">Married</option>
          <option value="Prefer not to say">Prefer not to say</option>
          </select>
      </div>
  <div class="form-floating mb-3">
  <textarea class="form-control" name="biography" rows="4" placeholder="Your Biography Here..." id="floatingTextarea"></textarea>
  <label for="floatingTextarea">Boigraphy</label>
</div>

<div class="form-floating mb-3">
  <textarea class="form-control" name="address" placeholder="Address Here..." id="floatingTextarea"></textarea>
  <label for="floatingTextarea">Address</label>
</div>

<div class="form-floating mb-3">
          <input type="date" class="form-control" name="year_of_registration" id="floatingInputValue">
          <label for="floatingInputValue">Year Joined</label>
    </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success">Submit</button>
      </div>
    </div>
    </form>
  </div>
</div>
</x-master>