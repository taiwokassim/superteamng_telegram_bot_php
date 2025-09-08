document.getElementById('settings')?.addEventListener('submit', async (e)=>{
  e.preventDefault();
  const fd = new FormData(e.target);
  const plain = Object.fromEntries(fd.entries());
  // We need chat_id to save settings; prompt user to paste chat_id from bot after /start
  let chat_id = prompt('Paste your Telegram chat_id (run /start in the bot and check messages) — chat_id is required:');
  if (!chat_id) { alert('chat_id required'); return; }
  const res = await fetch('settings.php?chat_id='+encodeURIComponent(chat_id), {method:'POST', body: JSON.stringify(plain), headers:{'Content-Type':'application/json'}});
  if (res.ok) alert('Saved'); else {
    const j = await res.json().catch(()=>null);
    alert('Failed: ' + (j?.error || 'unknown'));
  }
});
