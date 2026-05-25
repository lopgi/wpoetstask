$(function () {

    var $featured = $('#featured-image');

    function imageForSlide($slideEl) {
        // $slideEl is the inner .slide (slick wraps it in .slick-slide).
        return $slideEl.data('image') || $slideEl.find('[data-image]').data('image');
    }

    function swapFeatured(src) {
        if (!src) return;
        if ($featured.attr('src') === src) return;
        $featured.addClass('is-swapping');
        var pre = new Image();
        pre.onload = function () {
            $featured.attr('src', src).removeClass('is-swapping');
        };
        pre.onerror = function () {
            // give up gracefully
            $featured.attr('src', src).removeClass('is-swapping');
        };
        pre.src = src;
    }

    function buildSlider($el) {
        if ($el.hasClass('slick-initialized')) return;

        $el.on('init afterChange', function (evt, slick, currentSlide) {
            var idx = currentSlide || 0;
            var $inner = slick.$slides.eq(idx).find('.slide');
            swapFeatured(imageForSlide($inner));
        });

        $el.slick({
            dots: true,
            arrows: true,
            infinite: false,
            adaptiveHeight: true,
            speed: 350
        });
    }

    // Init the slider for the initially-visible category.
    buildSlider($('.slider-for-cat.is-active'));

    // Column 1 tabs -> swap which slider is visible, then sync col 3 image.
    $('.tab-list .nav-link').on('click', function () {
        var $btn = $(this);
        if ($btn.hasClass('active')) return;

        $('.tab-list .nav-link').removeClass('active');
        $btn.addClass('active');

        var catId = $btn.data('cat');
        var $target = $('.slider-for-cat[data-cat="' + catId + '"]');

        $('.slider-for-cat').removeClass('is-active');
        $target.addClass('is-active');

        buildSlider($target);

        if ($target.hasClass('slick-initialized')) {
            $target.slick('setPosition');
            var idx = $target.slick('slickCurrentSlide') || 0;
            var $inner = $target.find('.slick-slide').eq(idx).find('.slide');
            swapFeatured(imageForSlide($inner));
        }
    });

    // --- Mobile view ---------------------------------------------------
    function buildMobileSlider($el) {
        if ($el.hasClass('slick-initialized')) return;
        $el.slick({
            dots: true,
            arrows: false,
            infinite: true,
            adaptiveHeight: false
        });
    }

    $('.mobile-view .accordion-collapse.show .mobile-slider').each(function () {
        buildMobileSlider($(this));
    });
    $('.mobile-view .accordion-collapse').on('shown.bs.collapse', function () {
        var $s = $(this).find('.mobile-slider');
        buildMobileSlider($s);
        if ($s.hasClass('slick-initialized')) $s.slick('setPosition');
    });

});
