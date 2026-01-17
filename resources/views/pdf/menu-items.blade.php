<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Menu Items Export</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4f46e5;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .header-info {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f3f4f6;
        }
    </style>
</head>
<body>
    <h1>Menu Items Report</h1>
    
    <div class="header-info">
        <p><strong>Generated:</strong> {{ now()->format('F d, Y h:i A') }}</p>
        @if($search)
            <p><strong>Search:</strong> {{ $search }}</p>
        @endif
        @if($category)
            <p><strong>Category:</strong> {{ $category->name }}</p>
        @endif
        <p><strong>Total Records:</strong> {{ $menuItems->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item Code</th>
                <th>Name</th>
                <th>Category</th>
                <th>Meal Type</th>
                <th>Price</th>
                <th>Available</th>
                <th>Prep Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menuItems as $item)
                <tr>
                    <td>{{ $item->item_code }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name ?? 'Uncategorized' }}</td>
                    <td>{{ $item->meal_type }}</td>
                    <td>₱{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->is_available ? 'Yes' : 'No' }}</td>
                    <td>{{ $item->prep_time_minutes ? $item->prep_time_minutes . ' min' : '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">No menu items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
