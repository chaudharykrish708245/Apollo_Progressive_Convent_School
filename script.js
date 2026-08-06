

// ================= SMOOTH SCROLL =================
function scrollToSection(id){
  document.getElementById(id).scrollIntoView({
    behavior: 'smooth'
  });
}


// ================= SCROLL FADE ANIMATION =================
const fadeElements = document.querySelectorAll('.fade');

window.addEventListener('scroll', () => {
  fadeElements.forEach(el => {
    const top = el.getBoundingClientRect().top;

    if (top < window.innerHeight - 100) {
      el.classList.add('show');
    }
  });
});


// ================= COUNTER ANIMATION =================
const counters = document.querySelectorAll('.count');

counters.forEach(counter => {
  counter.innerText = '0';

  const update = () => {
    const target = +counter.getAttribute('data-target');
    const current = +counter.innerText;
    const increment = target / 100;

    if (current < target) {
      counter.innerText = Math.ceil(current + increment);
      setTimeout(update, 20);
    } else {
      counter.innerText = target;
    }
  };

  update();
});


// ================= CARD FLIP (ON SCROLL) =================
const cards = document.querySelectorAll('.card');

const cardObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('flip');
    }
  });
}, {
  threshold: 0.3
});

cards.forEach((card, index) => {
  card.style.transitionDelay = `${index * 3}s`;
  cardObserver.observe(card);
});


// ================= ABOUT SECTION ANIMATION =================
const aboutRows = document.querySelectorAll('.about-row');

const aboutObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = "1";
      entry.target.style.transform = "translateY(0)";
    }
  });
}, { threshold: 0.3 });

aboutRows.forEach(row => {
  row.style.opacity = "0";
  row.style.transform = "translateY(50px)";
  row.style.transition = "0.6s ease";
  aboutObserver.observe(row);
});


// ================= FACILITY CARDS ANIMATION =================
const facCards = document.querySelectorAll('.fac-card');

const facObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = "1";
      entry.target.style.transform = "translateY(0)";
    }
  });
}, { threshold: 0.3 });

facCards.forEach(card => {
  card.style.opacity = "0";
  card.style.transform = "translateY(50px)";
  card.style.transition = "0.5s ease";
  facObserver.observe(card);
});


const items = document.querySelectorAll(".facility");

function showItems() {
    const trigger = window.innerHeight * 0.85;

    items.forEach(item => {
        const top = item.getBoundingClientRect().top;

        if (top < trigger) {
            item.querySelector(".image").classList.add("show");
            item.querySelector(".text").classList.add("show");
        }
    });
}

window.addEventListener("scroll", showItems);
window.addEventListener("load", showItems);