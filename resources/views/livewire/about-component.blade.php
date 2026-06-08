<div class="about-page">
    <!-- main content -->
    <div class="container px-4 px-lg-0 mb-5 mt-5">
        <div class="row">
            <div class="col-lg-6">
                <img src="{{ asset('images/about-banner.jpg') }}" 
                     class="w-100" 
                     alt="Magizhchi About Banner"
                     loading="lazy">
            </div>
            <div class="col-lg-6">
                <h5 class="fw-bold c1">About Us</h5>
                <p class="js c3">
                    MAGIZHCHI means happiness. When a newborn arrives in the family everyone will be in MAGIZHCHI. 
                    When we give or receive gifts as a symbol of love, the feel that we get is MAGIZHCHI. 
                    Hence our store is named MAGIZHCHI.
                </p>
                <p class="js c3">
                    MAGIZHCHI Journey started in 2017 at No.375, 100 Feet Road, Coimbatore as a retail outlet. 
                    We have served 25,000+ customers in our retail outlet so far. 
                    We deal with maternity and newborn essentials along with toys, clothing up to 6 years of age.  
                    Our Gift range includes handicrafts, home decors, fancy and other gift articles.
                </p>
                <p class="js c3">
                    With enormous support and encouragement from our retail customers, here we are extending our 
                    sales through our dedicated online portal. Currently we are shipping all over India.
                </p>
                <p class="js c3">
                    All our products are handpicked by us, and we do a thorough damage check after receiving the 
                    products at the store, ensuring zero returns due to defective goods. 
                    Providing the best quality at the best price is our motto. Our customers are our priority.
                </p>
                <p>
                    Feel free to reach us at 
                    <span class="fw-bold text-success">+91 8870264448</span> 
                    for any enquiries or concerns.
                </p>
                <p><span class="fw-bold">Trade Name :</span> MAGIZHCHI</p>
                <p><span class="fw-bold">GSTIN :</span> 33ACAPU6864C1ZM</p>
            </div>
        </div>
    </div>

    <!-- testimonials -->
    <div class="container testimonial py-5">
        <script src="https://static.elfsight.com/platform/platform.js" data-use-service-core defer></script>
        <div class="elfsight-app-0a0314c2-0ea4-407a-bb9f-ad3249d614b7" data-elfsight-app-lazy></div>
    </div>
</div>

@pushOnce('scripts')
<script>
    // Only include if you actually use .tes-pro slider
    if ($('.tes-pro').length) {
        var sim = $('.tes-pro').owlCarousel({
            loop: true,
            nav: false,
            dots: false,
            autoplay: true,
            autoplayTimeout: 4000,
            autoplaySpeed: 1000,
            margin: 10,
            responsiveClass: true,
            responsive: {
                0: { items: 1 },
                600: { items: 3 },
                1000: { items: 3 }
            }
        });

        $('.snxt').click(function() { sim.trigger('next.owl.carousel'); });
        $('.sprv').click(function() { sim.trigger('prev.owl.carousel', [1000]); });
    }
</script>
@endpushOnce
