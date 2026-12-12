document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('sidebar');
  const toggle = document.getElementById('menuToggle');
  if (!sidebar || !toggle) return;
  let backdrop = document.querySelector('.sidebar-backdrop');
  if (!backdrop) {
    backdrop = document.createElement('div');
    backdrop.className = 'sidebar-backdrop';
    document.body.appendChild(backdrop);
  }
  const close = () => { sidebar.classList.remove('open'); backdrop.classList.remove('show'); };
  toggle.addEventListener('click', () => { sidebar.classList.toggle('open'); backdrop.classList.toggle('show'); });
  backdrop.addEventListener('click', close);
});
