(function(){
  document.addEventListener('DOMContentLoaded', function(){
    var btn = document.querySelector('.mobile-toggle');
    var nav = document.querySelector('.site-nav ul');
    if(btn && nav){
      btn.addEventListener('click', function(){
        var expanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', (!expanded).toString());
        nav.style.display = expanded ? 'none' : 'flex';
      });
    }

   
    var forms = document.querySelectorAll('.orge-contact-form');
    forms.forEach(function(form){
      form.addEventListener('submit', function(e){
        e.preventDefault();
        var data = new FormData(form);
        data.append('action','orge_contact');
        data.append('nonce', orgeData.nonce);
        fetch(orgeData.ajaxUrl, {
          method:'POST',
          credentials:'same-origin',
          body: data
        }).then(function(r){ return r.json(); }).then(function(json){
          if(json.success){
            form.querySelector('.form-result').innerText = json.data.message;
            form.reset();
          } else {
            form.querySelector('.form-result').innerText = json.data.message || 'Error';
          }
        });
      });
    });

    
    var slider = document.querySelector('.slider');
    var slides = slider ? slider.querySelector('.slides') : null;
    var images = slides ? slides.querySelectorAll('img') : [];
    var prevBtn = slider ? slider.querySelector('.slider-btn.prev') : null;
    var nextBtn = slider ? slider.querySelector('.slider-btn.next') : null;
    var currentIndex = 0;

    function showSlide(idx){
      if(!slides) return;
      currentIndex = (idx + images.length) % images.length;
      slides.style.transform = 'translateX(' + (-currentIndex * 100) + '%)';
    }

    if(prevBtn && nextBtn && images.length){
      prevBtn.addEventListener('click', function(){ showSlide(currentIndex - 1); });
      nextBtn.addEventListener('click', function(){ showSlide(currentIndex + 1); });
      showSlide(0);
    }
  });
})();
