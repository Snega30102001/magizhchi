<div class="col-lg-6 p-lg-3 slides-new">

<div  class="swiper mySwiper2 main-pro-slider-box">
    <div class="swiper-wrapper product">
      <div id='lens'></div>
      @foreach(json_decode($product->image, true) as $key => $image)

      <div class="swiper-slide top-sli pt-3">
        <div class="item main-sli slideshow-items-container">
            <img src="{{asset('category/product/' . rawurlencode($image)) }}" class="d-none d-lg-block slideshow-items active" style="width:100%">
            <a href="{{ route('zoom', ['slug' => $product->slug, 'selectedImage' => base64_encode($image)]) }}" class="w-100 d-lg-none">
                <img src="{{ asset('category/product/' . rawurlencode($image)) }}" class="" style="width:100%">
            </a>
        </div>
      </div>
      @endforeach
      <!--  -->
    </div>
    <!-- <div class="swiper-button-next swip-btn"></div>
    <div class="swiper-button-prev swip-btn" ></div> -->
  </div>
  <div thumbsSlider=""  class="swiper mySwiper mt-3">
    <div class="swiper-wrapper small-sli-box px-5">
    @foreach(json_decode($product->image, true) as $key => $image)
      <div class="swiper-slide small-sli slideshow-thumbnails active">
        <img src="{{asset('category/product/' . rawurlencode($image)) }}" alt="Product image"/>
      </div>
    @endforeach

    </div>
    <div class="swiper-button-next swip-btn"></div>
    <div class="swiper-button-prev swip-btn"></div>
  </div>
</div>
<!-- slider end -->

@push('scripts')
<script>
        // fon nav bar
        // $(window).scroll(function () {
        //   $('.navbar').toggleClass('newnav', $(this).scrollTop() > 10);
        // });

        $(window).scroll(function () {
          $('.pro-btn-box').toggleClass('mob-pro-btn-box', $(this).scrollTop() > 700);
        });

        // zooom option
        $(document).ready(function () {

$('.slideshow-thumbnails').click(function () { changeSlide($(this)); });

$(document).mousemove(function (e) {
    var x = e.clientX; var y = e.clientY;

    var x = e.clientX; var y = e.clientY;

    var imgx1 = $('.slideshow-items.active').offset().left;
    var imgx2 = $('.slideshow-items.active').outerWidth() + imgx1;
    var imgy1 = $('.slideshow-items.active').offset().top;
    var imgy2 = $('.slideshow-items.active').outerHeight() + imgy1;

    if (x > imgx1 && x < imgx2 && y > imgy1 && y < imgy2) {
        $('#lens').show(); $('#result').show();
        imageZoom($('.slideshow-items.active'), $('#result'), $('#lens'));
    } else {
        $('#lens').hide(); $('#result').hide();
    }

});

});

function imageZoom(img, result, lens) {

result.width(img.innerWidth()); result.height(img.innerHeight());
lens.width(img.innerWidth() / 2); lens.height(img.innerHeight() / 2);

result.offset({ top: img.offset().top, left: img.offset().left + img.outerWidth() + 10 });

var cx = img.innerWidth() / lens.innerWidth(); var cy = img.innerHeight() / lens.innerHeight();

result.css('backgroundImage', 'url(' + img.attr('src') + ')');
result.css('backgroundSize', img.width() * cx + 'px ' + img.height() * cy + 'px');

lens.mousemove(function (e) { moveLens(e); });
img.mousemove(function (e) { moveLens(e); });
lens.on('touchmove', function () { moveLens(); })
img.on('touchmove', function () { moveLens(); })

function moveLens(e) {
    var x = e.clientX - lens.outerWidth() / 2;
    var y = e.clientY - lens.outerHeight() / 2;
    if (x > img.outerWidth() + img.offset().left - lens.outerWidth()) { x = img.outerWidth() + img.offset().left - lens.outerWidth(); }
    if (x < img.offset().left) { x = img.offset().left; }
    if (y > img.outerHeight() + img.offset().top - lens.outerHeight()) { y = img.outerHeight() + img.offset().top - lens.outerHeight(); }
    if (y < img.offset().top) { y = img.offset().top; }
    lens.offset({ top: y, left: x });
    result.css('backgroundPosition', '-' + (x - img.offset().left) * cx + 'px -' + (y - img.offset().top) * cy + 'px');
}
}

 function changeSlide(elm) {
            $('.slideshow-items').removeClass('active');
            $('.slideshow-items').eq(elm.index()).addClass('active');
            $('.slideshow-thumbnails').removeClass('active');
            $('.slideshow-thumbnails').eq(elm.index()).addClass('active');
        }
  
        // swiper slider script

        // pich to zoom

//         document.addEventListener("DOMContentLoaded", function (event) {
//   var el = document.querySelector('div.hover-pinch-zoom-img');
//   init_zoom(el);
// });
        
        var swiper = new Swiper(".mySwiper", {
          // spaceBetween: 10,
          slidesPerView: 3,
          freeMode: true,
          watchSlidesProgress: true,
          loop: true,
          navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
          },
  
        });
        var swiper2 = new Swiper(".mySwiper2", {
          spaceBetween: 10,
          navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
          },
          thumbs: {
            swiper: swiper,
          },
        });

//         document.addEventListener("DOMContentLoaded", function() {
//             const zooming = new Zooming({
//                 bgColor: '(67, 67, 67,.5)', // Change the background color during zooming
//                 zIndex: 9999,
//                 scaleBase: 3.0 // Set the z-index to ensure the zoomed image appears on top of other elements
//             });
//             zooming.listen('.swiper-zoom-container');
//         });

                // new similar product slider
                var owl = $('.sim-pro');
owl.owlCarousel(
  {
            loop: true,
            nav: false,
            dots: false,
            autoplay: true,
            autoplayTimeout: 4000,
            autoplaySpeed: 1000,
            margin: 10,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 2,

                },
                600: {
                    items: 2,

                },
                1000: {
                    items: 4,


                }
            }
        }
);
// Go to the next item
$('.owl-next').click(function() {
    owl.trigger('next.owl.carousel');
})
// Go to the previous item
$('.owl-prev').click(function() {
    // With optional speed parameter
    // Parameters has to be in square bracket '[]'
    owl.trigger('prev.owl.carousel', [1000]);
})

      </script>

      <!-- for mobile zoom -->
      <script>

        // script.js
        const imageContainer = document.querySelector('.image-container');
        const productImage = document.querySelector('#productImage');

        let initialDistance = 0;
        let currentScale = 1;
        let isDragging = false;
        let startX = 0;
        let startY = 0;
        let translateX = 0;
        let translateY = 0;

        imageContainer.addEventListener('touchstart', (e) => {
            if (e.touches.length === 2) {
                const touch1 = e.touches[0];
                const touch2 = e.touches[1];
                initialDistance = Math.hypot(
                    touch2.clientX - touch1.clientX,
                    touch2.clientY - touch1.clientY
                );
            } else if (e.touches.length === 1) {
                isDragging = true;
                const touch = e.touches[0];
                startX = touch.clientX;
                startY = touch.clientY;
            }
        });

        imageContainer.addEventListener('touchmove', (e) => {
            if (e.touches.length === 2) {
                const touch1 = e.touches[0];
                const touch2 = e.touches[1];
                const newDistance = Math.hypot(
                    touch2.clientX - touch1.clientX,
                    touch2.clientY - touch1.clientY
                );

                const scaleDelta = (newDistance - initialDistance) * 0.01; // Adjust the sensitivity of zooming

                currentScale = Math.max(1, currentScale + scaleDelta);

                productImage.style.transform = `scale(${currentScale})`;

                initialDistance = newDistance;
            } else if (isDragging && e.touches.length === 1) {

                if (currentScale > 1) {
                    const sensitivityFactor = 0.5; // Adjust the sensitivity of dragging
                    const touch = e.touches[0];

                    const deltaX = touch.clientX - startX;
                    const deltaY = touch.clientY - startY;

                    const maxTranslateX = (currentScale) * (imageContainer.offsetWidth / 10);
                    const maxTranslateY = (currentScale) * (imageContainer.offsetHeight / 10);

                    translateX = Math.max(-maxTranslateX, Math.min(maxTranslateX, translateX + deltaX * sensitivityFactor));
                    translateY = Math.max(-maxTranslateY, Math.min(maxTranslateY, translateY + deltaY * sensitivityFactor));

                    productImage.style.transform = `scale(${currentScale}) translate(${translateX}px, ${translateY}px)`;

                    startX = touch.clientX;
                    startY = touch.clientY;
                }
            }
        });

        imageContainer.addEventListener('touchend', () => {
            initialDistance = 0;
            isDragging = true;
        });

        imageContainer.addEventListener('touchcancel', () => {
            initialDistance = 0;
            isDragging = false;
        });



// quantity plus minus
function qty(val){
pqty = $('.prdqty').val();
if (val == "plus") {
  var newVal = parseFloat(pqty) + 1;
} else {
if (pqty > 50) {
  var newVal = parseFloat(pqty) - 1;
} else {
  newVal = 50;
}
}
$('.prdqty').val(newVal);
}


          </script>
@endpush