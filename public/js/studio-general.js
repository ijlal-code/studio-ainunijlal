(() => {
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !motion.matches) {
    document.documentElement.classList.add('js-motion');
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
    }), { threshold: 0.06, rootMargin: '0px 0px -20px 0px' });
    reveals.forEach(el => observer.observe(el));
  }
  const mobile = document.querySelector('.mobile-nav');
  if (mobile) mobile.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { mobile.open = false; }));
  const webButtons = [...document.querySelectorAll('[data-web-filter]')];
  webButtons.forEach(button => button.addEventListener('click', () => {
    webButtons.forEach(b => { const on = b === button; b.classList.toggle('active', on); b.setAttribute('aria-pressed', String(on)); });
    document.querySelectorAll('[data-web-card]').forEach(card => { card.hidden = button.dataset.webFilter !== 'all' && card.dataset.webCard !== button.dataset.webFilter; });
  }));
  const cards = [...document.querySelectorAll('[data-model-card]')];
  let category = 'all', example = 'all';
  function filter() {
    let shown = 0;
    cards.forEach(card => { const visible = (category === 'all' || card.dataset.category === category) && (example === 'all' || card.dataset.example === example); card.hidden = !visible; if (visible) shown++; });
    const count = document.getElementById('model-count'), empty = document.getElementById('model-empty');
    if (count) count.textContent = `${shown} model`;
    if (empty) empty.hidden = shown > 0 || cards.length === 0;
  }
  ['modelCategory', 'modelExample'].forEach(key => {
    const attribute = key === 'modelCategory' ? 'data-model-category' : 'data-model-example';
    const buttons = [...document.querySelectorAll(`[${attribute}]`)];
    buttons.forEach(button => button.addEventListener('click', () => {
      buttons.forEach(b => { const on = b === button; b.classList.toggle('active', on); b.setAttribute('aria-pressed', String(on)); });
      if (key === 'modelCategory') category = button.dataset[key]; else example = button.dataset[key];
      filter();
    }));
  });
  const withProfile=document.getElementById('withProfile'), withoutProfile=document.getElementById('withoutProfile');
  const profileStage=document.querySelector('.stage-col'), profileShell=document.querySelector('.profile-shell');
  function syncProfile(){ if(profileStage && profileShell) profileShell.setAttribute('aria-hidden', String(profileStage.classList.contains('no-profile') || profileStage.classList.contains('is-compact'))); }
  if(withProfile && withoutProfile && profileStage){
    function setProfile(show){ profileStage.classList.toggle('no-profile', !show); withProfile.setAttribute('aria-pressed',String(show)); withoutProfile.setAttribute('aria-pressed',String(!show)); syncProfile(); }
    withProfile.addEventListener('click',()=>setProfile(true)); withoutProfile.addEventListener('click',()=>setProfile(false)); syncProfile();
  }
  const marker = document.querySelector('.sticky-sentinel'), stage = document.querySelector('.stage-col');
  if (marker && stage && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(([entry]) => {
      stage.classList.toggle('is-compact', !entry.isIntersecting && entry.boundingClientRect.top < 0); syncProfile();
    }, { rootMargin: '-12px 0px 0px 0px', threshold: 0 });
    observer.observe(marker);
  }
})();
