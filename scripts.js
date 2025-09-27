// assets/js/scripts.js
$(document).ready(function() {
  // DataTable
  $('#usersTable').DataTable({
    "pageLength": 10,
    "lengthChange": false,
    "searching": true
  });

  // Area Chart (chart data chosen to match screenshot trend)
  var ctx = document.getElementById('areaChart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Mar 1','Mar 3','Mar 5','Mar 7','Mar 9','Mar 11','Mar 13'],
      datasets: [{
        label: 'Visitors',
        data: [10000, 30000, 18000, 32000, 30000, 34000, 40000],
        backgroundColor: 'rgba(78,115,223,0.2)',
        borderColor: 'rgba(78,115,223,1)',
        pointBackgroundColor: 'rgba(78,115,223,1)',
        fill: true
      }]
    },
    options: {
      maintainAspectRatio: false,
      scales: { xAxes:[{ gridLines:{display:false}}], yAxes:[{ticks:{beginAtZero:true}}] },
      legend: { display: false }
    }
  });

  // Bar Chart (monthly values)
  var ctx2 = document.getElementById('barChart').getContext('2d');
  new Chart(ctx2, {
    type: 'bar',
    data: {
      labels: ['January','February','March','April','May','June'],
      datasets: [{
        label: 'Revenue',
        data: [4000, 6000, 8000, 10000, 12000, 15000],
        borderWidth: 1
      }]
    },
    options: {
      maintainAspectRatio: false,
      legend:{display:false},
      scales:{yAxes:[{ticks:{beginAtZero:true}}]}
    }
  });
});
