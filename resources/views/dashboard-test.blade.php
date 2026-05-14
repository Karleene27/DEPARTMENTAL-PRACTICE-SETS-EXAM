<!DOCTYPE html>
<html>
<head><title>Dashboard Test</title></head>
<body>
    <h1>Blood Summary</h1>
    <?php
        $records = \App\Models\Blood::count();
        $bags = \App\Models\Blood::sum('bags');
        $available = \App\Models\Blood::where('status','available')->sum('bags');
    ?>
    <p>Total Records: <?php echo $records; ?></p>
    <p>Total Bags: <?php echo $bags; ?></p>
    <p>Available: <?php echo $available; ?></p>
</body>
</html>