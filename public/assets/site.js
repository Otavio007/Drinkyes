const form = document.querySelector('#quote');
const metrics = document.querySelector('#metrics');
const preferences = document.querySelector('#preferences');
const {ga, ads, label} = metrics.dataset;
let enabled = false;
function track(event, params = {}) {
  if (enabled) window.gtag('event', event, params);
}
function enableMetrics() {
  if (enabled || !(ga || ads)) return;
  enabled = true;
  window.dataLayer = window.dataLayer || [];
  window.gtag = function () { window.dataLayer.push(arguments); };
  window.gtag('js', new Date());
  for (const id of [ga, ads].filter(Boolean)) window.gtag('config', id);
  const script = document.createElement('script');
  script.async = true;
  script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(ga || ads);
  document.head.append(script);
}
if (ga || ads) {
  preferences.hidden = false;
  const choice = localStorage.getItem('drinkyes-metrics');
  metrics.hidden = choice !== null;
  if (choice === 'yes') enableMetrics();
  preferences.onclick = () => { metrics.hidden = false; };
  document.querySelector('#accept').onclick = () => {
    localStorage.setItem('drinkyes-metrics','yes');
    metrics.hidden = true;
    enableMetrics();
  };
  document.querySelector('#deny').onclick = () => {
    localStorage.setItem('drinkyes-metrics','no');
    metrics.hidden = true;
    if (enabled) location.reload();
  };
}
document.querySelectorAll('.kit').forEach(link => link.onclick = () => {
  form.elements.kit.value = link.dataset.kit;
  track('select_item', {items:[{item_id:link.dataset.kit}]});
});
form.addEventListener('input', () => track('quote_start'), {once:true});
form.addEventListener('submit', event => {
  event.preventDefault();
  if (!form.dataset.phone) return;
  const fields = form.elements;
  const lines = ['Olá, Drinkyes! Gostaria de um orçamento corporativo.',
    'Nome: '+fields.nome.value, 'Empresa: '+fields.empresa.value,
    'Kit: '+fields.kit.selectedOptions[0].text, 'Quantidade: '+fields.quantidade.value,
    'Cidade: '+fields.cidade.value];
  if (fields.data.value) lines.push('Data desejada: '+fields.data.value.split('-').reverse().join('/'));
  track('whatsapp_click');
  if (ads && label) track('conversion',{send_to:ads+'/'+label});
  window.open('https://wa.me/'+form.dataset.phone+'?text='+encodeURIComponent(lines.join('\n')),'_blank','noopener');
});
