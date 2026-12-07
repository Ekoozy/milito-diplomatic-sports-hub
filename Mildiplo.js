document.addEventListener("DOMContentLoaded", () => {
  const images = document.querySelectorAll(".Sneakers img,.facilities-col img,.events-col img,.span img");
  
  
  

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          // random delay between 100ms – 400ms
          const delay = Math.floor(Math.random() * 300) + 100;

          setTimeout(() => {
            entry.target.classList.add("visible");
          }, delay);

          obs.unobserve(entry.target); // animate once
        }
      });
    },
    { threshold: 0.2 } // trigger when 20% is visible
  );

  images.forEach(img => observer.observe(img));
});
