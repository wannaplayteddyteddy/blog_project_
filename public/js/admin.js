
async function promoteUser(userId) {
  if (!confirm('Promote this user to Author?')) return;

  const res  = await fetch('../../api/promote.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ user_id: userId })
  });
  const data = await res.json();

  if (data.success) {
    const badge = document.getElementById('badge-' + userId);
    badge.textContent      = 'author';
    badge.style.background = '#a6e3a1';
    badge.style.color      = '#1e1e2e';

    const btn = badge.closest('tr').querySelector('button');
    if (btn) btn.remove();
    
    window.location.reload();
  } else {
    alert('Error: ' + data.error);
  }
}