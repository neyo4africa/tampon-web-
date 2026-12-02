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
        
         
        <div class="container mt-4">
    <div class="row">
        @foreach ($countries as $country)
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <div class="card {{ 'card-custom-' . (($loop->index % 4) + 1) }}">
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('countries.name', $country->name) }}" class="text-decoration-none text-dark">{{ $country->name }}</a>
                        </h5>
                        <p class="card-text">Total Members: {{ $country->members->count() }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>


          
</main>
</x-master>