<x-master>
    <div class="container">
        <div class="row p-5">
            <div class="col-6">
                <form action="{{route('members.update', $member->id)}}" method="post" enctype="multipart/form-data">
        @csrf
      <div class="card-body">
          <div class="form-floating mb-3">
              <input type="text" class="form-control" name="name" value="{{$member->name}}"  placeholder="Full Name Here..." id="floatingInputValue">
              <label for="floatingInputValue">Full Name</label>
      </div>
      <div class="form-floating mb-3">
          <input type="email" class="form-control" name="email" value="{{$member->email}}" disabled id="floatingInputValue" placeholder="name@example.com">
          <label for="floatingInputValue">Email Address</label>
      </div>
      
      <div class="form-floating mb-3">
          <select class="form-control" name="gender" id="floatingInputValue">
          <label for="floatingInputValue">Gender</label>
          <option value="{{$member->gender}}">{{$member->gender}}</option>
          <option value="Female">Female</option>
          <option value="Male">Male</option>
          </select>
      </div>
      <div class="form-floating mb-3">
          <select class="form-control" name="lga" id="floatingInputValue">
          <label for="floatingInputValue">Local Govt. of Practice</label>
          <option value="{{$member->lga_id}}">{{$lgas->where('id', $member->lga_id)->first()->name}}</option>
          @foreach($lgas as $lga)
          <option value="{{$lga->id}}">{{$lga->name}}</option>
          @endforeach
          </select>
      </div>
      <input type="hidden" name="status" value="1">
      <div class="form-floating mb-3">
          <input type="text" class="form-control" name="tampan_id" value="{{$member->tampan_id}}" id="floatingInputValue" placeholder="Tampan Id">
          <label for="floatingInputValue">Tampan Id</label>
    </div>
      
      <div class="form-floating mb-3">
          <input type="text" class="form-control" name="phone" value="{{$member->phone}}" id="floatingInputValue" placeholder="070 ___ __">
          <label for="floatingInputValue">Phone Number</label>
    </div>
    
    <div class="form-floating mb-3">
          <input type="file" class="form-control" name="avatar" id="floatingInputValue">
          <label for="floatingInputValue">Profile Image</label>
    </div>
    
    <div class="form-floating mb-3">
          <select class="form-control" name="marital" id="floatingInputValue">
          <label for="floatingInputValue">Marital Status</label>
          <option value="{{$member->marital}}">{{$member->marital}}</option>
          <option value="Single">Single</option>
          <option value="Married">Married</option>
          <option value="Prefer not to say">Prefer not to say</option>
          </select>
      </div>
  <div class="form-floating mb-3">
  <textarea class="form-control" name="biography"  rows="4" placeholder="Your Biography Here..." id="floatingTextarea">
      {{$member->biography}}
  </textarea>
  <label for="floatingTextarea">Boigraphy</label>
</div>

<div class="form-floating mb-3">
  <textarea class="form-control" name="address" placeholder="Address Here..." id="floatingTextarea">
      {{$member->address}}
  </textarea>
  <label for="floatingTextarea">Address</label>
</div>

<div class="form-floating mb-3">
          <input type="date" class="form-control" name="year_of_registration" value="{{$member->year_of_registration}}" id="floatingInputValue">
          <label for="floatingInputValue">Year Joined</label>
    </div>

      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Submit</button>
      </div>
    </div>
    </form>
            </div>
        </div>
    </div>
</x-master>