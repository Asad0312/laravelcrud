<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(to right, #2c3e50, #4a6491);
            color: white;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .header h1 {
            font-size: 2.5rem;
            font-weight: 600;
            margin: 0;
        }
        
        .add-btn {
            background: #27ae60;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }
        
        .add-btn:hover {
            background: #219653;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
            text-decoration: none;
            color: white;
        }
        
        .add-btn::before {
            content: "+";
            font-size: 20px;
        }
        
        .table-container {
            padding: 30px;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 800px;
        }
        
        thead {
            background: linear-gradient(to right, #3498db, #2980b9);
        }
        
        thead th {
            color: white;
            font-weight: 600;
            padding: 18px 15px;
            text-align: left;
            font-size: 16px;
            border: none;
        }
        
        thead th:first-child {
            border-top-left-radius: 8px;
        }
        
        thead th:last-child {
            border-top-right-radius: 8px;
        }
        
        tbody tr {
            transition: all 0.2s ease;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tbody tr:nth-child(odd) {
            background-color: white;
        }
        
        tbody tr:hover {
            background-color: #e3f2fd;
            transform: scale(1.005);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        tbody td {
            padding: 16px 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #333;
            font-size: 15px;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn-update, .btn-delete {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            min-width: 80px;
        }
        
        .btn-update {
            background: #f39c12;
            color: white;
        }
        
        .btn-update:hover {
            background: #e67e22;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(243, 156, 18, 0.2);
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c0392b;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(231, 76, 60, 0.2);
        }
        
        .no-data {
            text-align: center;
            padding: 50px;
            color: #7f8c8d;
            font-size: 18px;
        }
        
        .footer {
            text-align: center;
            padding: 20px;
            color: #7f8c8d;
            font-size: 14px;
            border-top: 1px solid #eee;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                padding: 20px;
                text-align: center;
                justify-content: center;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .table-container {
                padding: 15px;
            }
            
            thead th, tbody td {
                padding: 12px 10px;
                font-size: 14px;
            }
            
            .btn-update, .btn-delete {
                padding: 6px 12px;
                font-size: 13px;
                min-width: 70px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px 10px;
            }
            
            .header h1 {
                font-size: 1.8rem;
            }
            
            .add-btn {
                padding: 10px 20px;
                font-size: 15px;
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student Records</h1>
            <a href="register" class="add-btn">Add New Student</a>
        </div>
        
        <div class="table-container">
            @if(isset($result) && count($result) > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Age</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result as $row)
                    <tr>
                        <td>{{$row->id}}</td>
                        <td>{{$row->Name}}</td>
                        <td>{{$row->Course}}</td>
                        <td>{{$row->Age}}</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-update">Update</button>
                                <button class="btn-delete">Delete</button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="no-data">
                <p>No student records found. Add your first student!</p>
                <a href="register" class="add-btn" style="margin-top: 20px;">Add Student</a>
            </div>
            @endif
        </div>
        
        <div class="footer">
            <p>Total Students: {{ isset($result) ? count($result) : 0 }}</p>
        </div>
    </div>
</body>
</html>