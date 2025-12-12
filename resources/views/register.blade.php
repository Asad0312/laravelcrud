<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
    <div class="card">
        <div class="form-header">
            <h1>Register</h1>
            <p>Fill in your information below</p>
        </div>
        
        <div class="form-body">
            <form action="view" method="post">
                @csrf
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" placeholder="Enter your Name" name="txtname" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Course</label>
                    <input type="text" class="form-control" placeholder="Enter your Course" name="txtcourse" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Age</label>
                    <input type="number" class="form-control" placeholder="Enter your Age" name="txtage" min="16" max="60" required>
                </div>
                
                <button type="submit" class="btn">Submit Registration</button>
            </form>
        </div>
    </div>
    
    <a href="fetch" class="data-link">Show Registered Data</a>
</body>
</html>