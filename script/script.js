 // Slick Banner

$('.slider').slick({
    dots: false,
    infinite: true,
    speed: 1000,
    slidesToShow: 1,
    fade: true,
    arrows: false,
    autoplay: true,
    autoplaySpeed: 2000,

});



// Testimonial


  $(document).ready(function(){
    $('.testimonial-carousel').slick({
      dots: true,
      arrows: false,
      autoplay: true,
      autoplaySpeed: 6000,
      speed: 800,
      infinite: true,
      slidesToShow: 1,
      slidesToScroll: 1,
      adaptiveHeight: true
    });
  });


// Counter animation
document.addEventListener("DOMContentLoaded", function () {
  const counters = document.querySelectorAll('.counter-value');
  const speed = 100;

  const animateCounter = (counter) => {
    const updateCount = () => {
      const target = +counter.getAttribute('data-count');
      const count = +counter.innerText;
      const increment = Math.ceil(target / speed);

      if (count < target) {
        counter.innerText = count + increment;
        setTimeout(updateCount, 20);
      } else {
        counter.innerText = target;
      }
    };
    updateCount();
  };

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 1.0 });

  counters.forEach(counter => observer.observe(counter));
});



// login

document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value.trim();
        let isValid = true;

        // Email validation
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Please enter a valid email address.");
            isValid = false;
        }

        // Password validation (min 8 chars)
        if (password.length < 8) {
            alert("Password must be at least 8 characters long.");
            isValid = false;
        }

        if (isValid) {
            form.submit();
        }
    });
});

