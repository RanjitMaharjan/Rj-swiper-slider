jQuery(window).on('elementor/frontend/init', function () {

    elementorFrontend.hooks.addAction(
        'frontend/element_ready/rj_swiper.default',
        function ($scope) {

            let swiper = new Swiper($scope.find('.rj-post')[0], {

                slidesPerView: 2,
                spaceBetween: 20,
                loop: true,
                observer: true,
                observeParents: true,

                navigation: {
                    nextEl: $scope.find('.swiper-button-next')[0],
                    prevEl: $scope.find('.swiper-button-prev')[0],
                },

                pagination: {
                    el: $scope.find('.swiper-pagination')[0],
                    clickable: true,
                },

                breakpoints: {
                    0: { slidesPerView: 1 },
                    768: { slidesPerView: 1 },
                    1024: { slidesPerView: 2 }
                }

            });

            setTimeout(function () {
                swiper.update();
            }, 300);

        }
    );

});