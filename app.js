'use strict';

/* ============ API ENDPOINT ============ */
const API = 'api.php';

/* ============ LOADER ============ */
window.addEventListener('load', () => {
  setTimeout(() => document.getElementById('pageLoader')?.classList.add('hide'), 400);
});

document.getElementById('year').textContent = new Date().getFullYear();

/* ============ SCROLL PROGRESS + NAV ============ */
const progress = document.getElementById('scrollProgress');
const nav = document.getElementById('nav');
const backTop = document.getElementById('backTop');
window.addEventListener('scroll', () => {
  const sc = window.scrollY;
  const h = document.documentElement.scrollHeight - window.innerHeight;
  if(progress) progress.style.width = (sc/h*100) + '%';
  nav?.classList.toggle('scrolled', sc > 40);
  backTop?.classList.toggle('show', sc > 500);
});

/* ============ CURSOR GLOW ============ */
const glow = document.getElementById('cursorGlow');
if(glow){
  window.addEventListener('mousemove', e => {
    glow.style.opacity = '1';
    glow.style.left = e.clientX + 'px';
    glow.style.top = e.clientY + 'px';
  });
}

/* ============ MOBILE MENU ============ */
const burger = document.getElementById('burger');
const menu = document.getElementById('menu');
const backdrop = document.getElementById('menuBackdrop');
const closeMenu = () => {
  burger?.classList.remove('open');
  menu?.classList.remove('open');
  backdrop?.classList.remove('show');
};
burger?.addEventListener('click', () => {
  burger.classList.toggle('open');
  menu.classList.toggle('open');
  backdrop.classList.toggle('show');
});
backdrop?.addEventListener('click', closeMenu);
menu?.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));

/* ============ ACTIVE NAV ============ */
const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.menu a');
const ioNav = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(e.isIntersecting){
      const id = e.target.id;
      navLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#'+id));
    }
  });
}, {rootMargin:'-40% 0px -55% 0px'});
sections.forEach(s => ioNav.observe(s));

/* ============ REVEAL ============ */
const ioReveal = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(e.isIntersecting){ e.target.classList.add('in'); ioReveal.unobserve(e.target); }
  });
}, {threshold:0.1});
document.querySelectorAll('.reveal').forEach(el => ioReveal.observe(el));

/* ============ TILT ============ */
document.querySelectorAll('.tilt-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const r = card.getBoundingClientRect();
    const px = (e.clientX-r.left)/r.width - .5;
    const py = (e.clientY-r.top)/r.height - .5;
    card.style.transform = `perspective(900px) rotateY(${px*8}deg) rotateX(${-py*8}deg) translateY(-6px)`;
  });
  card.addEventListener('mouseleave', () => card.style.transform = '');
});

/* ============ COUNTERS ============ */
const ioCount = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(!e.isIntersecting) return;
    const el = e.target;
    const target = +el.dataset.count;
    const start = performance.now();
    const dur = 1800;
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
}, {threshold:0.5});
document.querySelectorAll('[data-count]').forEach(el => ioCount.observe(el));

/* ============ TYPED ============ */
const typedEl = document.getElementById('typed');
if(typedEl){
  const phrases = ['Robotics for Class 1–12','BTech Final Year Projects','STEM Lab Setup in Schools','IoT Kits & Mentorship','AI & Computer Vision Basics'];
  let pi=0, ci=0, deleting=false;
  const cur = typedEl.querySelector('.cur');
  function type(){
    const text = phrases[pi];
    if(!deleting){
      ci++; typedEl.textContent = text.slice(0,ci); typedEl.appendChild(cur);
      if(ci === text.length){ deleting = true; return setTimeout(type, 1600); }
      setTimeout(type, 70);
   
