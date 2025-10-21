<div>
    @if ($aboutSection)
        <!-- About Section -->
        <section id="about" class="about section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-center justify-content-between g-lg-5">
                    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                        <div class="image-wrapper">
                            @if ($aboutSection->image)
                                <img src="{{ $aboutSection->image_url }}" class="img-fluid rounded"
                                    alt="{{ $aboutSection->title }}">
                            @else
                                <img src="assets/img/about/about-portrait-7.webp" class="img-fluid rounded"
                                    alt="About Us Image">
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                        <div class="content">
                            <h2 class="mb-4">{{ $aboutSection->title }}</h2>
                            <h5 class="mb-4">{{ $aboutSection->subtitle }}</h5>
                            <p>{{ $aboutSection->description }}</p>

                            @if ($aboutSection->features->count() > 0)
                                <div class="features-list mt-5" data-aos="fade-up" data-aos-delay="400">
                                    <div class="row g-4">
                                        @foreach ($aboutSection->features as $feature)
                                            <div class="col-md-6">
                                                <div class="feature-item">
                                                    <i class="{{ $feature->icon }}"></i>
                                                    <h5>{{ $feature->title }}</h5>
                                                    <p>{{ $feature->description }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if ($aboutSection->button_text_1 || $aboutSection->button_text_2)
                                <div class="mt-5" data-aos="fade-up" data-aos-delay="600">
                                    @if ($aboutSection->button_text_1)
                                        <a href="{{ $aboutSection->button_url_1 ?? '#' }}"
                                            class="btn btn-primary me-3">{{ $aboutSection->button_text_1 }}</a>
                                    @endif
                                    @if ($aboutSection->button_text_2)
                                        <a href="{{ $aboutSection->button_url_2 ?? '#' }}"
                                            class="btn btn-outline-primary">{{ $aboutSection->button_text_2 }}</a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /About Section -->
    @endif
</div>
