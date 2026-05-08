/**
 * SmartTask – Main JavaScript
 * Global utilities, animations, AJAX search
 */

'use strict';

/* ===================================================
   Page Loader
=================================================== */
window.addEventListener('load', () => {
  const loader = document.getElementById('page-loader');
  if (loader) {
    setTimeout(() => loader.classList.add('hidden'), 400);
  }
});

/* ===================================================
   Sidebar Toggle (Mobile)
=================================================== */
const hamburger = document.getElementById('hamburger-btn');
const sidebar   = document.getElementById('sidebar');
const overlay   = document.getElementById('sidebar-overlay');

function openSidebar() {
  sidebar?.classList.add('open');
  overlay?.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeSidebar() {
  sidebar?.classList.remove('open');
  overlay?.classList.remove('open');
  document.body.style.overflow = '';
}

hamburger?.addEventListener('click', openSidebar);
overlay?.addEventListener('click', closeSidebar);

/* ===================================================
   Auto-dismiss Alerts
=================================================== */
document.querySelectorAll('.alert[data-auto-dismiss]').forEach(alert => {
  const ms = parseInt(alert.dataset.autoDismiss || '4000', 10);
  setTimeout(() => {
    alert.style.transition = 'opacity 0.4s, transform 0.4s';
    alert.style.opacity = '0';
    alert.style.transform = 'translateY(-8px)';
    setTimeout(() => alert.remove(), 400);
  }, ms);
});

/* ===================================================
   AJAX Live Search
=================================================== */
const searchInput   = document.getElementById('task-search');
const searchResults = document.getElementById('search-results');

let searchTimer = null;

if (searchInput && searchResults) {
  searchInput.addEventListener('input', () => {
    const q = searchInput.value.trim();
    clearTimeout(searchTimer);

    if (q.length < 1) {
      hideSearchResults();
      return;
    }

    searchTimer = setTimeout(() => doSearch(q), 280);
  });

  searchInput.addEventListener('keydown', e => {
    if (e.key === 'Escape') hideSearchResults();
  });

  document.addEventListener('click', e => {
    if (!e.target.closest('.topbar-search')) hideSearchResults();
  });
}

function doSearch(q) {
  searchResults.innerHTML = '<div class="sr-empty"><span class="spinner"></span></div>';
  searchResults.style.display = 'block';

  fetch('search_tasks.php?q=' + encodeURIComponent(q))
    .then(r => r.json())
    .then(data => {
      if (!data.length) {
        searchResults.innerHTML = `<div class="sr-empty">😕 No tasks found for "<strong>${escHtml(q)}</strong>"</div>`;
        return;
      }

      searchResults.innerHTML = data.map(t => `
        <div class="sr-item" onclick="goToTask(${t.id})">
          <div class="sr-title">${escHtml(t.title)}</div>
          <div class="sr-meta">
            ${priorityBadge(t.priority)} &nbsp; ${statusBadge(t.status)}
            ${t.deadline ? ' &nbsp; 📅 ' + escHtml(t.deadline) : ''}
          </div>
        </div>
      `).join('');
    })
    .catch(() => {
      searchResults.innerHTML = '<div class="sr-empty text-red">Search failed. Try again.</div>';
    });
}

function hideSearchResults() {
  if (searchResults) {
    searchResults.style.display = 'none';
    searchResults.innerHTML = '';
  }
}

function goToTask(id) {
  hideSearchResults();
  if (searchInput) searchInput.value = '';
  window.location.href = `edit_task.php?id=${id}`;
}

function escHtml(str) {
  const d = document.createElement('div');
  d.textContent = str;
  return d.innerHTML;
}

function priorityBadge(p) {
  const map = { Low: 'low', Medium: 'medium', High: 'high' };
  return `<span class="badge badge-${map[p] || 'medium'}">${p}</span>`;
}

function statusBadge(s) {
  const map = { Pending: 'pending', 'In Progress': 'progress', Completed: 'completed' };
  return `<span class="badge badge-${map[s] || 'pending'}">${s}</span>`;
}

/* ===================================================
   Confirm Delete Dialog
=================================================== */
function confirmDelete(taskId, taskTitle) {
  if (typeof Swal !== 'undefined') {
    Swal.fire({
      title: 'Delete Task?',
      html: `Are you sure you want to delete:<br><strong>"${escHtml(taskTitle)}"</strong>?`,
      icon: 'warning',
      iconColor: '#e74c3c',
      showCancelButton: true,
      confirmButtonText: '🗑️ Yes, Delete',
      cancelButtonText: 'Cancel',
      background: '#141d35',
      color: '#ffffff',
      confirmButtonColor: '#e74c3c',
      cancelButtonColor: '#243058',
      customClass: {
        popup: 'swal-custom-popup'
      }
    }).then(result => {
      if (result.isConfirmed) {
        window.location.href = `delete_task.php?id=${taskId}`;
      }
    });
  } else {
    if (confirm(`Delete task "${taskTitle}"?`)) {
      window.location.href = `delete_task.php?id=${taskId}`;
    }
  }
}

/* ===================================================
   Quick Status Update (inline)
=================================================== */
function quickStatus(taskId, newStatus) {
  fetch('update_status.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `id=${taskId}&status=${encodeURIComponent(newStatus)}&ajax=1`
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast('Status updated to ' + newStatus, 'success');
      setTimeout(() => location.reload(), 800);
    } else {
      showToast('Failed to update status', 'error');
    }
  })
  .catch(() => showToast('Network error', 'error'));
}

/* ===================================================
   Toast Notifications
=================================================== */
function showToast(message, type = 'success') {
  if (typeof Swal !== 'undefined') {
    Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
      background: type === 'success' ? 'rgba(46,204,113,0.15)' : 'rgba(231,76,60,0.15)',
      color: type === 'success' ? '#2ecc71' : '#e74c3c',
    }).fire({
      icon: type,
      title: message
    });
  }
}

/* ===================================================
   Stats counter animation
=================================================== */
function animateCounters() {
  document.querySelectorAll('.stat-value[data-target]').forEach(el => {
    const target = parseInt(el.dataset.target, 10);
    const duration = 800;
    const step = target / (duration / 16);
    let current = 0;

    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      el.textContent = Math.round(current);
    }, 16);
  });
}

document.addEventListener('DOMContentLoaded', animateCounters);

/* ===================================================
   Task Form – Character Counter
=================================================== */
const titleInput = document.getElementById('task-title');
const titleCount = document.getElementById('title-count');

titleInput?.addEventListener('input', () => {
  if (titleCount) titleCount.textContent = titleInput.value.length;
});

const descInput = document.getElementById('task-desc');
const descCount  = document.getElementById('desc-count');

descInput?.addEventListener('input', () => {
  if (descCount) descCount.textContent = descInput.value.length;
});

/* ===================================================
   Deadline min date = today
=================================================== */
const deadlineInput = document.getElementById('task-deadline');
if (deadlineInput && !deadlineInput.value) {
  deadlineInput.min = new Date().toISOString().split('T')[0];
}
