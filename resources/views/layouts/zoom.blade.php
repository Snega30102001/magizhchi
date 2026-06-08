<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/png" href="{{asset('images/fav.png')}}">
    <title>Magizhchi</title>
    <link rel="shortcut icon" href="{{asset('images/logo.png')}}" type="image/png">
    <!-- links -->
    <link rel="stylesheet" href="{{asset('css/index.css')}}">
    <link rel="stylesheet" href="{{asset('css/other.css')}}">
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
          <!-- Fontawsome icons Elements -->

          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
</head>

<body>
    <div class="container zoom-con p-1">
        <div class="image-container">
            <img src="{{ asset('category/product/' . $originalImageName) }}" alt="Product Image" id="productImage" />
            <i class="fa-solid fa-magnifying-glass-plus zoom-icon"></i>
        </div>

        <a href="{{ route('product.detail', ['slug' => $product->slug]) }}" type="button" class="btn btn-dark go-back">X</a>
    </div>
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






    </script>
</body>

</html>