/* Truckside — interacciones del sitio */
(function () {
  var D = window.TRUCKSIDE_DATA || {};

  // Menu movil
  var toggle = document.querySelector('.nav-toggle'), menu = document.getElementById('site-menu');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = menu.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    menu.addEventListener('click', function (e) {
      if (e.target.closest('a')) { menu.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); }
    });
  }

  // Home: palabra rotativa del hero
  var word = document.getElementById('hero-word');
  if (word) {
    var words = word.getAttribute('data-words').split(','), w = 0;
    var sr = word.parentNode.querySelector('.sr');
    setInterval(function () {
      w = (w + 1) % words.length;
      word.textContent = words[w];
      if (sr) sr.textContent = 'Truckside — ' + words[w];
    }, 2200);
  }

  // Home: pestañas de "One Agency"
  var tabs = document.querySelectorAll('.js-tab');
  if (tabs.length && D.tabs) {
    tabs.forEach(function (b) {
      b.addEventListener('click', function () {
        var i = +b.getAttribute('data-i'), t = D.tabs[i];
        tabs.forEach(function (x) {
          var on = x === b;
          x.setAttribute('style', on ? D.on : D.off);
          x.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        document.getElementById('tab-title').textContent = t.t;
        document.getElementById('tab-desc').textContent = t.d;
        var box = document.getElementById('tab-feats'), tpl = box.firstElementChild;
        var html = '';
        t.f.forEach(function (f) {
          var el = tpl.cloneNode(true);
          el.lastChild.textContent = f;
          html += el.outerHTML;
        });
        box.innerHTML = html;
      });
    });
  }

  // Get a Quote: tipo de seguro
  var qtabs = document.querySelectorAll('.js-qtab');
  if (qtabs.length) {
    qtabs.forEach(function (b) {
      b.addEventListener('click', function () {
        var i = b.getAttribute('data-i');
        qtabs.forEach(function (x) {
          var on = x === b;
          x.setAttribute('style', on ? D.on : D.off);
          x.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        document.getElementById('qtype').textContent = D.names[+i];
        var lt = document.getElementById('lead-type'); if (lt) lt.value = D.names[+i];
        document.querySelectorAll('.q-fields').forEach(function (g) {
          g.style.display = g.getAttribute('data-show') === i ? 'contents' : 'none';
        });
      });
    });
  }
})();
