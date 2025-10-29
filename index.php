<?php
include 'connect.php';
$result = mysqli_query($conn, "SELECT * FROM SensorData ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>⚡ Sensor Data by big1 ⚡</title>
    <style>
        body {
            background: radial-gradient(circle at center, #0a0a0a 20%, #000000 100%);
            font-family: 'Orbitron', sans-serif;
            color: #00e5ff;
            text-align: center;
            padding: 40px;
        }

        h1 {
            font-size: 2.5rem;
            letter-spacing: 2px;
            color: #f7d31e;
            text-shadow: 0 0 15px #f7d31e, 0 0 25px #00e5ff;
            margin-bottom: 30px;
        }

        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 85%;
            max-width: 1000px;
            background: rgba(15, 15, 15, 0.8);
            box-shadow: 0 0 25px #00e5ff, 0 0 15px #111 inset;
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border: 1px solid #00e5ff;
            color: #e0e0e0;
        }

        th {
            background: linear-gradient(90deg, #002b36, #004d63);
            text-transform: uppercase;
            font-size: 1rem;
            color: #f7d31e;
            text-shadow: 0 0 10px #f7d31e;
        }

        tr:nth-child(even) {
            background: rgba(0, 50, 70, 0.3);
        }

        tr:hover {
            background: rgba(0, 229, 255, 0.15);
            transform: scale(1.02);
            transition: 0.2s;
        }

        footer {
            margin-top: 40px;
            color: #888;
            font-size: 0.9rem;
        }

        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800&display=swap');
    </style>
</head>
<body>
    <h1>⚙️ SENSOR DATA BY big1 ⚙️</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Sensor</th>
            <th>Location</th>
            <th>Category</th>
            <th>Distance (cm)</th>
            <th>Created At</th>
        </tr>

        <?php while($row = mysqli_fetch_array($result)) : ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['sensor']; ?></td>
            <td><?php echo $row['location']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td><?php echo $row['distance']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <footer>
        ⚡ Powered by Cybertron Tech | Built by Nuttawut ⚡
    </footer>
</body>
</html>
