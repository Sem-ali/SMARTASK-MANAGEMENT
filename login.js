/**
 * SmartTask – Login Page JS
 */

'use strict';

/* Password visibility toggle */
const pwdInput  = document.getElementById('password');
const pwdToggle = document.getElementById('pwd-toggle');

pwdToggle?.addEventListener('click', () => {
  if (pwdInput.type === 'password') {
    pwdInput.type = 'text';
    pwdToggle.textContent = '🙈';
    pwdToggle.title = 'Hide password';
  } else {
    pwdInput.type = 'password';
    pwdToggle.textContent = '👁️';
    pwdToggle.title = 'Show password';
  }
});

/* Quick fill demo credentials */
function fillDemo() {
  const u = document.getElementById('username');
  const p = document.getElementById('password');
  if (u && p) {
    u.value = 'admin';
    p.value = '123456';
    u.dispatchEvent(new Event('input'));
    p.dispatchEvent(new Event('input'));
  }
}

/* Form submit loading state */
const loginForm = document.getElementById('login-form');
const loginBtn  = document.getElementById('login-btn');

loginForm?.addEventListener('submit', e => {
  const u = document.getElementById('username').value.trim();
  const p = document.getElementById('password').value.trim();

  if (!u || !p) {
    e.preventDefault();
    shakeForm();
    return;
  }

  if (loginBtn) {
    loginBtn.innerHTML = '<span class="spinner"></span> Signing in…';
    loginBtn.disabled = true;
  }
});

function shakeForm() {
  const card = document.querySelector('.login-card');
  if (!card) return;
  card.style.animation = 'none';
  requestAnimationFrame(() => {
    card.style.animation = 'shake 0.4s ease';
  });
}

/* Inject shake keyframes */
const style = document.createElement('style');
style.textContent = `
@keyframes shake {
  0%, 100% { transform: translateX(0); }
  20%       { transform: translateX(-8px); }
  40%       { transform: translateX(8px); }
  60%       { transform: translateX(-6px); }
  80%       { transform: translateX(6px); }
}`;
document.head.appendChild(style);

/* Input floating label effect */
document.querySelectorAll('.form-control').forEach(input => {
  input.addEventListener('focus', () => {
    input.closest('.input-icon-wrap')?.classList.add('focused');
  });
  input.addEventListener('blur', () => {
    input.closest('.input-icon-wrap')?.classList.remove('focused');
  });
});
