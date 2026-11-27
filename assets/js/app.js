// Fecha alertas automaticamente e confirma ações perigosas
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.alert-auto').forEach(a => setTimeout(() => a.remove(), 5000));
  document.querySelectorAll('[data-confirma]').forEach(el =>
    el.addEventListener('submit', ev => { if (!confirm(el.dataset.confirma)) ev.preventDefault(); }));

  // Checkout: mostra instruções do método de pagamento escolhido
  document.querySelectorAll('input[name="forma_pagamento"]').forEach(r => r.addEventListener('change', () => {
    document.querySelectorAll('.pay-info').forEach(i => i.classList.add('d-none'));
    const alvo = document.getElementById('info-' + r.value);
    if (alvo) alvo.classList.remove('d-none');
  }));
});
