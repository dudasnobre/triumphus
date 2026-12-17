// npm i chart.js ; em resources/js/app.js adicione:  import './chart';
import Chart from 'chart.js/auto';

const el = document.getElementById('chart');
if (el) {
  fetch(el.dataset.url, { headers: { Accept: 'application/json' } })
    .then(r => r.json())
    .then(d => new Chart(el, {
      type: 'bar',
      data: { labels: d.labels, datasets: [{ label: 'Pontos', data: d.points, backgroundColor: '#f2536d' }] },
      options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0, color: '#a29587' } }, x: { ticks: { color: '#a29587' } } } },
    }));
}
