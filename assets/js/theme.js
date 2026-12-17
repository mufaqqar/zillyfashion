(function(){
  'use strict';
  var toggle=document.querySelector('.mp-menu-toggle');
  var panel=document.querySelector('.mp-mobile-panel');
  if(toggle && panel){
    toggle.addEventListener('click',function(){
      var open=panel.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded',open?'true':'false');
      toggle.setAttribute('aria-label',open?'Close menu':'Open menu');
      toggle.textContent=open?'×':'☰';
    });
  }
  document.addEventListener('keydown',function(e){
    if(e.key==='Escape' && panel && panel.classList.contains('is-open')){
      panel.classList.remove('is-open');
      if(toggle){toggle.setAttribute('aria-expanded','false');toggle.textContent='☰';}
    }
  });
})();