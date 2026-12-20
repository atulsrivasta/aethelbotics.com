'use strict';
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
  const togglePwd = document.getElementById('togglePwd');
  const loginPass = document.getElementById('loginPass');

  let enquiries = [];
  let isAuthed = false;
  let attempts = 0;

  /* AUTH CHECK on load */
  async function checkAuth(){
    try{
      const r = await fetch('api/get-enquiries.php', {credentials:'include'});
      if(r.ok){
        const data = await r.json();
        if(data.success){ isAuthed = true; enquiries = data.data; render(); return; }
      }
    }catch(e){}
    isAuthed = false;
  }
  checkAuth();

  adminBtn?.addEventListener('click', () => {
    if(isAuthed){ dashboard.classList.add('open'); loadEnquiries(); }
    else loginModal.classList.add('open');
  });
  loginClose?.addEventListener('click', () => loginModal.classList.remove('open'));
  loginModal?.addEventListener('click', e => { if(e.target === loginModal) loginModal.classList.remove('open'); });

  togglePwd?.addEventListener('click', () => {
    const isPwd = loginPass.type === 'password';
    loginPass.type = isPwd ? 'text' : 'password';
    togglePwd.innerHTML = `<svg class="icon"><use href="#${isPwd?'i-eye-off':'i-eye'}"></use></svg>`;
  });

  loginForm?.addEventListener('submit', async e => {
    e.preventDefault();
    const username = document.getElementById('loginUser').value.trim();
    const password = loginPass.value;
    if(!username || !password) return;
    if(attempts >= 5){ loginAttempts.textContent = 'Too many attempts. Try again later.'; return; }
    loginBtn.classList.add('loading');
    try{
      const r = await fetch('api/admin-login.php', {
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
    }catch(err){
      loginAttempts.textContent = 'Server error';
    } finally {
      loginBtn.classList.remove('loading');
    }
  });

  dashClose?.addEventListener('click', () => dashboard.classList.remove('open'));
  logoutBtn?.addEventListener('click', async () => {
    await fetch('api/admin-login.php?action=logout', {credentials:'include'});
    isAuthed = false;
    dashboard.classList.remove('open');
    toast('Logged out', 'info');
  });

  async function loadEnquiries(){
    try{
      const r = await fetch('api/get-enquiries.php', {credentials:'include'});
      const out = await r.json();
      if(out.success){ enquiries = out.data; render(); }
    }catch(e){ toast('Failed to load', 'error'); }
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
    adminBadge.textContent = enquiries.filter(x=>x.status==='new').length;
    adminBadge.classList.toggle('hidden', enquiries.filter(x=>x.status==='new').length === 0);

    tbody.innerHTML = '';
    if(filtered.length === 0){ empty.classList.add('show'); return; }
    empty.classList.remove('show');

    filtered.forEach((x, i) => {
      const tr = document.createElement('tr');
      tr.style.animationDelay = (i*0.03) + 's';
      tr.innerHTML = `
        <td class="col-idx">${i+1}</td>
        <td class="col-name"><b>${escape(x.name)}</b></td>
        <td class="col-contact"><a href="tel:${escape(x.phone)}">${escape(x.phone)}</a><a href="mailto:${escape(x.email)}">${escape(x.email)}</a></td>
        <td class="col-prog">${escape(x.program)}</td>
        <td class="col-msg">${escape(x.message||'—')}</td>
        <td><span class="status-pill status-${x.status}">${x.status}</span></td>
        <td class="col-date">${new Date(x.created_at).toLocaleDateString('en-IN')}</td>
        <td><div class="row-actions">
          <button class="row-action act-contact" data-id="${x.id}" data-act="contacted" title="Mark Contacted">✓</button>
          <button class="row-action act-close" data-id="${x.id}" data-act="closed" title="Mark Closed">✓✓</button>
          <button class="row-action act-del" data-id="${x.id}" data-act="delete" title="Delete">✕</button>
        </div></td>`;
      tbody.appendChild(tr);
    });

    tbody.querySelectorAll('.row-action').forEach(b => b.addEventListener('click', handleAction));
  }

  async function handleAction(e){
    const id = e.currentTarget.dataset.id;
    const act = e.currentTarget.dataset.act;
    const url = act === 'delete' ? 'api/delete-enquiry.php' : 'api/update-status.php';
    const body = act === 'delete' ? {id} : {id, status: act};
    if(act === 'delete' && !confirm('Delete this enquiry?')) return;
    try{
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

  function escape(s){ return String(s||'').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
})();