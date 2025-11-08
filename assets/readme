document.addEventListener('DOMContentLoaded', function(){
  var toggle = document.getElementById('sidebarToggle');
  var sidebar = document.querySelector('.sidebar');
  var overlay = document.createElement('div');
  overlay.className = 'overlay';
  document.body.appendChild(overlay);
  var themeToggle = document.getElementById('themeToggle');

  // Theme persistence
  function setTheme(name){
    document.documentElement.setAttribute('data-theme', name);
    try{ localStorage.setItem('site-theme', name); }catch(e){}
  }
  function getTheme(){
    try{ return localStorage.getItem('site-theme'); }catch(e){ return null }
  }
  var stored = getTheme();
  if(stored) setTheme(stored);
  if(themeToggle){
    themeToggle.addEventListener('click', function(){
      var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
      var next = current === 'dark' ? 'light' : 'dark';
      setTheme(next);
      // update aria-pressed
      themeToggle.setAttribute('aria-pressed', next === 'dark');
    });
  }

  function showSidebar(){
    sidebar.classList.add('show');
    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
    sidebar.setAttribute('aria-hidden','false');
    sidebar.setAttribute('tabindex','-1');
    // focus trap: focus first focusable element
    var focusables = sidebar.querySelectorAll('a, button, input, select, textarea');
    if(focusables.length) focusables[0].focus();
  }
  function hideSidebar(){
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
    document.body.style.overflow = '';
    sidebar.setAttribute('aria-hidden','true');
    // return focus to toggle
    if(toggle) toggle.focus();
  }

  if(toggle){
    toggle.addEventListener('click', function(e){
      e.preventDefault();
      if(sidebar.classList.contains('show')) hideSidebar(); else showSidebar();
    });
  }

  overlay.addEventListener('click', hideSidebar);

  // keyboard handling: Escape closes; trap Tab inside sidebar when open
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape' && sidebar.classList.contains('show')) {
      hideSidebar();
      return;
    }
    if(e.key === 'Tab' && sidebar.classList.contains('show')){
      var focusables = Array.prototype.slice.call(sidebar.querySelectorAll('a, button, input, select, textarea'));
      if (focusables.length === 0) { e.preventDefault(); return; }
      var first = focusables[0];
      var last = focusables[focusables.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
});
