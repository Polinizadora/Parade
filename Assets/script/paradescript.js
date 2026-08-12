const menuButton = document.getElementById('menuButton');
const sideMenu = document.getElementById('sideMenu');
const menuHide = document.getElementById('menuHide');

menuButton.addEventListener('click', () => {sideMenu.classList.toggle('open');});

menuHide.addEventListener('click', () =>  {sideMenu.classList.remove('open');});
