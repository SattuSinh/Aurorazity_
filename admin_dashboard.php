<?php
session_start();

// Example: Simple admin check (replace with your login system)
if(!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true){
    die("Access denied!");
}

// DB connection
$conn = new mysqli("localhost", "root", "", "your_database");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch scores data
$sql = "SELECT user_name, score, created_at FROM scores ORDER BY created_at DESC LIMIT 20";
$result = $conn->query($sql);

$scores = [];
$labels = [];
while($row = $result->fetch_assoc()){
    $scores[] = $row['score'];
    $labels[] = $row['user_name'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; padding:20px; }
        .chart-container { width: 80%; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>Admin Dashboard</h1>

    <div class="chart-container">
        <canvas id="scoreChart"></canvas>
    </div>

    <h2>Recent Scores</h2>
    <table>
        <tr>
            <th>User</th>
            <th>Score</th>
            <th>Date</th>
        </tr>
        <?php
        $result->data_seek(0); // reset pointer
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['user_name']}</td>
                    <td>{$row['score']}</td>
                    <td>{$row['created_at']}</td>
                  </tr>";
        }
        ?>
    </table>

    <script>
        const ctx = document.getElementById('scoreChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Scores',
                    data: <?php echo json_encode($scores); ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)'
                }]
            }
        });
    </script>
</body>
</html>
