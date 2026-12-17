<!doctype html>
<html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Каталог автоматики · учебное демо</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f6fa;color:#172447;font:16px/1.5 system-ui,sans-serif}
main{width:min(920px,94%);margin:56px auto}h1{font-size:clamp(2rem,6vw,4rem);line-height:1.04;margin:.25em 0}
.kicker{color:#2958ae;font-weight:700;letter-spacing:.08em}form,nav{display:flex;flex-wrap:wrap;gap:14px;align-items:end;margin:24px 0}
label{display:grid;gap:4px}label.check{display:flex;align-items:center;padding:10px 0}button,select{font:inherit;border:1px solid #8a9fc5;border-radius:8px;padding:8px 12px;color:#172447;background:#fff}
button:enabled{cursor:pointer}button:disabled{opacity:.5}#items{list-style:none;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px}
li{background:#fff;border:1px solid #d5dfef;border-radius:14px;padding:18px}li strong,li span{display:block}li span{color:#435675;margin-top:8px}
</style></head>
<body><main>
<div class="kicker">PHP · УЧЕБНОЕ ДЕМО</div>
<h1>Каталог автоматики</h1>
<p>Демо-данные: датчики, контроллеры и реле. Фильтры запрашивают данные через JSON API.</p>
<form id="filters">
<label>Категория<select name="category"><option value="">Все</option><option value="sensor">Датчики</option><option value="controller">Контроллеры</option><option value="relay">Реле</option></select></label>
<label class="check"><input type="checkbox" name="in_stock" value="1"> Только в наличии</label>
<button>Применить</button>
</form>
<p id="status" role="status" aria-live="polite"></p>
<ul id="items"></ul>
<nav aria-label="Страницы каталога"><button id="prev" disabled>Назад</button><button id="next" disabled>Далее</button></nav>
<noscript>Для интерфейса нужен JavaScript. Данные доступны по <a href="api.php">JSON API</a>.</noscript>
</main><script>
const form = document.querySelector('#filters');
const status = document.querySelector('#status');
const list = document.querySelector('#items');
const prev = document.querySelector('#prev');
const next = document.querySelector('#next');
let generation = 0, page = 1;
async function load(target) {
  const request = ++generation;
  prev.disabled = next.disabled = true;
  status.textContent = 'Загрузка…';
  list.replaceChildren();
  const params = new URLSearchParams(new FormData(form));
  params.set('page', target);
  params.set('per_page', 3);
  try {
    const response = await fetch('api.php?' + params);
    if (!response.ok) throw new Error('HTTP ' + response.status);
    const result = await response.json();
    if (request !== generation) return;
    page = result.page;
    for (const item of result.items) {
      const row = document.createElement('li');
      const name = document.createElement('strong');
      const stock = document.createElement('span');
      name.textContent = item.name;
      stock.textContent = item.quantity ? 'В наличии: ' + item.quantity : 'Нет в наличии';
      row.append(name, stock);
      list.append(row);
    }
    const pages = Math.ceil(result.total / result.per_page);
    status.textContent = result.total ? 'Найдено: ' + result.total + ' · Страница ' + page + ' из ' + pages : 'Ничего не найдено';
    prev.disabled = page <= 1;
    next.disabled = page >= pages;
  } catch {
    if (request === generation) status.textContent = 'Не удалось загрузить каталог. Нажмите «Применить», чтобы повторить.';
  }
}
form.addEventListener('submit', event => { event.preventDefault(); load(1); });
prev.addEventListener('click', () => load(page - 1));
next.addEventListener('click', () => load(page + 1));
load(1);
</script></body></html>
