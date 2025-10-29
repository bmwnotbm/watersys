<?php
include 'connect.php';

$sql = "SELECT created_at, device, distance, level 
        FROM SensorData 
        ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

// Pivot ข้อมูล
$table = [];
while ($row = mysqli_fetch_assoc($result)) {
    $time = date("H:i", strtotime($row['created_at']));
    $device = $row['device'];
    $table[$time][$device]['distance'] = $row['distance'];
    $table[$time][$device]['level'] = $row['level'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sensor Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* ฟอนต์ใหม่: Roboto หรือ fallback เป็น sans-serif */
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

body {
    background: #fafafa;
    font-family: 'Roboto', sans-serif;
    color: #333;
}
h2 {
    text-align: center;
    margin: 30px 0;
    font-weight: 500;
}
.table {
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}
.table th {
    background: #f5f5f5;
    font-weight: 700; /* ตัวหนา */
    border: none;
}
.table td {
    border-top: none;
    font-weight: 400; /* ปกติ */
}
.badge-low { background-color: #4CAF50; }
.badge-medium { background-color: #FF9800; }
.badge-high { background-color: #F44336; }
.badge-full { background-color: #34d0ffff; }
</style>
</head>
<body>

<div class="container">
    <h2>📡 WATER SYSTEM</h2>
    <div class="table-responsive">
        <table class="table text-center align-middle">
            <thead>
                <tr>
                    <th>TIME</th>
                    <th>ESP32-A</th><th>A Level</th>
                    <th>ESP32-B</th><th>B Level</th>
                    <th>ESP32-C</th><th>C Level</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($table as $time => $values) { ?>
                <tr>
                    <td><?= $time ?></td>

                    <td><?= $values['ESP32-A']['distance'] ?? '-' ?> cm</td>
                    <td>
                        <?php 
                        $level = $values['ESP32-A']['level'] ?? '-';
                        if($level != '-') echo '<span class="badge badge-'.strtolower($level).'">'.$level.'</span>';
                        else echo '-';
                        ?>
                    </td>

                    <td><?= $values['ESP32-B']['distance'] ?? '-' ?> cm</td>
                    <td>
                        <?php 
                        $level = $values['ESP32-B']['level'] ?? '-';
                        if($level != '-') echo '<span class="badge badge-'.strtolower($level).'">'.$level.'</span>';
                        else echo '-';
                        ?>
                    </td>

                    <td><?= $values['ESP32-C']['distance'] ?? '-' ?> cm</td>
                    <td>
                        <?php 
                        $level = $values['ESP32-C']['level'] ?? '-';
                        if($level != '-') echo '<span class="badge badge-'.strtolower($level).'">'.$level.'</span>';
                        else echo '-';
                        ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
