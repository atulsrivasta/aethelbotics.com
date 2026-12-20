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
    } else {
      ci--; typedEl.textContent = text.slice(0,ci); typedEl.appendChild(cur);
      if(ci === 0){ deleting = false; pi = (pi+1)%phrases.length; return setTimeout(type, 300); }
      setTimeout(type, 35);
    }
  }
  type();
}

/* ============ FAQ ============ */
document.querySelectorAll('.faq-q').forEach(b => b.addEventListener('click', () => b.parentElement.classList.toggle('open')));

/* ============ BACK TO TOP ============ */
backTop?.addEventListener('click', () => window.scrollTo({top:0,behavior:'smooth'}));

/* ============ RIPPLE ============ */
document.querySelectorAll('.btn').forEach(btn => {
  btn.addEventListener('click', e => {
    const r = btn.getBoundingClientRect();
    const rip = document.createElement('span');
    rip.className = 'ripple';
    const size = Math.max(r.width, r.height);
    rip.style.width = rip.style.height = size+'px';
    rip.style.left = (e.clientX-r.left-size/2)+'px';
    rip.style.top = (e.clientY-r.top-size/2)+'px';
    btn.appendChild(rip);
    setTimeout(() => rip.remove(), 600);
  });
});

/* ============ HERO CANVAS ============ */
(function(){
  const canvas = document.getElementById('heroCanvas');
  if(!canvas) return;
  const ctx = canvas.getContext('2d');
  let w, h, particles = [];
  function resize(){ w = canvas.width = canvas.offsetWidth; h = canvas.height = canvas.offsetHeight; }
  function init(){
    particles = [];
    const count = Math.min(70, Math.floor(w*h/20000));
    for(let i=0;i<count;i++) particles.push({x:Math.random()*w,y:Math.random()*h,vx:(Math.random()-.5)*.6,vy:(Math.random()-.5)*.6,r:Math.random()*2+1});
  }
  function draw(){
    ctx.clearRect(0,0,w,h);
    for(let i=0;i<particles.length;i++){
      const p = particles[i];
      p.x += p.vx; p.y += p.vy;
      if(p.x<0||p.x>w) p.vx*=-1;
      if(p.y<0||p.y>h) p.vy*=-1;
      ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2); ctx.fillStyle='rgba(0,229,255,.7)'; ctx.fill();
      for(let j=i+1;j<particles.length;j++){
        const q = particles[j];
        const d = Math.hypot(p.x-q.x, p.y-q.y);
        if(d<120){ ctx.beginPath(); ctx.moveTo(p.x,p.y); ctx.lineTo(q.x,q.y); ctx.strokeStyle=`rgba(168,85,247,${.18*(1-d/120)})`; ctx.stroke(); }
      }
    }
    requestAnimationFrame(draw);
  }
  resize(); init(); draw();
  window.addEventListener('resize', () => { resize(); init(); });
})();

/* ============ TOAST ============ */
window.toast = function(msg, type='info'){
  const wrap = document.getElementById('toastWrap');
  const icons = {success:'✓', error:'✕', info:'i'};
  const div = document.createElement('div');
  div.className = 'toast ' + type;
  div.innerHTML = `<div class="t-icon">${icons[type]||'i'}</div><div>${msg}</div>`;
  wrap.appendChild(div);
  setTimeout(() => { div.classList.add('removing'); setTimeout(()=>div.remove(), 300); }, 4000);
};

/* ============ ENQUIRY FORM → api.php ============ */
const enquiryForm = document.getElementById('enquiryForm');
const submitBtn = document.getElementById('submitBtn');
enquiryForm?.addEventListener('submit', async e => {
  e.preventDefault();
  const data = {
    name: document.getElementById('fName').value.trim(),
    phone: document.getElementById('fPhone').value.trim(),
    email: document.getElementById('fEmail').value.trim(),
    program: document.getElementById('fProg').value,
    message: document.getElementById('fMsg').value.trim()
  };
  if(!data.name || !data.phone || !data.email || !data.program){
    return toast('Please fill all required fields', 'error');
  }
  submitBtn.classList.add('loading');
  try{
    const res = await fetch(API + '?action=submit', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify(data)
    });
    const out = await res.json();
    if(out.success){
      toast('Enquiry submitted! We will contact you soon.', 'success');
      enquiryForm.reset();
    } else {
      toast(out.message || 'Something went wrong', 'error');
    }
  } catch(err){
    toast('Network error. Try again.', 'error');
  } finally {
    submitBtn.classList.remove('loading');
  }
});

/* ============ CHATBOT ============ */
(function(){
  const fab = document.getElementById('chatFab');
  const win = document.getElementById('chatWindow');
  const close = document.getElementById('chatClose');
  const body = document.getElementById('chatBody');
  const input = document.getElementById('chatInput');
  const sendBtn = document.getElementById('chatSend');
  const quick = document.getElementById('chatQuick');
  if(!fab) return;

  const replies = [
    {k:['price','kit','cost','rate','kitna'], a:'ESP32 aur Arduino kits available hain! Exact price ke liye contact form bharo. Free shipping poore India me. 🚚'},
    {k:['demo','free','trial'], a:'Free demo ke liye Contact section me form bharo — hum 24 hours me call karenge. 📞'},
    {k:['stem','lab','school'], a:'STEM Lab Basic ₹1.5 Lakh, Premium ₹2 Lakh (3D printer + 2-year curriculum).'},
    {k:['project','final','btech','bca','mca','year'], a:'Final year projects me code, circuit, live explanation, report, PPT & viva prep sab included. 🎓'},
    {k:['class','student'], a:'Class 1–5 (Junior), 6–8 (Foundation), 9–12 (Advanced IoT).'},
    {k:['contact','call','phone'], a:'Call: +91 99999 99999 | Email: hello@aethelbotics.com'},
    {k:['hello','hi','hey'], a:'Namaste! 🙏 Kits, courses ya STEM Lab — kya jaanna hai?'}
  ];
  function addMsg(text, who='bot'){
    const div = document.createElement('div');
    div.className = 'msg ' + who;
    div.textContent = text;
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
  }
  function showTyping(){
    const div = document.createElement('div');
    div.className = 'msg bot typing';
    div.innerHTML = '<span class="dot"></span><span class="dot"></span><span class="dot"></span>';
    body.appendChild(div); body.scrollTop = body.scrollHeight;
    return div;
  }
  function reply(text){
    const t = text.toLowerCase();
    let found = replies.find(r => r.k.some(k => t.includes(k))) || {a:'Contact form bharo ya +91 99999 99999 par call karein. 😊'};
    const typ = showTyping();
    setTimeout(() => { typ.remove(); addMsg(found.a, 'bot'); }, 800);
  }
  fab.addEventListener('click', () => {
    win.classList.toggle('open');
    fab.querySelector('.notif')?.remove();
    if(win.classList.contains('open') && body.children.length === 0){
      setTimeout(() => addMsg('Namaste! 🙏 Main Aethel Assistant hoon. Kya jaanna hai?', 'bot'), 300);
    }
  });
  close.addEventListener('click', () => win.classList.remove('open'));
  function send(text){
    const msg = (text ?? input.value).trim();
    if(!msg) return;
    addMsg(msg, 'user'); input.value = ''; reply(msg);
  }
  sendBtn.addEventListener('click', () => send());
  input.addEventListener('keydown', e => { if(e.key === 'Enter') send(); });
  quick.querySelectorAll('button').forEach(b => b.addEventListener('click', () => send(b.dataset.q)));
})();

/* ============ ADMIN SYSTEM → api.php ============ */
(function(){
  const adminBtn = document.getElementById('adminBtn');
  const adminBadge = document.getElementById('adminBadge');
  const loginModal = document.getElementById('loginModal');
  const loginClose = document.getElementById('loginClose');
  const loginForm = document.getElementById('loginForm');
  const loginBtn = document.getElementById('loginBtn');
  const loginAttempts = document.getElementById('loginAttempts');
  const dashboard = document.getElementById('adminDashboard');
  const dashClose = document.getElementById('dashClose');
  const logoutBtn = document.getElementById('logoutBtn');
  const exportBtn = document.getElementById('exportBtn');
  const tbody = document.getElementById('enquiryTableBody');
  const empty = document.getElementById('adminEmpty');
  const search = document.getElementById('searchInput');
  const filter = document.getElementById('filterStatus');

  let enquiries = [];
  let isAuthed = false;
  let attempts = 0;

  async function checkAuth(){
    try{
      const r = await fetch(API + '?action=get-enquiries', {credentials:'include'});
      const out = await r.json();
      if(out.success){ isAuthed = true; enquiries = out.data; render(); }
    }catch(e){}
  }
  checkAuth();

  adminBtn?.addEventListener('click', () => {
    if(isAuthed){ dashboard.classList.add('open'); loadEnquiries(); }
    else loginModal.classList.add('open');
  });
  loginClose?.addEventListener('click', () => loginModal.classList.remove('open'));
  loginModal?.addEventListener('click', e => { if(e.target === loginModal) loginModal.classList.remove('open'); });

  loginForm?.addEventListener('submit', async e => {
    e.preventDefault();
    const username = document.getElementById('loginUser').value.trim();
    const password = document.getElementById('loginPass').value;
    if(!username || !password) return;
    if(attempts >= 5){ loginAttempts.textContent = 'Too many attempts'; return; }
    loginBtn.classList.add('loading');
    try{
      const r = await fetch(API + '?action=login', {
        method:'POST', headers:{'Content-Type':'application/json'},
        credentials:'include',
        body: JSON.stringify({username, password})
      });
      const out = await r.json();
      if(out.success){
        isAuthed = true;
        loginModal.classList.remove('open');
        dashboard.classList.add('open');
        loadEnquiries();
      } else {
        attempts++;
        loginAttempts.textContent = `Invalid credentials (${attempts}/5)`;
      }
    }catch(err){ loginAttempts.textContent = 'Server error'; }
    finally { loginBtn.classList.remove('loading'); }
  });

  dashClose?.addEventListener('click', () => dashboard.classList.remove('open'));
  logoutBtn?.addEventListener('click', async () => {
    await fetch(API + '?action=logout', {credentials:'include'});
    isAuthed = false; dashboard.classList.remove('open'); toast('Logged out', 'info');
  });

  async function loadEnquiries(){
    try{
      const r = await fetch(API + '?action=get-enquiries', {credentials:'include'});
      const out = await r.json();
      if(out.success){ enquiries = out.data; render(); }
    }catch(e){ toast('Load failed', 'error'); }
  }

  function render(){
    const q = (search?.value || '').toLowerCase();
    const st = filter?.value || 'all';
    const filtered = enquiries.filter(x => {
      const matchQ = !q || (x.name+' '+x.phone+' '+x.email+' '+x.program).toLowerCase().includes(q);
      const matchS = st === 'all' || x.status === st;
      return matchQ && matchS;
    });
    document.getElementById('statTotal').textContent = enquiries.length;
    document.getElementById('statNew').textContent = enquiries.filter(x=>x.status==='new').length;
    document.getElementById('statContacted').textContent = enquiries.filter(x=>x.status==='contacted').length;
    document.getElementById('statClosed').textContent = enquiries.filter(x=>x.status==='closed').length;
    const newCount = enquiries.filter(x=>x.status==='new').length;
    adminBadge.textContent = newCount;
    adminBadge.classList.toggle('hidden', newCount === 0);

    tbody.innerHTML = '';
    if(filtered.length === 0){ empty.classList.add('show'); return; }
    empty.classList.remove('show');

    filtered.forEach((x, i) => {
      const tr = document.createElement('tr');
      tr.style.animationDelay = (i*0.03) + 's';
      tr.innerHTML = `
        <td class="col-idx">${i+1}</td>
        <td class="col-name"><b>${esc(x.name)}</b></td>
        <td class="col-contact"><a href="tel:${esc(x.phone)}">${esc(x.phone)}</a><br><a href="mailto:${esc(x.email)}">${esc(x.email)}</a></td>
        <td class="col-prog">${esc(x.program)}</td>
        <td class="col-msg">${esc(x.message||'—')}</td>
        <td><span class="status-pill status-${x.status}">${x.status}</span></td>
        <td class="col-date">${new Date(x.created_at).toLocaleDateString('en-IN')}</td>
        <td><div class="row-actions">
          <button class="row-action act-contact" data-id="${x.id}" data-act="contacted" title="Contacted">✓</button>
          <button class="row-action act-close" data-id="${x.id}" data-act="closed" title="Closed">✓✓</button>
          <button class="row-action act-del" data-id="${x.id}" data-act="delete" title="Delete">✕</button>
        </div></td>`;
      tbody.appendChild(tr);
    });
    tbody.querySelectorAll('.row-action').forEach(b => b.addEventListener('click', handleAction));
  }

  async function handleAction(e){
    const id = e.currentTarget.dataset.id;
    const act = e.currentTarget.dataset.act;
    if(act === 'delete' && !confirm('Delete this enquiry?')) return;
    try{
      const url = act === 'delete' ? API+'?action=delete' : API+'?action=update-status';
      const body = act === 'delete' ? {id} : {id, status:act};
      const r = await fetch(url, {method:'POST',headers:{'Content-Type':'application/json'},credentials:'include',body:JSON.stringify(body)});
      const out = await r.json();
      if(out.success){ loadEnquiries(); toast('Updated', 'success'); }
    }catch(e){ toast('Failed', 'error'); }
  }

  search?.addEventListener('input', render);
  filter?.addEventListener('change', render);

  exportBtn?.addEventListener('click', () => {
    const rows = [['Name','Phone','Email','Program','Message','Status','Date']];
    enquiries.forEach(x => rows.push([x.name,x.phone,x.email,x.program,x.message||'',x.status,new Date(x.created_at).toLocaleString('en-IN')]));
    const csv = rows.map(r => r.map(c => `"${String(c).replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob([csv], {type:'text/csv'});
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'enquiries-' + Date.now() + '.csv';
    a.click();
  });

  function esc(s){ return String(s||'').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
})();
