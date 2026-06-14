(function ($) {
    document.addEventListener("DOMContentLoaded", function () {
        const counters = document.querySelectorAll(".counter-number");
        counters.forEach(counter => {
            let target = +counter.getAttribute("data-target");
            let count = 0;
            let speed = target / 100;
            function updateCounter() {
                if (count < target) {
                    count += speed;
                    counter.innerText = Math.ceil(count);
                    setTimeout(updateCounter, 20);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            }
            updateCounter();
        });
    });
    $('.home-slider').owlCarousel({
        loop: true,
        autoplay: true,
        responsiveClass: true,
        rtl: true,
        nav: true,  // Enable arrows navigation
        navText: ['<i class="fa-solid fa-angle-left"></i>', '<i class="fa-solid fa-angle-right"></i>'], // You can customize these symbols for the arrows
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 1
            },
            1000: {
                items: 1
            }
        }
    });

    $('.store-slider').owlCarousel({
        loop: true,
        margin: 0,
        responsiveClass: true,
        autoplay: true,
        navText: ["<i class='fa fa-long-arrow-left'></i>", "<i class='fa fa-long-arrow-right'></i>"],
        rtl: true,
        responsive: {
            0: {
                items: 1,
                nav: true
            },
            600: {
                items: 2,
                nav: true
            },
            1000: {
                items: 3,
                nav: true,
                rtl: true,
            }
        }
    });

    $('.partener-slider').owlCarousel({
        loop: true,
        // margin: 20,
        responsiveClass: true,
        autoplay: true,
        navText: ["<i class='fa fa-long-arrow-left'></i>", "<i class='fa fa-long-arrow-right'></i>"],
        rtl: true,
        responsive: {
            0: {
                items: 1,
                nav: false
            },
            600: {
                items: 2,
                nav: false
            },
            1000: {
                items: 2,
                nav: false,
                rtl: true,
            }
        }
    });
})(jQuery)