/* Subtle entry motion is enabled only when requested by the user's OS. */
(function(){
  if(!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const targets = document.querySelectorAll('.product-card, .bm-feature, .bm-related-card, .bc-series-card');
  if(!targets.length) return;
  const observer = new IntersectionObserver(entries=>{
    for(const entry of entries){
      if(!entry.isIntersecting) continue;
      const el=entry.target;
      observer.unobserve(el);
      el.addEventListener('animationend',()=>el.classList.remove('bm-entrance-active'),{once:true});
      el.classList.add('bm-entrance-active');
    }
  },{rootMargin:'0px 0px -30px 0px',threshold:.12});
  targets.forEach(el=>observer.observe(el));
})();