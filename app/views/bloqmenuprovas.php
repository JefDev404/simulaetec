<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Semestres - SimulaEtec</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
  <style>
    @font-face {
      font-family: 'Poppins';
      src: url('<?= HOME_ASSETS ?>fonts/Poppins.ttf') format('truetype');
    }
    body {
      opacity: 0;
      transition: opacity 0.3s ease-in-out;
      font-family: 'Poppins', sans-serif;
      background-color: #f9fafb;
    }
    .css-loaded body { opacity: 1; }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: -250px;
      width: 240px;
      height: 100vh;
      background: white;
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
      transition: left 0.3s ease;
      z-index: 4000;
      display: flex;
      flex-direction: column;
      padding: 1rem 0;
    }
    .sidebar.show { left: 0; }
    .nav-item { display: block; padding: 12px 20px; color: #333; text-decoration: none; transition: background 0.2s; }
    .nav-item:hover, .nav-item.active { background-color: #e9e9ff; color: #5f58e7; }

    /* Login modal */
    .login-box {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 5000;
      visibility: hidden;
      opacity: 0;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    .login-box.show { visibility: visible; opacity: 1; }
    .login-content { background: white; padding: 2rem; border-radius: 1rem; width: 320px; position: relative; }
    .login-title { text-align: center; font-weight: 600; font-size: 1.25rem; margin-bottom: 1rem; color: #333; }
    .login-input { width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #ccc; border-radius: 0.5rem; }
    .login-button { width: 100%; padding: 0.5rem; background: #5f58e7; color: white; border: none; border-radius: 0.5rem; cursor: pointer; }
    .register-link { display: block; text-align: center; font-size: 0.9rem; color: #5f58e7; margin-top: 0.5rem; text-decoration: underline; cursor: pointer; }
    .close-login { position: absolute; top: 0.5rem; right: 0.5rem; cursor: pointer; font-size: 1.2rem; font-weight: bold; }
  </style>
</head>
<body>

<!-- Botão do menu -->
<button id="btnSidebarToggle" aria-label="Abrir menu" class="ml-5 mt-2 relative z-[4100] bg-transparent">
  <svg width="25" height="60" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" style="cursor:pointer;">
    <rect y="4" width="24" height="2" fill="#5f58e7" rx="1" ry="1" />
    <rect y="11" width="24" height="2" fill="#5f58e7" rx="1" ry="1" />
    <rect y="18" width="24" height="2" fill="#5f58e7" rx="1" ry="1" />
  </svg>
</button>

<!-- Sidebar -->
<aside class="sidebar">
  <div class="nav-section"><br><br>
    <a href="home.php" class="nav-item active">Home</a>
    <a href="#" class="nav-item">Guia de Estudos</a>
  </div>

  <div class="login-container mt-auto border-t border-gray-200 pt-4">
    <a href="#" id="loginSidebarItem" class="nav-item flex items-center justify-center">
      <span class="material-symbols-outlined mr-2" style="vertical-align: middle; color: #5f58e7;">person</span>
      Login / Cadastro
    </a>
  </div>
</aside>

<!-- CONTEÚDO -->
<div class="mb-24 sm:mb-32">
  <div class="mx-auto max-w-7xl px-6 lg:px-8 pt-6">
    <div class="mx-auto max-w-2xl lg:text-center">
      <h2 class="text-base font-semibold text-indigo-600">SIMULAETEC</h2>
      <p class="mt-2 text-4xl font-semibold tracking-tight text-gray-900">Inicie o simulado abaixo e teste seus conhecimentos.</p>
      <p class="mt-6 text-lg text-gray-700">Cadastre-se para acessar suas estatísticas, histórico de desempenho e outras edições de provas.</p>
    </div>

    <main class="main-content flex flex-wrap gap-4 justify-center mt-10">

      <!-- ITEM 2025 -->
<div class="flex items-center bg-white rounded-lg shadow-md w-80 mb-4 relative" style="height: 4.25rem;">
  
  <!-- Link da prova -->
  <a href="<?= BASE_URL ?>?page=provademo" class="flex items-center flex-1 no-underline" id="prova2025">
    <div class="bg-[#7541FA] flex items-center justify-center w-12 h-12 text-white font-bold text-lg rounded mr-4 ml-2">
      <img src="<?= BLOQMENUPROVAS_ASSETS ?>/imgs/Today.svg" class="w-10 h-10 invert">
    </div>
    <div class="px-4 py-2 text-left">
      <p class="text-gray-900 font-semibold">2025</p>
      <p class="text-gray-500 text-sm">1º Semestre</p>
    </div>
  </a>

  <!-- Botão do menu -->
  <div class="relative px-2">
    <button class="menuBtn text-black hover:text-gray-600 focus:outline-none" type="button">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6h.01M12 12h.01M12 18h.01" />
      </svg>
    </button>

    <!-- Dropdown -->
    <div class="dropdownMenu hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10">
      <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/20251468190/Gabarito.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Gabarito</button>
      <button onclick="window.location.href='https://fatweb.s3.amazonaws.com/vestibulinhoetec/gabarito/20251468190/Prova.pdf'" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">Ver Prova</button>
    </div>
  </div>
</div>

    </main>
  </div>
</div>

<!-- Modal Login/Cadastro -->
<div class="login-box">
  <div class="login-content">
    <div class="close-login">&times;</div>

    <!-- Formulário de Login -->
    <div class="form-container login-form-container">
      <h3 class="login-title">Login</h3>
      <form class="login-form" action="<?= BASE_URL ?>?page=login" method="post">
        <input type="email" name="email" placeholder="E-mail" class="login-input" required>
        <input type="password" name="senha" placeholder="Senha" class="login-input" required>
        <button type="submit" class="login-button">Entrar</button>
      </form>
      <a href="#" class="register-link toggle-form" data-target="cadastro">Criar nova conta</a>
      <a href="#" class="register-link toggle-form" data-target="esqueci">Esqueci a senha</a>
    </div>

    <!-- Formulário de Cadastro -->
    <div class="form-container cadastro-form-container" style="display:none;">
      <h3 class="login-title">Criar Conta</h3>
      <form class="login-form" action="<?= BASE_URL ?>?page=cadastro" method="post">
        <input type="text" name="nome" placeholder="Nome completo" class="login-input" required>
        <input type="email" name="email" placeholder="E-mail" class="login-input" required>
        <input type="password" name="senha" placeholder="Senha" class="login-input" required>
        <input type="password" name="confirmar_senha" placeholder="Confirmar senha" class="login-input" required>
        <button type="submit" class="login-button">Cadastrar</button>
      </form>
      <a href="#" class="register-link toggle-form" data-target="login">Já tenho uma conta</a>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => document.documentElement.classList.add('css-loaded'), 150);
  });

  // Sidebar toggle
  document.getElementById('btnSidebarToggle').addEventListener('click', () => {
    document.querySelector('.sidebar').classList.toggle('show');
  });

  // Dropdowns
document.querySelectorAll('.menuBtn').forEach(button => {
  button.addEventListener('click', e => {
    e.stopPropagation(); // evita que o clique suba para o <a>
    const dropdown = button.nextElementSibling;
    document.querySelectorAll('.dropdownMenu').forEach(menu => {
      if (menu !== dropdown) menu.classList.add('hidden');
    });
    dropdown.classList.toggle('hidden');
  });
});

window.addEventListener('click', e => {
  if (![...document.querySelectorAll('.dropdownMenu, .menuBtn')].some(el => el.contains(e.target))) {
    document.querySelectorAll('.dropdownMenu').forEach(menu => menu.classList.add('hidden'));
  }
});


  // Login modal
  const loginBox = document.querySelector('.login-box');
  const openLoginBtn = document.getElementById('loginSidebarItem');
  const closeLoginBtn = document.querySelector('.close-login');
  const loginForm = document.querySelector('.login-form-container');
  const cadastroForm = document.querySelector('.cadastro-form-container');

  openLoginBtn.addEventListener('click', e => {
    e.preventDefault();
    loginBox.classList.add('show');
    loginForm.style.display = 'block';
    cadastroForm.style.display = 'none';
  });

  document.querySelectorAll('.toggle-form').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const target = link.getAttribute('data-target');
      if (target === 'login') {
        loginForm.style.display = 'block';
        cadastroForm.style.display = 'none';
      } else if (target === 'cadastro') {
        loginForm.style.display = 'none';
        cadastroForm.style.display = 'block';
      } else if (target === 'esqueci') {
        alert('Funcionalidade de recuperação de senha ainda não implementada.');
      }
    });
  });

  closeLoginBtn.addEventListener('click', () => loginBox.classList.remove('show'));
  loginBox.addEventListener('click', e => { if (e.target === loginBox) loginBox.classList.remove('show'); });

</script>
</body>
</html>
