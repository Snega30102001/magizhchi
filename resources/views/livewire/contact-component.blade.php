<div>
<div class="container mb-5 mt-5">
    <div class="row">
        <div class="col-lg-6 px-2 px-lg-4">
            <h2 class="fw-bold ls">
                We Provide best quality products in reasonable price.
            </h2>
            <!-- <p class="c3">
              Lorem ipsum dolor sit, amet consectetur adipisicing elit. Qui omnis voluptates ducimus nulla fuga tenetur dolore distinctio, repellat, corrupti et nihil! Quas officiis voluptatem rerum ipsam expedita aperiam molestias nemo.
            </p> -->
            <div class="row">

                <div class="col-12 mt-4">
                    <div class="con-box">
                        <img src="{{asset('images/con-location.png')}}"  alt="">
                        <div class="con-txt ms-3 ">
                            <h5 class="fw-bold ls mb-1 c1">Shop address</h5>
                            <p class="c1">
                              Magizhchi,
                              No.375,100 feet road,
                              <br>
                              Coimbatore -641012
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="con-box">
                        <img src="{{asset('images/con-call.png')}}"  alt="">
                        <div class="con-txt ms-3 ">
                            <h5 class="fw-bold ls mb-1 c1">Call us</h5>
                            <p class="c1  ls mb-1">+91 8903915857</p>
                            <p class="c1  ls mb-1">+91 8870675975</p>
                            <p class="c1  ls mb-1">+91 9489859086</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="con-box">
                        <img src="{{asset('images/con-mail.png')}}"  alt="">
                        <div class="con-txt ms-3 ">
                            <h5 class="fw-bold ls mb-1 c1">Email us</h5>
                            <p class="c1">magizhchi.swdata@gmail.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 p-3 p-lg-5 con-right mt-5 mt-lg-0">
            <div class="row">
                <div class="col-8">
                    <h5 class="c1 fw-bold ls mb-1" >Contact us</h5>
                    <p class="m-0 c3">We will respond as soon as we receive your message.</p>
                </div>
                <div class="col-4 text-end">
                    <img src="{{asset('images/chat.png')}}" class="chat" alt="">
                </div>
            </div>

            <form class="row g-3 needs-validation" novalidate>
                <div class="col-12">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control r-input" id="name_data" name="name_data" value="" required>
                    <div class="invalid-feedback">
                        Please enter a name.
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control r-input" id="phone" name="phone" value="" required pattern="\d{10}" title="Please enter a valid phone number with 10 digits" maxlength="10">
                    <div class="invalid-feedback">
                        Please enter a valid 10-digit phone number.
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Mail</label>
                    <input type="email" class="form-control r-input" id="email_data" name="email_data" value="" required>
                    <div class="invalid-feedback">
                        Please enter a valid email address.
                    </div>
                </div>
                <div class="col-12">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control area-text" rows="4" id="message_data" name="message_data" placeholder="" required></textarea>
                    <div class="invalid-feedback">
                        Please enter a message.
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-success w-100 py-2" type="submit"><i class="fa-brands fa-whatsapp me-2"></i> Send a message</button>
                </div>
            </form>

        </div>

    </div>
</div>

<div class="container-fluid p-0" data-aos="fade-up" >
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.2567846688175!2d76.9590802731735!3d11.019350554669732!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba85856ba1fe66b%3A0xd90c39e88a5e561f!2sMAGIZHCHI%20Baby%20shop!5e0!3m2!1sen!2sin!4v1715848033417!5m2!1sen!2sin" height="450" style="width:100%;border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
</div>
@push('scripts')
<script>
    function generateWhatsAppLink() {
        var name_data = document.getElementById('name_data').value;
        var phone = document.getElementById('phone').value;
        var message_data = document.getElementById('message_data').value;
        var email_data = document.getElementById('email_data').value;

        console.log("Name: " + name_data);
        console.log("Phone: " + phone);
        console.log("Message: " + message_data);
        console.log("Email: " + email_data);

        var formattedMessage = encodeURIComponent("Name: " + name_data + "\nPhone: " + phone  + "\nEmail: " + email_data + "\nMessage: " + message_data);

        var whatsappLink = "https://api.whatsapp.com/send?phone=+918903915857&text=" + formattedMessage;

        console.log("WhatsApp Link: " + whatsappLink);

        window.open(whatsappLink, '_blank');
    }

    // Toggle navbar style on scroll
    // $(window).scroll(function () {
    //     $('.navbar').toggleClass('newnav', $(this).scrollTop() > 10);
    // });

    // Disable form submissions if there are invalid fields
    (() => {
        'use strict';

        const forms = document.querySelectorAll('.needs-validation');

        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    generateWhatsAppLink();
                    event.preventDefault(); // Prevent default form submission to ensure the WhatsApp link opens
                }

                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>
@endpush
