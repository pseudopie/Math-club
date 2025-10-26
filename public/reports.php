<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['tutor_id'])) {
    header('Location: tutor_login.php');
    exit;
}

$students = $pdo->query('SELECT id, first_name, last_name FROM users ORDER BY first_name, last_name')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Performance reports · Math Mentor Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="tutor_dashboard.php">Math Mentor Hub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="tutor_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
    <h2 class="fw-semibold mb-4">Student performance reports</h2>
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <form id="report-form" class="row g-3 align-items-center">
                <div class="col-md-6">
                    <label class="form-label" for="student_id">Select student</label>
                    <select class="form-select" id="student_id" name="student_id" required>
                        <option value="">Choose a student…</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= $student['id'] ?>"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 mt-3 mt-md-0">Generate report</button>
                </div>
            </form>
            <div id="chart-container" class="mt-4" style="min-height: 360px;">
                <p class="text-muted">Choose a student to display their status breakdown.</p>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
google.charts.load('current', {packages:['corechart']});
$('#report-form').on('submit', function (event) {
    event.preventDefault();
    const studentId = $('#student_id').val();
    if (!studentId) {
        return;
    }
    $('#chart-container').html('<p class="text-muted">Loading report…</p>');
    $.getJSON('chart_data.php', {student_id: studentId}, function (data) {
        if (!data.ok) {
            $('#chart-container').html('<div class="alert alert-danger">' + (data.error ?? 'Could not load report.') + '</div>');
            return;
        }
        google.charts.setOnLoadCallback(function () {
            const chartData = google.visualization.arrayToDataTable(data.rows);
            const chart = new google.visualization.PieChart(document.getElementById('chart-container'));
            chart.draw(chartData, {
                title: 'Task status overview',
                pieHole: 0.4,
                pieSliceText: 'value',
                chartArea: {width: '90%', height: '80%'},
                slices: {
                    0: {color: '#28a745'},
                    1: {color: '#ffc107'},
                    2: {color: '#dc3545'},
                    3: {color: '#6c757d'}
                }
            });
        });
    }).fail(function () {
        $('#chart-container').html('<div class="alert alert-danger">Could not contact the server.</div>');
    });
});
</script>
</body>
</html>
