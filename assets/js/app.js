// KTS Crackers - basic interactivity
(function(){
  const flash = document.querySelector('[data-flash]');
  if (flash) {
    setTimeout(() => flash.remove(), 4000);
  }

  // Bubble generator for aquarium feel
  function generateBubbles() {
    const container = document.querySelector('.bubbles');
    if (!container) return;
    for (let i = 0; i < 20; i++) {
      const s = document.createElement('span');
      s.style.left = Math.random() * 100 + 'vw';
      s.style.width = s.style.height = Math.random() * 8 + 4 + 'px';
      s.style.animationDelay = (Math.random() * 10) + 's';
      s.style.animationDuration = (10 + Math.random() * 10) + 's';
      container.appendChild(s);
    }
  }
  generateBubbles();
})();
