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

  /* ---------- Product gallery thumbnail carousel ---------- */
  function initThumbCarousel(){
    var gallery=document.querySelector('.woocommerce-product-gallery');
    if(!gallery || gallery.querySelector('.zk-thumb-carousel')) return true;
    var thumbs=gallery.querySelector('.flex-control-thumbs');
    if(!thumbs || thumbs.children.length<2) return false;

    var wrap=document.createElement('div');
    wrap.className='zk-thumb-carousel';
    thumbs.parentNode.insertBefore(wrap,thumbs);
    wrap.appendChild(thumbs);

    var arrow='<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12h15M13 6l6 6-6 6"/></svg>';
    var prev=document.createElement('button');
    prev.type='button';
    prev.className='zk-thumb-nav zk-thumb-nav--prev';
    prev.setAttribute('aria-label','Previous images');
    prev.innerHTML=arrow;
    var next=document.createElement('button');
    next.type='button';
    next.className='zk-thumb-nav zk-thumb-nav--next';
    next.setAttribute('aria-label','Next images');
    next.innerHTML=arrow;
    wrap.insertBefore(prev,thumbs);
    wrap.appendChild(next);

    function step(){
      var li=thumbs.querySelector('li');
      return li ? li.getBoundingClientRect().width+10 : 98;
    }
    function update(){
      var max=thumbs.scrollWidth-thumbs.clientWidth;
      prev.disabled=thumbs.scrollLeft<=2;
      next.disabled=thumbs.scrollLeft>=max-2;
    }
    prev.addEventListener('click',function(){ thumbs.scrollBy({left:-step()*2,behavior:'smooth'}); });
    next.addEventListener('click',function(){ thumbs.scrollBy({left:step()*2,behavior:'smooth'}); });
    thumbs.addEventListener('scroll',update,{passive:true});
    window.addEventListener('resize',update);
    update();
    return true;
  }

  function bootThumbCarousel(attempt){
    if(initThumbCarousel()) return;
    if(attempt<12) setTimeout(function(){ bootThumbCarousel(attempt+1); },150);
  }
  if(document.readyState==='loading'){
    document.addEventListener('DOMContentLoaded',function(){ bootThumbCarousel(0); });
  }else{
    bootThumbCarousel(0);
  }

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
