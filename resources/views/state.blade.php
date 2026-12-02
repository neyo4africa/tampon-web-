<x-master>
<style>
    /* Custom styles */
.card-custom-1 {
    background-color: #f8d7da; /* Light Red */
    color: #721c24; /* Dark Red text */
}

.card-custom-2 {
    background-color: #d1ecf1; /* Light Blue */
    color: #0c5460; /* Dark Blue text */
}

.card-custom-3 {
    background-color: #d4edda; /* Light Green */
    color: #155724; /* Dark Green text */
}

.card-custom-4 {
    background-color: #fff3cd; /* Light Yellow */
    color: #856404; /* Dark Yellow text */
}
</style>

    <main id="main">
        
         
       <section id="Member" class="team section-bg">

        
        <div class="container mt-4">
            
            <a href="{{route('countries')}}" class="btn btn-outline-success"> {{$states->first()->country->name}} </a>

       
        <div class="section-title">
          <h2>All {{$states->first()->country->name}}n States Member</h2>
        </div>
    <div class="row">
        @foreach ($states as $state)
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card {{ 'card-custom-' . (($loop->index % 4) + 1) }}">
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('states.name', $state->name) }}" class="text-decoration-none text-dark">{{ $state->name }}</a>
                        </h5>
                        <p class="card-text">Total Members: {{ $state->members->count() }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>


          
</main>
</x-master>