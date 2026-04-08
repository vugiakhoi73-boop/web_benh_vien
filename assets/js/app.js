// app.js — MediCare Pro v3

// Nav scroll effect
const nav = document.querySelector('.pub-nav');
if (nav) {
  window.addEventListener('scroll', () => {
    nav.style.boxShadow = window.scrollY > 10 ? '0 2px 20px rgba(0,0,0,.08)' : 'none';
  }, { passive: true });
}

// Active nav link
document.querySelectorAll('.nav-links a').forEach(a => {
  if (a.href === window.location.href) a.classList.add('active');
});

// Mobile sidebar toggle
const sidebarToggle = document.getElementById('sidebar-toggle');
const sidebar = document.querySelector('.sidebar');
if (sidebarToggle && sidebar) {
  sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
  document.addEventListener('click', e => {
    if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target))
      sidebar.classList.remove('open');
  });
}

// Auto-dismiss flash messages
document.querySelectorAll('.flash-success,.flash-error').forEach(el => {
  setTimeout(() => {
    el.style.transition = 'opacity .5s';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 500);
  }, 4000);
});

// Confirm delete
document.querySelectorAll('[data-confirm]').forEach(btn => {
  btn.addEventListener('click', e => {
    if (!confirm(btn.dataset.confirm || 'Bạn có chắc chắn muốn thực hiện thao tác này?'))
      e.preventDefault();
  });
});

// Slot picker
document.querySelectorAll('.slot:not(.taken)').forEach(slot => {
  slot.addEventListener('click', () => {
    document.querySelectorAll('.slot').forEach(s => s.classList.remove('sel'));
    slot.classList.add('sel');
    const input = document.getElementById('gio_hen');
    if (input) input.value = slot.dataset.time;
    const summary = document.getElementById('sum_time');
    if (summary) summary.textContent = slot.dataset.time;
  });
});

// Table search
document.querySelectorAll('.table-search input').forEach(input => {
  input.addEventListener('input', () => {
    const q = input.value.toLowerCase();
    const table = input.closest('.data-table-wrap').querySelector('table tbody');
    if (!table) return;
    table.querySelectorAll('tr').forEach(tr => {
      tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
});
