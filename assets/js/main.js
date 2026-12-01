document.addEventListener('DOMContentLoaded', () => {
  // Mobile menu toggle
  const menuBtn = document.getElementById('menuToggleBtn');
  const navItems = document.getElementById('mainNavItems');
  if (menuBtn && navItems) {
    menuBtn.addEventListener('click', () => {
      navItems.classList.toggle('open');
    });
  }

  // Auto-hide flash toast after 4.5s
  const toast = document.querySelector('.toast-stack .toast');
  if (toast) {
    setTimeout(() => {
      toast.style.transition = 'opacity 0.4s ease';
      toast.style.opacity = '0';
      setTimeout(() => toast.remove(), 400);
    }, 4500);
  }

  // Quick fill demo account on Login page
  document.querySelectorAll('[data-demo-role]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const role = btn.getAttribute('data-demo-role');
      const userInput = document.getElementById('loginTenDN');
      const passInput = document.getElementById('loginMatKhau');
      if (!userInput || !passInput) return;
      if (role === 'Khách hàng') {
        userInput.value = 'khach01';
      } else if (role === 'Nhân viên') {
        userInput.value = 'nv01';
      } else {
        userInput.value = 'admin';
      }
      passInput.value = '12345678';
    });
  });

  // Payment method conditional fields
  const methodRadios = document.querySelectorAll('input[name="phuongThuc"]');
  const cardFields = document.getElementById('cardFields');
  const bankFields = document.getElementById('bankFields');
  const syncPaymentFields = () => {
    const selected = document.querySelector('input[name="phuongThuc"]:checked');
    if (!selected) return;
    if (cardFields) cardFields.style.display = selected.value === 'Thẻ tín dụng' ? 'block' : 'none';
    if (bankFields) bankFields.style.display = selected.value === 'Ngân hàng' ? 'block' : 'none';
  };
  methodRadios.forEach((r) => r.addEventListener('change', syncPaymentFields));
  syncPaymentFields();

  // Create Rental customer mode toggle
  const modeRadios = document.querySelectorAll('input[name="customerMode"]');
  const memberBox = document.getElementById('memberCustomerBox');
  const walkinBox = document.getElementById('walkinCustomerBox');
  const syncCustomerMode = () => {
    const selected = document.querySelector('input[name="customerMode"]:checked');
    if (!selected) return;
    if (memberBox) memberBox.style.display = selected.value === 'member' ? 'block' : 'none';
    if (walkinBox) walkinBox.style.display = selected.value === 'walkin' ? 'block' : 'none';
  };
  modeRadios.forEach((r) => r.addEventListener('change', syncCustomerMode));
  syncCustomerMode();
});

function openModal(id) {
  const el = document.getElementById(id);
  if (el) el.style.display = 'flex';
}

function closeModal(id) {
  const el = document.getElementById(id);
  if (el) el.style.display = 'none';
}
