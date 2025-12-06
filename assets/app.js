(function(){
  function isLocalHref(href){
    try{ const u = new URL(href, location.href); return u.origin === location.origin; }catch(e){ return false; }
  }

  document.addEventListener('DOMContentLoaded', function(){
    // mark page enter
    document.body.classList.remove('page-exit');
    document.body.classList.add('page-enter');
    // store last clicked submit/button so we can preserve its name/value when programmatically submitting
    let lastClickedSubmit = null;

    document.addEventListener('click', function(e){
      // capture clicks on submit buttons so we can include them later
      const submitBtn = e.target.closest && e.target.closest('button[type="submit"], input[type="submit"]');
      if(submitBtn && submitBtn.form){
        lastClickedSubmit = { name: submitBtn.name || null, value: submitBtn.value || null };
      }

      // intercept clicks on links to animate exit before navigating
      const a = e.target.closest && e.target.closest('a');
      if(!a) return;
      const href = a.getAttribute('href');
      if(!href) return;
      // ignore anchors, javascript pseudo-links, downloads, targets
      if(href.startsWith('#') || href.startsWith('javascript:') || a.target === '_blank' || a.hasAttribute('download')) return;

      // only intercept local links (same origin)
      if(!isLocalHref(href)) return;

      // allow ctrl/cmd clicks to open new tab
      if(e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;

      e.preventDefault();
      // animate out
      document.body.classList.remove('page-enter');
      document.body.classList.add('page-exit');

      // navigate after animation (safe fallback)
      setTimeout(function(){ window.location.href = new URL(href, location.href).href; }, 300);
    }, true);

    // intercept form submits (for POST forms) to animate out first
    document.addEventListener('submit', function(e){
      const form = e.target;
      if(!form) return;
      // allow forms that opt-out
      if(form.dataset.noTransition === '1') return;

      e.preventDefault();
      document.body.classList.remove('page-enter');
      document.body.classList.add('page-exit');

      // if a submit button was clicked, add a hidden input to preserve its name/value
      if(lastClickedSubmit && lastClickedSubmit.name){
        // remove existing hidden input with same name if present
        const existing = form.querySelector('input[type="hidden"][name="'+CSS.escape(lastClickedSubmit.name)+'"]');
        if(existing) existing.remove();
        const hid = document.createElement('input');
        hid.type = 'hidden'; hid.name = lastClickedSubmit.name; hid.value = lastClickedSubmit.value || '';
        form.appendChild(hid);
      }

      // small delay then submit
      setTimeout(function(){
        lastClickedSubmit = null; // reset
        form.submit();
      }, 300);
    }, true);
  });
})();
