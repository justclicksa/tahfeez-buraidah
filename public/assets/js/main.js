function getLastTenYears() {
    const currentYear = new Date().getFullYear();
    const years = [];
    for (let i = 9; i >= 0; i--) {
        years.push(currentYear - i);
    }
    return years;
}

const FULL_LABELS = getLastTenYears();
const FULL_DATA_SET_1 = [50, 45, 60, 55, 70, 80, 90, 85, 100, 110];
const FULL_DATA_SET_2 = [20, 30, 40, 35, 50, 60, 75, 70, 85, 95];

let myChart;

function updateChartRange(startIndex) {
    const newLabels = FULL_LABELS.slice(startIndex);
    const newData1 = FULL_DATA_SET_1.slice(startIndex);
    const newData2 = FULL_DATA_SET_2.slice(startIndex);

    myChart.data.labels = newLabels;
    myChart.data.datasets[0].data = newData1;
    myChart.data.datasets[1].data = newData2;

    // document.getElementById('sliderLabel').textContent = newLabels;

    myChart.update();
}

$(document).ready(function() {

    AOS.init();

    $("#main-carousel").owlCarousel({
        rtl: true,
        loop:true,
        responsiveClass:true,
        autoplay:true,
        autoplayTimeout:5000,
        items:1,
        animateOut: 'fadeOut',
        nav:false,
        dots: false,
        responsive:{
            0:{
                items:1,
                nav:false
            },
            600:{
                items:1,
                nav:false
            },
            1000:{
                items:1,
                nav:false,
            }
        }
    });

    $("#news-carousel").owlCarousel({
        center: true,
        rtl: true,
        items:3,
        nav:false,
        loop:true,
        margin: 24,
        autoplay:true,
        autoplayTimeout:4000,
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
                nav:false
            },
            600:{
                items:2,
                nav:false
            },
            1000:{
                items:3,
                nav:false,
            }
        }
    });

    $("#partners-carousel").owlCarousel({
        center: true,
        rtl: true,
        items:5,
        nav:true,
        dots: false,
        loop:true,
        margin: 24,
        autoplay:true,
        autoplayTimeout:4000,
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
                nav:false
            },
            600:{
                items:2,
                nav:false
            },
            1000:{
                items:5,
                nav:true,
            }
        },
        navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"]
    });

    $(".text-overlay").hover(
    function() {
        $(this).fadeTo("fast", 0.7);
    },
    function() {
        $(this).fadeTo("fast", 0);
        }
    );

    const chartEl = document.getElementById('myLineChart');
    const slider = document.getElementById('yearSlider');

    if (chartEl && typeof Chart !== 'undefined') {
        const ctx = chartEl.getContext('2d');

        const initialConfig = {
            type: 'line',
            data: {
                labels: FULL_LABELS,
                datasets: [
                    {
                        label: 'طلاب',
                        data: FULL_DATA_SET_1,
                        borderColor: '#007497',
                        tension: 0.4,
                        fill: false
                    },
                    {
                        label: 'طالبات',
                        data: FULL_DATA_SET_2,
                        borderColor: '#E9937D',
                        tension: 0.4,
                        fill: false
                    }
                ]
            },
            options: {}
        };

        myChart = new Chart(ctx, initialConfig);

        if (slider) {
            slider.addEventListener('input', function(event) {
                const startIndex = parseInt(event.target.value);
                updateChartRange(startIndex);
            });
        }
    }


    $(".navbar-burger").click(function() {

        $(".navbar-burger").toggleClass("is-active");
        $(".navbar-menu").toggleClass("is-active");

    });

    var sections = $('.anchor-section');
    var tabs = $('.vertical-tabs li');

    $('.vertical-tabs a').on('click', function(event) {
        if (this.hash !== "") {
            event.preventDefault();

            var hash = this.hash;
            
            tabs.removeClass('is-active');
            $(this).parent('li').addClass('is-active');

            var targetPosition = $(hash).offset().top;

            $('html, body').animate({
                scrollTop: targetPosition - 10
            }, 800);
        }
    });

    $(window).on('scroll', function() {
        var currentScroll = $(window).scrollTop();
        
        sections.each(function() {
            var sectionTop = $(this).offset().top - 150;
            var sectionBottom = sectionTop + $(this).outerHeight();
            var sectionId = $(this).attr('id');

            if (currentScroll >= sectionTop && currentScroll < sectionBottom) {
                tabs.removeClass('is-active');
                $('.vertical-tabs a[href="#' + sectionId + '"]').parent('li').addClass('is-active');
            }
        });
    });

var mybutton = $("#scrollToTopBtn");
    var scrollThreshold = 300;

    $(window).scroll(function() {
        if ($(document).scrollTop() > scrollThreshold) {
            mybutton.fadeIn();
        } else {
            mybutton.fadeOut();
        }
    });

    mybutton.click(function(e) {
        e.preventDefault();
        $('html, body').animate({scrollTop : 0}, 800);
        return false;
    });

});
/* ===== موشن العدّاد التصاعدي للأرقام والإحصائيات =====
   يعمل في أي صفحة فيها .metric-value[data-count] (الرئيسية + صفحة الأرقام) */
(function () {
    var counters = document.querySelectorAll('.metric-value[data-count]');
    if (!counters.length) return;

    function formatNumber(n) {
        // فواصل الآلاف بالنمط الإنجليزي كما في البيانات الأصلية
        return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    function animate(el) {
        if (el.dataset.animated) return;
        el.dataset.animated = '1';

        var raw = el.textContent.trim();
        var match = raw.match(/[\d.,]+/);          // أول رقم في النص
        if (!match) return;                         // لا يوجد رقم — اتركه كما هو

        var numStr = match[0].replace(/,/g, '');
        var target = parseFloat(numStr);
        if (isNaN(target)) return;

        var prefix = raw.slice(0, match.index);
        var suffix = raw.slice(match.index + match[0].length);
        var duration = 1600;
        var start = null;

        function step(ts) {
            if (!start) start = ts;
            var progress = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
            el.textContent = prefix + formatNumber(target * eased) + suffix;
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = prefix + formatNumber(target) + suffix;
            }
        }
        requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animate(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });
        counters.forEach(function (c) { observer.observe(c); });
    } else {
        counters.forEach(animate); // بديل للمتصفحات القديمة
    }
})();
