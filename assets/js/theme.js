(function(){
  'use strict';

  /* ---------- Mobile navigation ---------- */
  var toggle=document.querySelector('.zk-menu-toggle');
  var panel=document.getElementById('zk-mobile-panel');

  function setMenu(open){
    if(!toggle || !panel) return;
    panel.classList.toggle('is-open',open);
    toggle.setAttribute('aria-expanded',open?'true':'false');
    toggle.setAttribute('aria-label',open?'Close menu':'Open menu');
  }

  if(toggle && panel){
    toggle.addEventListener('click',function(e){
      e.stopPropagation();
      setMenu(toggle.getAttribute('aria-expanded')!=='true');
    });
    document.addEventListener('click',function(e){
      if(panel.classList.contains('is-open') && !panel.contains(e.target) && !toggle.contains(e.target)) setMenu(false);
    });
    panel.addEventListener('click',function(e){
      if(e.target.closest('a')) setMenu(false);
    });
  }

  document.addEventListener('keydown',function(e){
    if(e.key==='Escape' && panel && panel.classList.contains('is-open')){
      setMenu(false);
      if(toggle) toggle.focus();
    }
  });

  /* ---------- Scroll reveal ---------- */
  var revealables=Array.prototype.slice.call(document.querySelectorAll('.zk-reveal'));
  if(!revealables.length) return;

  var reduceMotion=window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(reduceMotion || !('IntersectionObserver' in window)){
    revealables.forEach(function(el){ el.classList.add('is-visible'); });
    return;
  }

  var observer=new IntersectionObserver(function(entries){
    entries.forEach(function(entry){
      if(entry.isIntersecting){
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  },{rootMargin:'0px 0px -8% 0px',threshold:0.08});

  revealables.forEach(function(el,index){
    el.style.transitionDelay=(Math.min(index%4,3)*70)+'ms';
    observer.observe(el);
  });
})();
