/* Daftar Akun Warga: tombol tampilkan/sembunyikan password. */
document.querySelectorAll('.rgu-eye').forEach(function (btn) {
  btn.addEventListener('click', function (e) {
    e.preventDefault();
    var input = btn.parentNode.querySelector('input');
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
    btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    input.focus();
  });
});
