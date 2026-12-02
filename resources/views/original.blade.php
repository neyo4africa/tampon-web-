<x-master>
    <style>
.portfolio {
    padding: 60px 0;
}

.portfolio-item {
    position: relative;
    overflow: hidden;
    transition: transform 0.3s;
    margin-bottom: 30px; /* Add spacing between rows */
}

.portfolio-item:hover {
    transform: scale(1.05);
}

.portfolio-wrap {
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Adjust shadow opacity */
    overflow: hidden;
    position: relative;
}

.portfolio-wrap img {
    width: 100%; /* Ensure the image fills the width */
    height: 300px; /* Set a fixed height to maintain aspect ratio */
    object-fit: cover; /* Ensure the image covers the area */
    border-radius: 10px; /* Match the wrap's border-radius */
}

.portfolio-info {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 15px;
    background: rgba(0, 0, 0, 0.7);
    color: #fff;
    transition: opacity 0.3s;
    opacity: 0;
}

.portfolio-item:hover .portfolio-info {
    opacity: 1;
}

/* Lightbox specific styles */
.portfolio-lightbox img {
    transition: transform 0.3s;
}

.portfolio-lightbox img:hover {
    transform: scale(1.05);
}

/* Style for lightbox images */
.lightbox img {
    max-width: 90%; /* Limit the width of the lightbox image */
    max-height: 90%; /* Limit the height of the lightbox image */
}


    </style>
   <div class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>TAMPAN Original</h2>
            <ol>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Original</li>
            </ol>
        </div>
    </div>
</div>

<section class="portfolio">
    <div class="container-fluid">
        <div class="row portfolio-container">
            @foreach($originals as $origin)
            <div class="col-lg-3 col-md-6 portfolio-item">
                <div class="portfolio-wrap">
                    <a href="{{ asset($origin->avatar ?? 'tampan.png') }}" 
                       data-gallery="portfolioGallery" 
                       class="portfolio-lightbox" 
                       title="{{ $origin->name }}">
                        <img src="{{ asset($origin->avatar ?? 'tampan.png') }}" class="img-fluid" alt="{{ $origin->name }}">
                        <div class="portfolio-info">
                            <h4>{{ $origin->name }}</h4>
                            <p>{{ $origin->lga->name }} Local Government</p>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


<script>
    $(document).ready(function() {
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true
        });
    });
</script>

</x-master>