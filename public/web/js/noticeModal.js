function openModal()  { document.getElementById('overlay').classList.add('open');    document.body.style.overflow = 'hidden'; }
  function closeModal() { document.getElementById('overlay').classList.remove('open'); document.body.style.overflow = '';       }

  document.getElementById('overlay').addEventListener('click', e => {
    if (e.target === document.getElementById('overlay')) closeModal();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  window.addEventListener('DOMContentLoaded', () => {
    openModal();
  });