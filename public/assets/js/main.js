Fancybox.bind("[data-fancybox]", {
    // Your custom options
  });

 
AOS.init({
  // Global settings:
  disable: false, // accepts following values: 'phone', 'tablet', 'mobile', boolean, expression or function
  startEvent: 'DOMContentLoaded', // name of the event dispatched on the document, that AOS should initialize on
  initClassName: 'aos-init', // class applied after initialization
  animatedClassName: 'aos-animate', // class applied on animation
  useClassNames: false, // if true, will add content of `data-aos` as classes on scroll
  disableMutationObserver: false, // disables automatic mutations' detections (advanced)
  debounceDelay: 50, // the delay on debounce used while resizing window (advanced)
  throttleDelay: 99, // the delay on throttle used while scrolling the page (advanced)
  

  // Settings that can be overridden on per-element basis, by `data-aos-*` attributes:
  offset: 120, // offset (in px) from the original trigger point
  delay: 0, // values from 0 to 3000, with step 50ms
  duration: 900, // values from 0 to 3000, with step 50ms
  easing: 'ease', // default easing for AOS animations
  once: false, // whether animation should happen only once - while scrolling down
  mirror: false, // whether elements should animate out while scrolling past them
  anchorPlacement: 'top-bottom', // defines which position of the element regarding to window should trigger the animation

});



// counter


document.addEventListener("DOMContentLoaded", function() {
    const counters = [
        { element: '.counter1', endValue: 300 },
        { element: '.counter2', endValue: 60 },
        { element: '.counter3', endValue: 900 },
        { element: '.counter4', endValue: 3250 }
    ];

    let hasAnimated = false;

    function animateCounter(element, start, end, duration) {
        let startTime = null;

        function updateCounter(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            const currentCount = Math.floor(progress * (end - start) + start);
            document.querySelector(element).textContent = currentCount + "+";

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            }
        }

        requestAnimationFrame(updateCounter);
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !hasAnimated) {
                counters.forEach(counter => {
                    animateCounter(counter.element, 0, counter.endValue, 6000);
                });
                hasAnimated = true; // Prevent further animations
            } else if (!entry.isIntersecting) {
                hasAnimated = false; // Reset for future scrolls
                counters.forEach(counter => {
                    document.querySelector(counter.element).textContent = "0+";
                });
            }
        });
    });

    observer.observe(document.querySelector('#counter'));
});


