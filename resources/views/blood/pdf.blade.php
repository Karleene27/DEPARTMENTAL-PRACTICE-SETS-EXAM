<!DOCTYPE html>
<html>
<head><title>Blood Report</title></head>
<body>
    <h1>Blood Donation Report</h1>
    <p>Generated: {{ $date }}</p>
    <p>Total Records: {{ $totalRecords }} | Total Bags: {{ $totalBags }}</p>
    <p>Available: {{ $available }} | Used: {{ $used }} | Expired: {{ $expired }}</p>
    <table border="1" cellpadding="5">
        <thead>
            <tr><th>Type</th><th>Total</th><th>Available</th><th>Used</th><th>Expired</th></tr>
        </thead>
        <tbody>
            @foreach($summary as $type => $d)
            <tr>
                <td>{{ $type }}</td><td>{{ $d['total'] }}</td><td>{{ $d['avail'] }}</td>
                <td>{{ $d['used'] }}</td><td>{{ $d['expired'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>