// --- GESTION DU SCROLL ---
window.onscroll = function () { scrollFunction() };

function scrollFunction() {
  // On détecte si on est sur la page d'accueil ou une autre page (comme la boutique)
  const estAccueil = document.querySelector('.accueil') !== null;
  // Si c'est l'accueil, on garde ton seuil de 1160px, sinon (boutique) un seuil plus court de 50px suffit
  const seuilScroll = estAccueil ? 160 : 50;

  if (document.body.scrollTop > seuilScroll || document.documentElement.scrollTop > seuilScroll) {
    document.getElementById("wrapper").style.top = "-50px";
  } else {
    document.getElementById("wrapper").style.top = "0";
  }
}


const languageSelector = document.getElementById('language-selector');

// Fonction isolée pour traduire tous les éléments de la page
function traduirePage(langue) {
  document.querySelectorAll('[data-fr]').forEach(element => {
    if (element.dataset[langue]) {
      if (element.tagName === 'INPUT') {
        element.value = element.dataset[langue];
      } else {
        element.textContent = element.dataset[langue];
      }
    }

  });
}

if (languageSelector) {
  // Écoute le changement manuel du sélecteur
  languageSelector.addEventListener('change', (event) => {
    const selectedLanguage = event.target.value;
    localStorage.setItem('site-langue', selectedLanguage); // On mémorise le choix du client
    traduirePage(selectedLanguage);
  });

  // MAGIE : Au chargement de la page, on vérifie si l'utilisateur avait choisi "EN" sur la page précédente
  const langueEnregistree = localStorage.getItem('site-langue') || 'fr';
  languageSelector.value = langueEnregistree;
  traduirePage(langueEnregistree);
}

// On sélectionne TOUS les conteneurs de carrousel de la page
const carousels = document.querySelectorAll('.carousel-container');

carousels.forEach(carousel => {
  // Pour CHAQUE carrousel, on trouve sa piste et ses boutons spécifiques
  const track = carousel.querySelector('.carousel-track');
  const nextBtn = carousel.querySelector('.carousel-btn.next');
  const prevBtn = carousel.querySelector('.carousel-btn.prev');

  // Sécurité : on vérifie que les boutons existent bien dans ce carrousel
  if (nextBtn && prevBtn && track) {
    nextBtn.addEventListener('click', () => {
      track.scrollBy({ left: track.clientWidth, behavior: 'smooth' });
    });

    prevBtn.addEventListener('click', () => {
      track.scrollBy({ left: -track.clientWidth, behavior: 'smooth' });
    });
  }
});

document.addEventListener("DOMContentLoaded", () => {
  const track = document.getElementById("carrouselTrack");
  const dotsContainer = document.getElementById("carrouselDots");
  const prevBtn = document.querySelector(".carrousel-btn.prev");
  const nextBtn = document.querySelector(".carrousel-btn.next");

  if (!track) return;

  const slides = Array.from(track.children);
  let currentIndex = 0;

  // Création des points de pagination
  slides.forEach((_, index) => {
    const dot = document.createElement("button");
    dot.type = "button";
    dot.classList.add("carrousel-dot");
    dot.setAttribute("aria-label", `Diapositive ${index + 1}`);
    if (index === 0) dot.classList.add("active");
    dot.addEventListener("click", () => goToSlide(index));
    dotsContainer.appendChild(dot);
  });

  const dots = Array.from(dotsContainer.children);

  function goToSlide(index) {
    currentIndex = (index + slides.length) % slides.length;
    track.style.transform = `translateX(-${currentIndex * 100}%)`;
    dots.forEach((dot, i) => dot.classList.toggle("active", i === currentIndex));
  }

  prevBtn.addEventListener("click", () => goToSlide(currentIndex - 1));
  nextBtn.addEventListener("click", () => goToSlide(currentIndex + 1));

  // Support du glissement tactile (swipe) sur mobile
  let startX = 0;
  track.addEventListener("touchstart", (e) => {
    startX = e.touches[0].clientX;
  }, { passive: true });

  track.addEventListener("touchend", (e) => {
    const diff = startX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 40) {
      diff > 0 ? goToSlide(currentIndex + 1) : goToSlide(currentIndex - 1);
    }
  });
});





