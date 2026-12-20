'use strict';

/* PAGE LOADER */
window.addEventListener('load', () => {
  setTimeout(() => document.getElementById('pageLoader')?.classList.add('hide'), 400);
});

/* YEAR */
document.getElementById('year').textContent = new Date().getFullYear();

/* SCROLL PROGRESS + NAV SCROLLED */
const progress = document.getElementById('scrollProgress');
const nav = document.getElementById('nav');
const backTop = document.getElementById('backTop');
window.addEventListener('scroll', () => {
  const scrolled = window.scrollY;
  const height = document.documentElement.scrollHeight - window.innerHeight;
  if(progress) progress.style.width = (scrolled/height*100) + '%';
  nav?.classList.toggle('scrolled', scrolled > 40);
  backTop?.classList.toggle('show', scrolled > 500);
});

/* CURSOR GLOW */
const glow = document.getElementById('cursorGlow');
if(glow){
  window.addEventListener('mousemove', e => {
    glow.style.opacity = '1';
    glow.style.left = e.clientX + 'px';
    glow.style.top = e.clientY + 'px';
  });
}

/* MOBILE MENU */
const burger = document.getElementById('burger');
const menu = document.getElementById('menu');
const backdrop = document.getElementById('menuBackdrop');
function closeMenu(){
  burger?.classList.remove('open');
  menu?.classList.remove('open');
  backdrop?.classList.remove('show');
}
burger?.addEventListener('click', () => {
  burger.classList.toggle('open');
  menu.classList.toggle('open');
  backdrop.classList.toggle('show');
});
backdrop?.addEventListener('click', closeMenu);
menu?.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));

/* ACTIVE NAV LINK */
const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.menu a');
const ioNav = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(e.isIntersecting){
      const id = e.target.id;
      navLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#'+id));
    }
  });
}, {rootMargin: '-40% 0px -55% 0px'});
sections.forEach(s => ioNav.observe(s));

/* REVEAL ON SCROLL */
const ioReveal = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(e.isIntersecting){ e.target.classList.add('in'); ioReveal.unobserve(e.target); }
  });
}, {threshold: 0.1});
document.querySelectorAll('.reveal').forEach(el => ioReveal.observe(el));

/* TILT CARDS */
document.querySelectorAll('.tilt-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    const px = (e.clientX - r.left)/r.width - .5;
    const py = (e.clientY - r.top)/r.height - .5;
    card.style.transform = `perspective(900px) rotateY(${px*8}deg) rotateX(${-py*8}deg) translateY(-6px)`;
  });
  card.addEventListener('mouseleave', () => { card.style.transform = ''; });
});

/* COUNTER ANIMATION */
const counters = document.querySelectorAll('[data-count]');
const ioCount = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(!e.isIntersecting) return;
    const el = e.target;
    const target = +el.dataset.count;
    const dur = 1800;
    const start = performance.now();
    function tick(now){
      const p = Math.min((now-start)/dur, 1);
      const eased = 1 - Math.pow(1-p, 3);
      el.textContent = Math.floor(target*eased).toLocaleString('en-IN');
      if(p<1) requestAnimationFrame(tick);
      else el.textContent = target.toLocaleString('en-IN');
    }
    requestAnimationFrame(tick);
    ioCount.unobserve(el);
  });
}, {threshold: 0.5});
counters.forEach(el => ioCount.observe(el));

/* TYPED LINE */
const typedEl = document.getElementById('typed');
if(typedEl){
  const phrases = [
    'Robotics for Class 1–12',
    'BTech Final Year Projects',
    'STEM Lab Setup in Schools',
    'IoT Kits & Mentorship',
    'AI & Computer Vision Basics'
  ];
  let pi=0, ci=0, deleting=false;
  const cur = typedEl.querySelector('.cur');
  function type(){
    const text = phrases[pi];
    if(!deleting){
      ci++;
      typedEl.textContent = text.slice(0,ci);
      typedEl.appendChild(cur);
      if(ci === text.length){ deleting = true; return setTimeout(type, 1600); }
      setTimeout(type, 70);
    } else {
      ci--;
      typedEl.textContent = text.slice(0,ci);
      typedEl.appendChild(cur);
      if(ci === 0){ deleting = false; pi = (pi+1)%phrases.length; return setTimeout(type, 300); }
      setTimeout(type, 35);
    }
  }
  type();
}

/* FAQ ACCORDION */
document.querySelectorAll('.faq-q').forEach(btn => {
  btn.addEventListener('click', () => btn.parentElement.classList.toggle('open'));
});

/* BACK TO TOP */
backTop?.addEventListener('click', () => window.scrollTo({top:0,behavior:'smooth'}));

/* BUTTON RIPPLE */
document.querySelectorAll('.btn').forEach(btn => {
  btn.addEventListener('click', e => {
    const r = btn.getBoundingClientRect();
    const ripple = document.createElement('span');
    ripple.className = 'ripple';
    const size = Math.max(r.width,r.height);
    ripple.style.width = ripple.style.height = size+'px';
    ripple.style.left = (e.clientX-r.left-size/2)+'px';
    ripple.style.top = (e.clientY-r.top-size/2)+'px';
    btn.appendChild(ripple);
    setTimeout(() => ripple.remove(), 600);
  });
});

/* ENQUIRY FORM SUBMIT */
const form = document.getElementById('enquiryForm');
const submitBtn = document.getElementById('submitBtn');
form?.addEventListener('submit', async e => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(form));
  if(!data.name || !data.phone || !data.email || !data.program){
    toast('Please fill all required fields', 'error'); return;
  }
  submitBtn.classList.add('loading');
  try{
    const res = await fetch('api/submit-enquiry.php', {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify(data)
    });
    const out = await res.json();
    if(out.success){
      toast('Enquiry submitted! We will contact you soon.', 'success');
      form.reset();
    } else {
      toast(out.message || 'Something went wrong', 'error');
    }
  } catch(err){
    toast('Network error. Please try again.', 'error');
  } finally {
    submitBtn.classList.remove('loading');
  }
});

/* TOAST */
window.toast = function(msg, type='info'){
  const wrap = document.getElementById('toastWrap');
  const icons = {success:'✓', error:'✕', info:'i'};
  const div = document.createElement('div');
  div.className = 'toast ' + type;
  div.innerHTML = `<div class="t-icon">${icons[type]||'i'}</div><div>${msg}</div>`;
  wrap.appendChild(div);
  setTimeout(() => { div.classList.add('removing'); setTimeout(()=>div.remove(), 300); }, 4000);
};