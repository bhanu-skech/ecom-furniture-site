/* =====================================================
   DOM READY (sirf DOM-dependent code)
===================================================== */
document.addEventListener('DOMContentLoaded', function () {

  /* ================= SLIDER ================= */
  const slides = document.querySelectorAll('.slide');
  const nextBtn = document.querySelector('.slider-btn.next');
  const prevBtn = document.querySelector('.slider-btn.prev');
  const slider = document.querySelector('.slider-wrapper');

  let currentSlide = 0;

  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    if (slides[index]) slides[index].classList.add('active');
  }

  if (slides.length && nextBtn && prevBtn) {

    nextBtn.addEventListener('click', () => {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    });

    prevBtn.addEventListener('click', () => {
      currentSlide = (currentSlide - 1 + slides.length) % slides.length;
      showSlide(currentSlide);
    });

    setInterval(() => {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    }, 5000);
  }

  /* ================= SWIPE ================= */
  if (slider && slides.length) {
    let startX = 0;

    slider.addEventListener('touchstart', e => {
      startX = e.touches[0].clientX;
    });

    slider.addEventListener('touchend', e => {
      const endX = e.changedTouches[0].clientX;

      if (startX - endX > 50) {
        currentSlide = (currentSlide + 1) % slides.length;
      } else if (endX - startX > 50) {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
      }
      showSlide(currentSlide);
    });
  }

  /* ================= HEADER SCROLL ================= */
  const header = document.querySelector('.site-header');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 50);
    });
  }

  /* ================= NAV INDICATOR ================= */
  const navLinks = document.querySelectorAll('.nav a');
  const indicator = document.querySelector('.nav-indicator');
  const nav = document.querySelector('.nav');

  function moveIndicator(el) {
    indicator.style.width = el.offsetWidth + 'px';
    indicator.style.left = el.offsetLeft + 'px';
  }

  if (navLinks.length && indicator && nav) {

    let activeLink = document.querySelector('.nav a.active');
    if (activeLink) moveIndicator(activeLink);

    navLinks.forEach(link => {
      link.addEventListener('mouseenter', () => {
        moveIndicator(link);
      });
    });

    nav.addEventListener('mouseleave', () => {
      activeLink = document.querySelector('.nav a.active');
      if (activeLink) moveIndicator(activeLink);
    });
  }

});

window.showSiteToast = function (message, type = 'info') {
  const toast = document.createElement('div');
  toast.className = `site-toast site-toast-${type}`;
  toast.textContent = message;
  document.body.appendChild(toast);

  requestAnimationFrame(() => toast.classList.add('show'));
  setTimeout(() => {
    toast.classList.remove('show');
    setTimeout(() => toast.remove(), 250);
  }, 3000);
};

/* =====================================================
   GLOBAL FUNCTIONS (HTML se call hone wale)
===================================================== */

/* ================= PASSWORD TOGGLE ================= */
function togglePassword(inputId, btn) {
  const input = document.getElementById(inputId);
  const icon = btn.querySelector("i");

  if (!input || !icon) return;

  if (input.type === "password") {
    input.type = "text";
    icon.classList.replace("bi-eye", "bi-eye-slash");
  } else {
    input.type = "password";
    icon.classList.replace("bi-eye-slash", "bi-eye");
  }
}

/* ================= VALIDATION HELPERS ================= */
function isEmailOrPhone(val) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const phoneRegex = /^[6-9]\d{9}$/;
  return emailRegex.test(val) || phoneRegex.test(val);
}

function validateRegisterLogin() {
  const el = document.getElementById("registerLogin");
  const err = document.getElementById("registerLoginError");
  if (el && err) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    err.textContent = emailRegex.test(el.value)
      ? ""
      : "Enter a valid email address";
  }
}

function validateRegisterPassword() {
  const el = document.getElementById("registerPassword");
  const err = document.getElementById("registerPasswordError");
  if (el && err) {
    err.textContent = el.value.length < 6
      ? "Minimum 6 characters required"
      : "";
  }
}

function validateConfirmPassword() {
  const pass = document.getElementById("registerPassword");
  const confirm = document.getElementById("registerConfirmPassword");
  const err = document.getElementById("confirmPasswordError");

  if (pass && confirm && err) {
    err.textContent = pass.value !== confirm.value
      ? "Passwords do not match"
      : "";
  }
}

/* ================= REGISTER OTP ================= */
function sendRegisterOtp() {

  const name = document.getElementById('name');
  const login = document.getElementById('registerLogin');
  const password = document.getElementById('registerPassword');
  const token = document.querySelector('input[name=_token]');
  const otpBox = document.getElementById('otpBox');

  if (!name || !login || !password || !token) return;

  fetch('/register', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': token.value
    },
    body: JSON.stringify({
      name: name.value,
      login: login.value,
      password: password.value
    })
  })
  .then(async res => {
    const data = await res.json();
    if (!res.ok || !data.success) throw data;
    return data;
  })
  .then(data => {
    if (data.success && otpBox) {
      otpBox.style.display = 'block';
      window.showSiteToast?.(data.message || 'OTP sent successfully', 'success');
    } else {
      window.showSiteToast?.(data.message || 'Something went wrong', 'error');
    }
  })
  .catch(error => {
    window.showSiteToast?.(error.message || 'Unable to send OTP', 'error');
  });
}

/* ================= VERIFY OTP ================= */
function verifyRegisterOtp() {

  const login = document.getElementById('registerLogin')?.value;
  const otp = document.getElementById('otp')?.value;
  const token = document.querySelector('input[name=_token]')?.value;
  const otpError = document.getElementById('otpError');

  if (!login || !otp || !token) return;

  fetch('/verify-otp', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': token
    },
    body: JSON.stringify({ login, otp })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      window.location.href = '/';
    } else if (otpError) {
      otpError.textContent = data.message || 'Invalid OTP';
    }
  });

}

  /* ================= USER DROPDOWN ================= */
const userToggle = document.getElementById('userToggle');
const userDropdown = document.getElementById('userDropdown');

if (userToggle && userDropdown) {

  userToggle.addEventListener('click', (e) => {
    e.stopPropagation();
    userDropdown.style.display =
      userDropdown.style.display === 'flex' ? 'none' : 'flex';
  });

  document.addEventListener('click', () => {
    userDropdown.style.display = 'none';
  });
}

//Zoom pan product image preview
const mainImg = document.getElementById('mainImage');
const zoomBox = document.getElementById('zoomPreview');

if (mainImg && zoomBox) {

  mainImg.addEventListener('mousemove', (e) => {
    zoomBox.style.display = 'block';
    zoomBox.style.backgroundImage = `url(${mainImg.src})`;

    const rect = mainImg.getBoundingClientRect();
    const x = ((e.clientX - rect.left) / rect.width) * 100;
    const y = ((e.clientY - rect.top) / rect.height) * 100;

    zoomBox.style.backgroundPosition = `${x}% ${y}%`;
  });

  mainImg.addEventListener('mouseleave', () => {
    zoomBox.style.display = 'none';
  });
}
