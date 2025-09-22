<footer class="bg-gradient-to-r from-gray-900 via-indigo-900 to-purple-900 text-white py-14">
    <div class="container mx-auto px-6">
        <!-- Top Section: Logo + Columns -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10">

            <!-- Logo & Brand Info -->
            <div class="space-y-3">
                <a href="/" class="text-3xl font-bold text-yellow-300 hover:text-yellow-400 transition">DELANI</a>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Shop the latest trends with confidence and style.
                </p>
            </div>

            <!-- Shop By Categories -->
            <div>
                <h4 class="text-lg font-semibold text-yellow-300 mb-4">Shop By</h4>
                <ul class="space-y-2">
                    <li>
                        <a href="/household-essentials"
                            class="block text-gray-300 hover:text-yellow-300 hover:underline underline-offset-4 transition">
                            Household Essentials
                        </a>
                    </li>
                    <li>
                        <a href="/grocery-staples"
                            class="block text-gray-300 hover:text-yellow-300 hover:underline underline-offset-4 transition">
                            Grocery Staples
                        </a>
                    </li>
                    <li>
                        <a href="/spices-masalas"
                            class="block text-gray-300 hover:text-yellow-300 hover:underline underline-offset-4 transition">
                            Spices & Masalas
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="text-lg font-semibold text-yellow-300 mb-4">Support</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-300 hover:text-yellow-300 hover:underline transition">Track
                            Order</a></li>
                    <li><a href="#"
                            class="text-gray-300 hover:text-yellow-300 hover:underline transition">Returns</a></li>
                    <li><a href="#"
                            class="text-gray-300 hover:text-yellow-300 hover:underline transition">Shipping</a></li>
                    <li><a href="#"
                            class="text-gray-300 hover:text-yellow-300 hover:underline transition">FAQs</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="space-y-3">
                <h4 class="text-lg font-semibold text-yellow-300 mb-4">Contact Us</h4>
                <p class="text-gray-300 text-sm">46 A, Gopal Nagar, Yashoda Nagar, Kanpur, Uttar Pradesh 208011</p>
                <p class="text-gray-300 text-sm">📞 (+91) 91402 41614</p>
                <div class="flex space-x-3 mt-4">
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-yellow-300 hover:text-gray-900 transition transform hover:scale-110">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-yellow-300 hover:text-gray-900 transition transform hover:scale-110">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-yellow-300 hover:text-gray-900 transition transform hover:scale-110">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-yellow-300 hover:text-gray-900 transition transform hover:scale-110">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Newsletter -->
            <div class="space-y-3">
                <h4 class="text-lg font-semibold text-yellow-300 mb-4">Newsletter</h4>
                <form class="flex flex-col">
                    <input type="email" placeholder="Your Email"
                        class="bg-white text-gray-900 p-3 rounded-lg mb-3 shadow-md focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 transition">
                    <button
                        class="bg-gradient-to-r from-yellow-400 to-orange-500 text-gray-900 font-semibold py-2 px-4 rounded-lg shadow hover:from-yellow-500 hover:to-orange-600 transition">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="mt-12 pt-6 border-t border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-6">
            <img src="{{ asset('images/products/payment-methods.png.png') }}" alt="Payment Methods"
               class="w-60 sm:w-72 h-auto" />
            <p class="text-gray-400 text-sm text-center sm:text-left">
                © 2025 Optiflow Technologies • Design & Developed by
                <a href="https://www.optiflowtechnologies.com/"
                    class="text-yellow-300 hover:text-yellow-400 font-medium transition">Optiflow Technologies</a>
            </p>
        </div>
    </div>
</footer>



<!-- Include Font Awesome for social media icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Include Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Include Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Include Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>


<!--===============================================================================================-->
<script src="{{ asset('vendor/jquery/jquery-3.2.1.min.js') }}"></script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/animsition/js/animsition.min.js') }}"></script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/bootstrap/js/popper.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/select2/select2.min.js') }}"></script>
<script>
    $(".js-select2").each(function() {
        $(this).select2({
            minimumResultsForSearch: 20,
            dropdownParent: $(this).next('.dropDownSelect2')
        });
    })
</script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/daterangepicker/moment.min.js') }}"></script>
<script src="{{ asset('vendor/daterangepicker/daterangepicker.js') }}"></script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/slick/slick.min.js') }}"></script>
<script src="{{ asset('js/slick-custom.js') }}"></script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/parallax100/parallax100.js') }}"></script>
<script>
    $('.parallax100').parallax100();
</script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/MagnificPopup/jquery.magnific-popup.min.js') }}"></script>
<script>
    $('.gallery-lb').each(function() { // the containers for all your galleries
        $(this).magnificPopup({
            delegate: 'a', // the selector for gallery item
            type: 'image',
            gallery: {
                enabled: true
            },
            mainClass: 'mfp-fade'
        });
    });
</script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/isotope/isotope.pkgd.min.js') }}"></script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/sweetalert/sweetalert.min.js') }}"></script>
<script>
    $('.js-addwish-b2').on('click', function(e) {
        e.preventDefault();
    });

    $('.js-addwish-b2').each(function() {
        var nameProduct = $(this).parent().parent().find('.js-name-b2').html();
        $(this).on('click', function() {
            swal(nameProduct, "is added to wishlist !", "success");

            $(this).addClass('js-addedwish-b2');
            $(this).off('click');
        });
    });

    $('.js-addwish-detail').each(function() {
        var nameProduct = $(this).parent().parent().parent().find('.js-name-detail').html();

        $(this).on('click', function() {
            swal(nameProduct, "is added to wishlist !", "success");

            $(this).addClass('js-addedwish-detail');
            $(this).off('click');
        });
    });

    /*---------------------------------------------*/

    $('.js-addcart-detail').each(function() {
        var nameProduct = $(this).parent().parent().parent().parent().find('.js-name-detail').html();
        $(this).on('click', function() {
            swal(nameProduct, "is added to cart !", "success");
        });
    });
</script>
<!--===============================================================================================-->
<script src="{{ asset('vendor/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<script>
    $('.js-pscroll').each(function() {
        $(this).css('position', 'relative');
        $(this).css('overflow', 'hidden');
        var ps = new PerfectScrollbar(this, {
            wheelSpeed: 1,
            scrollingThreshold: 1000,
            wheelPropagation: false,
        });

        $(window).on('resize', function() {
            ps.update();
        })
    });
</script>
<!--===============================================================================================-->
<script src="{{ asset('js/main.js') }}"></script>
