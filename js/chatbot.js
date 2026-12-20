'use strict';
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
    {k:['price','kit','cost','rate','kitna'], a:'ESP32 Kit aur Arduino Kit dono available hain! Exact pricing ke liye contact form bharo ya WhatsApp karo. Free shipping poore India me. 🚚'},
    {k:['demo','free','trial'], a:'Free demo book karne ke liye Contact section me form bharo — hum 24 hours me call karte hain. 📞'},
    {k:['stem','lab','school'], a:'School STEM Lab Basic ₹1.5 Lakh se shuru hota hai aur Premium ₹2 Lakh (AI + 3D printer + 2 saal curriculum ke saath).'},
    {k:['project','final','btech','bca','mca','year'], a:'Final year projects me source code, circuit diagram, live explanation, report, PPT aur viva prep sab included hai. 🎓'},
    {k:['class','school','student'], a:'Class 1–5 (Junior), 6–8 (Foundation), 9–12 (Advanced IoT). Har level ke liye structured curriculum hai.'},
    {k:['contact','call','phone','whatsapp'], a:'Call: +91 99999 99999 | Email: hello@aethelbotics.com'},
    {k:['hello','hi','hey','namaste'], a:'Namaste! 🙏 Aethelbotics me aapka swagat hai. Kits, courses ya STEM Lab — kya jaanna chahenge?'}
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
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
    return div;
  }
  function botReply(userText){
    const t = userText.toLowerCase();
    let found = replies.find(r => r.k.some(k => t.includes(k)));
    if(!found) found = {a:'Main aapki query samajh gaya. Better help ke liye Contact form bharo ya +91 99999 99999 par call karein. 😊'};
    const typing = showTyping();
    setTimeout(() => { typing.remove(); addMsg(found.a, 'bot'); }, 800);
  }

  fab.addEventListener('click', () => {
    win.classList.toggle('open');
    fab.querySelector('.notif')?.remove();
    if(win.classList.contains('open') && body.children.length === 0){
      setTimeout(() => addMsg('Namaste! 🙏 Main Aethel Assistant hoon. Kits, courses, STEM Lab — kya jaanna hai?', 'bot'), 300);
    }
  });
  close.addEventListener('click', () => win.classList.remove('open'));

  function send(text){
    const msg = (text ?? input.value).trim();
    if(!msg) return;
    addMsg(msg, 'user');
    input.value = '';
    botReply(msg);
  }
  sendBtn.addEventListener('click', () => send());
  input.addEventListener('keydown', e => { if(e.key === 'Enter') send(); });
  quick.querySelectorAll('button').forEach(b => b.addEventListener('click', () => send(b.dataset.q)));
})();