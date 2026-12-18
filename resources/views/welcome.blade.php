@php
$products = [
    ['cable', 'Зареждане', 'USB-C кабел 60 W', 'Оплетен кабел с два USB-C конектора за зареждане и пренос на данни.', 9.90],
    ['fm', 'Авто аксесоари', 'Bluetooth FM трансмитер', 'Пускай музика от телефона през радиото и зареждай по време на път.', 19.90],
    ['glass', 'Защита', 'Стъклен протектор', 'Закалено стъкло за защита на дисплея от драскотини.', 12.90],
    ['case', 'Защита', 'Магнитен кейс', 'Подсилени ъгли и вграден магнитен пръстен за съвместими аксесоари.', 22.90],
];
@endphp
<!doctype html>
<html lang="bg">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#070b11">
<title>FIXA7 | Мобилни аксесоари и сервиз</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="{{ asset('fixa.css') }}">
</head>
<body>
<header class="top">
  <div class="wrap bar">
    <a class="brand" href="#" aria-label="FIXA7, начало"><img src="{{ asset('media/fixa7-logo.png') }}" width="100" height="34" alt="FIXA7"></a>
    <nav aria-label="Основна навигация"><a href="#products">Аксесоари</a><a href="#repair">Сервиз</a></nav>
    <button class="cart-btn" type="button" data-open-cart aria-haspopup="dialog">Количка <b data-count>0</b></button>
  </div>
</header>

<main>
<section class="hero" aria-labelledby="headline">
  <div class="wrap hero-inner">
    <div>
      <h1 id="headline">Всичко за телефона ти. Включително ремонта.</h1>
      <p class="lead">Кейсове, кабели и протектори, които издържат. А ако телефонът се счупи, го оправяме при нас.</p>
      <div class="actions">
        <a class="btn solid" href="#products">Разгледай аксесоарите</a>
        <a class="btn ghost" href="#book">Запази час за ремонт</a>
      </div>
      <ul class="proof"><li>Диагностика преди ремонт</li><li>Аксесоари за всеки ден</li></ul>
    </div>

    <div class="exploded">
      <div class="stage" aria-hidden="true">
        <div class="stack" id="stack">
          <div class="layer l-case" data-layer="case"></div>
          <div class="layer l-battery" data-layer="battery"></div>
          <div class="layer l-screen" data-layer="screen"></div>
          <div class="layer l-glass" data-layer="glass"></div>
        </div>
      </div>
      <ul class="legend" aria-label="Части на телефона">
        <li><button type="button" data-target="glass" aria-pressed="false"><strong>Протектор</strong><span>Пази дисплея от драскотини.</span></button><a href="#products" data-filter-link="Защита">Виж протекторите</a></li>
        <li><button type="button" data-target="screen" aria-pressed="false"><strong>Дисплей</strong><span>Счупен или с петна?</span></button><a href="#repair">Смяна в сервиза</a></li>
        <li><button type="button" data-target="battery" aria-pressed="false"><strong>Батерия</strong><span>Не издържа до вечерта?</span></button><a href="#repair">Смяна в сервиза</a></li>
        <li><button type="button" data-target="case" aria-pressed="false"><strong>Кейс</strong><span>Удари, падания, магнит.</span></button><a href="#products" data-filter-link="Защита">Виж кейсовете</a></li>
      </ul>
    </div>
  </div>
</section>

<section class="strip" aria-label="Как работим">
  <div class="wrap">
    <ul>
      <li><strong>Магазин и сервиз</strong><span>Купуваш и ремонтираш на едно място.</span></li>
      <li><strong>Първо диагностика</strong><span>Казваме ти какво не е наред, преди да започнем.</span></li>
      <li><strong>Подбрани аксесоари</strong><span>Малко продукти, но такива, които бихме ползвали сами.</span></li>
    </ul>
  </div>
</section>

<section class="paper catalog" id="products" aria-labelledby="catalog-title">
  <div class="wrap">
    <div class="head">
      <h2 id="catalog-title">Аксесоари, които наистина ползваш</h2>
      <div class="chips" role="group" aria-label="Филтри по категория">
        @foreach (['Всички', 'Зареждане', 'Защита', 'Авто аксесоари'] as $category)
          <button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-filter="{{ $category }}">{{ $category }}</button>
        @endforeach
      </div>
    </div>
    <div class="grid" id="grid">
      @foreach ($products as [$slug, $category, $name, $description, $price])
        <article class="item" data-category="{{ $category }}">
          <figure>
            <img src="{{ asset('media/'.$slug.'.webp') }}" width="384" height="420" loading="lazy" alt="{{ $name }}">
            <span class="tag">{{ $category }}</span>
          </figure>
          <h3>{{ $name }}</h3>
          <p>{{ $description }}</p>
          <div class="buy">
            <span class="price">{{ number_format($price, 2, ',', '') }} €</span>
            <button class="add" type="button" data-add data-id="{{ $slug }}" data-name="{{ $name }}" data-price="{{ $price }}" data-img="{{ asset('media/'.$slug.'.webp') }}">Добави в количката</button>
          </div>
        </article>
      @endforeach
    </div>
    <p class="demo-note">Примерни продукти и цени за демонстрацията.</p>
  </div>
</section>

<section class="finder" aria-labelledby="finder-title">
  <div class="wrap finder-grid">
    <div>
      <h2 id="finder-title">Не си сигурен какво ти трябва?</h2>
      <p class="lead">Избери какво те притеснява и ще ти кажем откъде да започнеш.</p>
    </div>
    <div>
      <div class="asks" role="group" aria-label="Какво те притеснява">
        <button type="button" data-ask="slow" aria-pressed="false">Зарежда бавно</button>
        <button type="button" data-ask="crack" aria-pressed="false">Екранът е счупен</button>
        <button type="button" data-ask="drop" aria-pressed="false">Често го изпускам</button>
        <button type="button" data-ask="car" aria-pressed="false">Пътувам с кола</button>
        <button type="button" data-ask="battery" aria-pressed="false">Батерията не издържа</button>
      </div>
      <div class="answer" id="answer" role="status" aria-live="polite"><p>Избери един от вариантите отгоре.</p></div>
    </div>
  </div>
</section>

<section class="paper spots" aria-label="Избрани продукти">
  <div class="wrap">
    <article class="spot">
      <figure><img src="{{ asset('media/cable.webp') }}" width="384" height="420" loading="lazy" alt="USB-C кабел 60 W"></figure>
      <div class="spot-copy">
        <h2>Кабел, който не се чупи на най-важното място</h2>
        <p>Оплетката държи при ежедневно навиване и теглене, а два USB-C конектора го правят подходящ за телефон, таблет и лаптоп.</p>
        <ul class="specs"><li><b>60 W</b><span>мощност на зареждане</span></li><li><b>2 × USB-C</b><span>конектори</span></li><li><b>Оплетен</b><span>здрав кабел</span></li></ul>
        <div class="buy"><span class="price">9,90 €</span><button class="add" type="button" data-add data-id="cable" data-name="USB-C кабел 60 W" data-price="9.90" data-img="{{ asset('media/cable.webp') }}">Добави в количката</button></div>
      </div>
    </article>
    <article class="spot flip">
      <figure><img src="{{ asset('media/case.webp') }}" width="384" height="420" loading="lazy" alt="Магнитен кейс"></figure>
      <div class="spot-copy">
        <h2>Кейс за телефон, който пада често</h2>
        <p>Подсилените ъгли поемат удара, а магнитният пръстен държи телефона на съвместими стойки и зарядни.</p>
        <ul class="specs"><li><b>Подсилени</b><span>ъгли</span></li><li><b>Магнитен</b><span>пръстен</span></li><li><b>Защита</b><span>при падане</span></li></ul>
        <div class="buy"><span class="price">22,90 €</span><button class="add" type="button" data-add data-id="case" data-name="Магнитен кейс" data-price="22.90" data-img="{{ asset('media/case.webp') }}">Добави в количката</button></div>
      </div>
    </article>
  </div>
</section>

<section class="service" id="repair" aria-labelledby="repair-title">
  <div class="wrap service-grid">
    <div>
      <h2 id="repair-title">Счупен телефон? Донеси го.</h2>
      <p class="lead">Преглеждаме го, казваме ти какво трябва и колко струва, и ремонтираме само ако се съгласиш.</p>
      <ol class="steps">
        <li><strong>Донеси телефона</strong><span>Без запазване на час, в работно време.</span></li>
        <li><strong>Диагностика</strong><span>Намираме причината и ти казваме цената.</span></li>
        <li><strong>Ремонт</strong><span>Започваме, след като ти потвърдиш.</span></li>
        <li><strong>Вземи го</strong><span>Проверяваме заедно, че всичко работи.</span></li>
      </ol>
    </div>
    <ul class="repairs">
      <li><h3>Смяна на дисплей</h3><p>Спукано стъкло, линии или черни петна.</p><em>Цена след диагностика</em></li>
      <li><h3>Смяна на батерия</h3><p>Изтощава се бързо или телефонът се изключва сам.</p><em>Цена след диагностика</em></li>
      <li><h3>Букса за зареждане</h3><p>Кабелът не държи или телефонът не зарежда.</p><em>Цена след диагностика</em></li>
    </ul>
  </div>
</section>

<section class="paper booking" id="book" aria-labelledby="book-title">
  <div class="wrap booking-grid">
    <div>
      <h2 id="book-title">Запази час за ремонт</h2>
      <p class="lead">Остави телефон и модел, а ние ще ти се обадим. Ремонтът започва само след твое потвърждение.</p>
    </div>
    <form id="book-form" novalidate>
      <label>Име<input name="name" autocomplete="name" required></label>
      <label>Телефон<input name="phone" type="tel" autocomplete="tel" required></label>
      <label>Модел на телефона<input name="model" placeholder="Например iPhone 13" required></label>
      <label>Какъв е проблемът
        <select name="issue"><option>Счупен дисплей</option><option>Батерията не издържа</option><option>Не зарежда</option><option>Друго</option></select>
      </label>
      <button class="btn dark" type="submit">Изпрати заявката</button>
      <p class="msg" id="book-msg" role="status"></p>
    </form>
  </div>
</section>

<section class="faq" aria-labelledby="faq-title">
  <div class="wrap faq-grid">
    <h2 id="faq-title">Често задавани въпроси</h2>
    <div class="qs">
      <details><summary>Колко време отнема ремонтът?</summary><p>Казваме ти след диагностика, защото зависи от повредата и от наличните части.</p></details>
      <details><summary>Какво ако не искам ремонта след диагностика?</summary><p>Ремонтираме само след твое потвърждение, така че можеш да откажеш.</p></details>
      <details><summary>Ще загубя ли данните си?</summary><p>При смяна на дисплей или батерия данните обикновено остават. Все пак направи резервно копие преди ремонт.</p></details>
      <details><summary>Как да разбера дали аксесоарът става за моя телефон?</summary><p>Съвместимостта е посочена в описанието. Ако не си сигурен, попитай ни с модела на телефона.</p></details>
    </div>
  </div>
</section>
</main>

<footer class="wrap footer">
  <div class="footer-top">
    <div><img src="{{ asset('media/fixa7-logo.png') }}" width="100" height="34" alt="FIXA7"><p>Мобилни аксесоари и сервиз.</p></div>
    <nav aria-label="Долна навигация"><a href="#products">Аксесоари</a><a href="#repair">Сервиз</a><a href="#">Нагоре</a></nav>
  </div>
  <p class="big" aria-hidden="true">FIXA7</p>
  <div class="legal"><span>© FIXA7</span><span>Демонстрационен сайт</span></div>
</footer>

<div class="scrim" data-close-cart></div>
<aside class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="Количка" aria-hidden="true">
  <header><h2>Количка</h2><button class="x" type="button" data-close-cart aria-label="Затвори количката">&times;</button></header>
  <ul class="lines" id="lines"></ul>
  <footer>
    <div class="total"><span>Общо</span><strong id="total">0,00 €</strong></div>
    <button class="btn solid" type="button" id="checkout">Поръчай</button>
    <p class="msg" id="msg" role="status"></p>
  </footer>
</aside>

<script>
(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 3D разглобка: сглобена при зареждане, после се разтваря */
  var stack = $('#stack');
  setTimeout(function () { stack.classList.add('open'); }, reduce ? 0 : 350);
  var stage = $('.stage');
  if (!reduce && window.matchMedia('(pointer: fine)').matches) {
    $('.hero').addEventListener('pointermove', function (e) {
      var r = stage.getBoundingClientRect();
      var x = (e.clientX - (r.left + r.width / 2)) / r.width;
      var y = (e.clientY - (r.top + r.height / 2)) / r.height;
      stack.style.setProperty('--rz', (-32 + x * 14) + 'deg');
      stack.style.setProperty('--rx', (58 - y * 8) + 'deg');
    });
  }
  var legendBtns = $$('[data-target]');
  function lift(name) {
    $$('.layer').forEach(function (l) { l.classList.toggle('on', l.dataset.layer === name); });
    legendBtns.forEach(function (b) { b.setAttribute('aria-pressed', String(b.dataset.target === name)); });
  }
  legendBtns.forEach(function (b) {
    b.addEventListener('mouseenter', function () { lift(b.dataset.target); });
    b.addEventListener('focus', function () { lift(b.dataset.target); });
    b.addEventListener('click', function () { lift(b.dataset.target); });
    b.parentNode.addEventListener('mouseleave', function () { lift(null); });
  });

  /* Филтри */
  var chips = $$('[data-filter]');
  var items = $$('[data-category]');
  function filter(name) {
    chips.forEach(function (c) { c.setAttribute('aria-pressed', String(c.dataset.filter === name)); });
    items.forEach(function (i) { i.hidden = name !== 'Всички' && i.dataset.category !== name; });
  }
  chips.forEach(function (c) { c.addEventListener('click', function () { filter(c.dataset.filter); }); });
  $$('[data-filter-link]').forEach(function (a) { a.addEventListener('click', function () { filter(a.dataset.filterLink); }); });

  /* Количка */
  var cart = [];
  try { cart = JSON.parse(localStorage.getItem('fixa-cart') || '[]'); } catch (e) { cart = []; }
  var drawer = $('#drawer'), scrim = $('.scrim'), lines = $('#lines'), msg = $('#msg'), lastFocus = null;
  function money(n) { return n.toFixed(2).replace('.', ',') + ' €'; }
  function save() { try { localStorage.setItem('fixa-cart', JSON.stringify(cart)); } catch (e) {} }
  function render() {
    var count = 0, sum = 0;
    lines.innerHTML = '';
    if (!cart.length) {
      lines.innerHTML = '<li class="empty"><strong>Количката е празна</strong>Добави аксесоар от каталога.</li>';
    }
    cart.forEach(function (p, idx) {
      count += p.qty; sum += p.qty * p.price;
      var li = document.createElement('li');
      li.className = 'line';
      li.innerHTML = '<img alt="" src="' + p.img + '"><div><b></b><small>' + money(p.price) + '</small><div class="qty"><button type="button" aria-label="Намали">−</button><span>' + p.qty + '</span><button type="button" aria-label="Увеличи">+</button></div></div><strong>' + money(p.price * p.qty) + '</strong>';
      $('b', li).textContent = p.name;
      var b = $$('button', li);
      b[0].addEventListener('click', function () { p.qty--; if (p.qty < 1) cart.splice(idx, 1); save(); render(); });
      b[1].addEventListener('click', function () { p.qty++; save(); render(); });
      lines.appendChild(li);
    });
    $('[data-count]').textContent = count;
    $('#total').textContent = money(sum);
    $('#checkout').disabled = !cart.length;
  }
  function openCart() { lastFocus = document.activeElement; drawer.classList.add('show'); scrim.classList.add('show'); drawer.setAttribute('aria-hidden', 'false'); $('.x', drawer).focus(); }
  function closeCart() { drawer.classList.remove('show'); scrim.classList.remove('show'); drawer.setAttribute('aria-hidden', 'true'); msg.textContent = ''; if (lastFocus) lastFocus.focus(); }
  $$('[data-open-cart]').forEach(function (b) { b.addEventListener('click', openCart); });
  $$('[data-close-cart]').forEach(function (b) { b.addEventListener('click', closeCart); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && drawer.classList.contains('show')) closeCart(); });

  $$('[data-add]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.dataset.id, found = cart.filter(function (p) { return p.id === id; })[0];
      if (found) { found.qty++; } else { cart.push({ id: id, name: btn.dataset.name, price: parseFloat(btn.dataset.price), img: btn.dataset.img, qty: 1 }); }
      save(); render();
      var old = btn.textContent; btn.textContent = 'Добавено'; btn.classList.add('done');
      setTimeout(function () { btn.textContent = old; btn.classList.remove('done'); }, 1400);
    });
  });
  $('#checkout').addEventListener('click', function () { msg.textContent = 'Поръчките още не са включени. Това е демонстрационен сайт.'; });

  /* Помощник за избор */
  var answers = {
    slow: ['Започни с кабела', 'Стар или слаб кабел често е причината. USB-C кабелът 60 W е най-евтиното нещо, което можеш да пробваш.', '#products', 'Виж кабела'],
    crack: ['Това е за сервиза', 'Смяната на дисплей става при нас след диагностика. Остави заявка и ще ти кажем цената.', '#book', 'Запази час'],
    drop: ['Кейс и протектор', 'Магнитният кейс поема удара, а стъкленият протектор пази дисплея. Двете заедно са най-разумното.', '#products', 'Виж продуктите'],
    car: ['FM трансмитер', 'Пуска музика от телефона през радиото на колата и зарежда по време на път.', '#products', 'Виж трансмитера'],
    battery: ['Смяна на батерия', 'Ако телефонът не издържа до вечерта или се изключва сам, най-често помага нова батерия.', '#book', 'Запази час']
  };
  var answerBox = $('#answer');
  $$('[data-ask]').forEach(function (b) {
    b.addEventListener('click', function () {
      $$('[data-ask]').forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      var a = answers[b.dataset.ask];
      answerBox.innerHTML = '<h3></h3><p></p><a class="btn solid" href="' + a[2] + '"></a>';
      $('h3', answerBox).textContent = a[0];
      $('p', answerBox).textContent = a[1];
      $('a', answerBox).textContent = a[3];
    });
  });

  /* Форма за час */
  $('#book-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var f = e.target, bad = ['name', 'phone', 'model'].filter(function (n) { return !f[n].value.trim(); });
    var m = $('#book-msg');
    if (bad.length) { m.textContent = 'Попълни име, телефон и модел.'; f[bad[0]].focus(); return; }
    m.textContent = 'Това е демонстрационна форма. Заявката още не се изпраща.';
  });
  render();
})();
</script>
</body>
</html>
