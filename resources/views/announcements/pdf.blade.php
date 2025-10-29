<!DOCTYPE html>
<html>
<head>
    <title>Announcements Export</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Faculty Announcements Export</h1>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Content</th>
                <th>Category</th>
                <th>Likes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($announcements as $announcement)
            <tr>
                <td>{{ $announcement->title }}</td>
                <td>{{ $announcement->content }}</td>
                <td>{{ ucfirst($announcement->category) }}</td>
                <td>{{ $announcement->likes }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>