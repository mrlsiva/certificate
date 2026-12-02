$(function () {
    if (window.flashMessages) {
        window.flashMessages.forEach(function (message) {
            Swal.fire({
                icon: message.type,
                title: message.text,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        });
    }
});

// Scroll reveal: fade/slide content in as it enters the viewport.
(function () {
    if (!('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var selector = [
        '.section-head', '.section-title', '.stat-strip', '.cert-tile', '.exam-card', '.deal-card',
        '.how-step', '.step-card', '.trust-card', '.faq-accordion .accordion-item', '.contact-band'
    ].join(',');

    function init() {
        var targets = Array.prototype.filter.call(document.querySelectorAll(selector), function (el) {
            // Skip titles already animated as part of their section head.
            return !(el.classList.contains('section-title') && el.closest('.section-head'));
        });
        if (!targets.length) return;

        var observer = new IntersectionObserver(function (entries) {
            var batch = 0;
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var el = entry.target;
                observer.unobserve(el);
                el.style.transitionDelay = Math.min(batch++, 6) * 80 + 'ms';
                el.classList.add('is-visible');
                el.addEventListener('transitionend', function done(e) {
                    if (e.target !== el || e.propertyName !== 'opacity') return;
                    el.removeEventListener('transitionend', done);
                    // Hand control back to the element's own hover transitions.
                    el.classList.remove('reveal', 'is-visible');
                    el.style.transitionDelay = '';
                });
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

        targets.forEach(function (el) {
            el.classList.add('reveal');
            observer.observe(el);
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
