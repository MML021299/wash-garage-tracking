<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Initialize sidebar state
    if (window.innerWidth < 768 && typeof window.toggleSidebar === 'function') {
      window.toggleSidebar(false);
    }

    // DOM Elements
    const ctx = document.getElementById('salesChart').getContext('2d');
    const periodRadios = document.querySelectorAll('input[name="period"]');
    const chartDate = document.getElementById('chartDate');
    const refreshBtn = document.getElementById('refreshBtn');

    // Chart instance
    let salesChart = null;

    // Color palette
    const colors = {
      primary: '#4f8cff',
      primaryLight: 'rgba(79, 140, 255, 0.1)',
      primaryGradient: 'rgba(79, 140, 255, 0.4)',
      secondary: '#22c55e',
      danger: '#ef4444',
      warning: '#f59e0b'
    };

    // Initialize chart
    function initChart(labels, data, counts) {
      if (salesChart) {
        salesChart.destroy();
      }

      salesChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'Revenue (₱)',
            data: data,
            borderColor: colors.primary,
            backgroundColor: colors.primaryGradient,
            borderWidth: 3,
            pointBackgroundColor: colors.primary,
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
            fill: true,
            tension: 0.4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: true,
              position: 'top',
              labels: {
                usePointStyle: true,
                pointStyle: 'circle',
                padding: 20
              }
            },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return '₱' + context.parsed.y.toFixed(2);
                },
                afterBody: function(tooltipItems) {
                  const index = tooltipItems[0].dataIndex;
                  if (counts && counts[index] !== undefined) {
                    return 'Transactions: ' + counts[index];
                  }
                  return '';
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function(value) {
                  return '₱' + value.toFixed(0);
                }
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          },
          interaction: {
            intersect: false,
            mode: 'index'
          }
        }
      });
    }

    // Update chart summary
    function updateSummary(data, counts, period, date) {
      const totalSales = data.reduce((sum, val) => sum + val, 0);
      const totalTransactions = counts.reduce((sum, val) => sum + val, 0);
      const average = totalTransactions > 0 ? totalSales / totalTransactions : 0;

      document.getElementById('chartTotalSales').textContent = '₱' + totalSales.toFixed(2);
      document.getElementById('chartTotalTransactions').textContent = totalTransactions;
      document.getElementById('chartAverage').textContent = '₱' + average.toFixed(2);

      // Update period label
      const periodLabels = {
        'daily': 'Today',
        'weekly': 'This Week',
        'monthly': 'This Month'
      };
      document.getElementById('chartPeriodLabel').textContent = periodLabels[period] || period;
    }

    // Fetch chart data
    async function fetchChartData(period, date) {
      try {
        // Show loading state
        const chartContainer = document.querySelector('.chart-container');
        chartContainer.style.opacity = '0.6';

        const url = `/analytics/chart-data?period=${period}&date=${date}`;
        const response = await fetch(url);

        if (!response.ok) {
          throw new Error('Failed to fetch chart data');
        }

        const result = await response.json();

        if (result.success) {
          initChart(result.labels, result.data, result.counts);
          updateSummary(result.data, result.counts, result.period, result.date);
        } else {
          showError(result.message || 'Failed to load chart data');
        }
      } catch (error) {
        console.error('Error fetching chart data:', error);
        showError('An error occurred while loading chart data');
      } finally {
        const chartContainer = document.querySelector('.chart-container');
        chartContainer.style.opacity = '1';
      }
    }

    // Handle period change
    function handlePeriodChange() {
      const selectedPeriod = document.querySelector('input[name="period"]:checked');
      if (selectedPeriod) {
        const date = chartDate.value || new Date().toISOString().split('T')[0];
        fetchChartData(selectedPeriod.value, date);
      }
    }

    // Handle date change
    function handleDateChange() {
      const selectedPeriod = document.querySelector('input[name="period"]:checked');
      if (selectedPeriod) {
        fetchChartData(selectedPeriod.value, chartDate.value);
      }
    }

    // Event listeners
    periodRadios.forEach(radio => {
      radio.addEventListener('change', handlePeriodChange);
    });

    chartDate.addEventListener('change', handleDateChange);

    refreshBtn.addEventListener('click', function() {
      const selectedPeriod = document.querySelector('input[name="period"]:checked');
      if (selectedPeriod) {
        fetchChartData(selectedPeriod.value, chartDate.value);
      }
    });

    // Show snackbar function (reuse from transactions page)
    function showSnackbar(message, type = 'info', title = '') {
      const container = document.getElementById('snackbarContainer');
      if (!container) {
        // Create container if it doesn't exist
        const newContainer = document.createElement('div');
        newContainer.id = 'snackbarContainer';
        newContainer.className = 'snackbar-container';
        document.body.appendChild(newContainer);
      }

      const icons = {
        success: '✅',
        error: '❌',
        warning: '⚠️',
        info: 'ℹ️'
      };

      const titles = {
        success: 'Success',
        error: 'Error',
        warning: 'Warning',
        info: 'Information'
      };

      const finalTitle = title || titles[type] || 'Notification';
      const icon = icons[type] || 'ℹ️';

      const snackbar = document.createElement('div');
      snackbar.className = `snackbar snackbar-${type}`;
      snackbar.innerHTML = `
        <div class="snackbar-icon">${icon}</div>
        <div class="snackbar-content">
          <div class="snackbar-title">${finalTitle}</div>
          <div class="snackbar-message">${message}</div>
        </div>
        <button class="snackbar-close" aria-label="Close notification">&times;</button>
        <div class="snackbar-progress">
          <div class="snackbar-progress-bar" style="width: 100%;"></div>
        </div>
      `;

      const containerElement = document.getElementById('snackbarContainer');
      containerElement.appendChild(snackbar);

      requestAnimationFrame(() => {
        snackbar.classList.add('show');
      });

      const closeBtn = snackbar.querySelector('.snackbar-close');
      closeBtn.addEventListener('click', function() {
        removeSnackbar(snackbar);
      });

      let timeLeft = 5000;
      const interval = 50;
      const progressBar = snackbar.querySelector('.snackbar-progress-bar');
      const progressInterval = setInterval(() => {
        timeLeft -= interval;
        if (timeLeft <= 0) {
          clearInterval(progressInterval);
          removeSnackbar(snackbar);
        } else {
          const percentage = (timeLeft / 5000) * 100;
          progressBar.style.width = `${percentage}%`;
        }
      }, interval);

      snackbar.dataset.interval = progressInterval;
    }

    function removeSnackbar(snackbar) {
      if (!snackbar || snackbar.dataset.removing === 'true') return;
      snackbar.dataset.removing = 'true';

      if (snackbar.dataset.interval) {
        clearInterval(parseInt(snackbar.dataset.interval));
      }

      snackbar.classList.remove('show');
      snackbar.classList.add('hiding');

      setTimeout(() => {
        if (snackbar.parentNode) {
          snackbar.parentNode.removeChild(snackbar);
        }
      }, 400);
    }

    function showError(message, title = 'Error') {
      showSnackbar(message, 'error', title);
    }

    function showInfo(message, title = 'Information') {
      showSnackbar(message, 'info', title);
    }

    // Load initial chart data
    const initialPeriod = document.querySelector('input[name="period"]:checked');
    if (initialPeriod) {
      fetchChartData(initialPeriod.value, chartDate.value);
    }

    // Refresh data every 5 minutes
    setInterval(function() {
      const selectedPeriod = document.querySelector('input[name="period"]:checked');
      if (selectedPeriod && !document.hidden) {
        fetchChartData(selectedPeriod.value, chartDate.value);
      }
    }, 300000);

    // Handle window resize
    let resizeTimeout;
    window.addEventListener('resize', function() {
      clearTimeout(resizeTimeout);
      resizeTimeout = setTimeout(function() {
        if (salesChart) {
          salesChart.resize();
        }
      }, 200);
    });
  });
</script>

</html>