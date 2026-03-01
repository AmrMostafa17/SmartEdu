<!-- app/views/layout/footer.php -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom JS -->
    <script src="<?= URL ?>/assets/js/main.js"></script>
    
    <?php if(isset($chartData)): ?>
    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        const myChart = new Chart(ctx, {
            type: '<?= $chartData['type'] ?? 'bar' ?>',
            data: {
                labels: <?= json_encode($chartData['labels'] ?? []) ?>,
                datasets: [{
                    label: '<?= $chartData['label'] ?? 'Data' ?>',
                    data: <?= json_encode($chartData['values'] ?? []) ?>,
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>