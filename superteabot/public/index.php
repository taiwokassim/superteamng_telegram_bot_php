<?php
// Simple web UI landing page. Users should register via Telegram (open the bot and /start).
$cfg = include __DIR__.'/../src/config.php';
$botUser = 'YOUR_BOT_USERNAME'; // replace or keep for link
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Superteam Earn Alerts — Settings</title>
  <link rel="stylesheet" href="assets/app.css">

<header>

<style>

body{font-family:Inter, system-ui, Arial; background:#f7f8fb; color:#111;margin:0;padding:20px}
.container{max-width:900px;margin:20px auto;padding:24px;background:#fff;border-radius:12px;box-shadow:0 8px 30px rgba(15,23,42,0.06)}
h1{margin:0 0 10px;font-size:22px}
label{display:block;margin:12px 0}
input,select,textarea{display:block;width:100%;padding:10px;margin-top:6px;border-radius:8px;border:1px solid #e6e9ef}
button{padding:10px 14px;border-radius:8px;border:none;background:#0b72ff;color:white;cursor:pointer}
.small{font-size:12px;color:#555}



</style>



</header>


</head>
<body>
  <main class="container">
    <h1>Superteam Earn — Notification Settings</h1>
    <p>Hi — to use this service, open Telegram and start <a href="https://t.me/<?php echo $botUser; ?>">@<?php echo $botUser; ?></a> then send <code>/start</code>. The bot will register your chat id and create a user record.</p>
    <section>
      <h2>Manage filters (quick)</h2>
      <form id="settings">
        <label>Skills (comma-separated)
          <input name="skills" placeholder="e.g. solidity, react, design">
        </label>
        <label>Location
          <input name="location" placeholder="e.g. Nigeria, Remote">
        </label>
        <label>Min reward
          <input name="min_reward" type="number" step="0.01">
        </label>
        <label>Max reward
          <input name="max_reward" type="number" step="0.01">
        </label>
        <label>Type
          <select name="type">
            <option value="both">Both</option>
            <option value="bounty">Bounty</option>
            <option value="project">Project</option>
          </select>
        </label>
        <button type="submit">Save filters</button>
      </form>
      <p class="small">Note: the web UI saves settings for the current Telegram user. Use the bot to link your account.</p>
    </section>
  </main>

<script>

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


</script>


  <script src="assets/app.js"></script>
</body>
</html>
