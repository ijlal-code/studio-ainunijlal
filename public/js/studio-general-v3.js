(() => {
  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !motion.matches) {
    document.documentElement.classList.add('js-motion');
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('is-visible');
      else if (entry.boundingClientRect.top >= innerHeight * .85) entry.target.classList.remove('is-visible');
    }), { threshold: 0, rootMargin: '0px 0px -15% 0px' });
    reveals.forEach(el => observer.observe(el));
  }
  const mobile = document.querySelector('.mobile-nav');
  if (mobile) mobile.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { mobile.open = false; }));
  const webButtons = [...document.querySelectorAll('[data-web-filter]')];
  const webCards = [...document.querySelectorAll('[data-web-card]')];
  const more = document.getElementById('web-load-more');
  let webCategory = 'all', webLimit = 6;
  function renderWeb() {
    let matched = 0;
    webCards.forEach(card => {
      const matches = webCategory === 'all' || card.dataset.webCard === webCategory;
      if (matches) matched++;
      card.hidden = !matches || matched > webLimit;
    });
    if (more) more.hidden = matched <= webLimit;
  }
  webButtons.forEach(button => button.addEventListener('click', () => {
    webCategory = button.dataset.webFilter; webLimit = 6;
    webButtons.forEach(b => { const on = b === button; b.classList.toggle('active', on); b.setAttribute('aria-pressed', String(on)); });
    renderWeb();
  }));
  if (more) { more.addEventListener('click', () => { webLimit += 6; renderWeb(); }); renderWeb(); }
  const header = document.querySelector('.home-page .site-header');
  const topButton = document.getElementById('back-to-top');
  if (header || topButton) {
    let pending = false;
    const update = () => {
      if (header) header.classList.toggle('is-shrunk', window.scrollY >= 70);
      if (topButton) topButton.hidden = window.scrollY < 500;
      pending = false;
    };
    window.addEventListener('scroll', () => { if (!pending) { pending = true; requestAnimationFrame(update); } }, { passive: true });
    if (topButton) topButton.addEventListener('click', () => window.scrollTo({top: 0, behavior: motion.matches ? 'auto' : 'smooth'}));
    update();
  }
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
