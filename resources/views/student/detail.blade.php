<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 30px; color: #333;">

    ```
    <div
        style="max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">

        <h1
            style="background-color: green; color: white; padding: 15px; text-align: center; border-radius: 5px; margin-top: 0;">
            Student Details
        </h1>

        <div style="padding: 10px 0; border-bottom: 1px solid #eee;">
            <strong style="color: #555;">ID:</strong>
            <span style="float: right;">{{ $student->id }}</span>
        </div>

        <div style="padding: 10px 0; border-bottom: 1px solid #eee;">
            <strong style="color: #555;">Name:</strong>
            <span style="float: right;">{{ $student->name }}</span>
        </div>

        <div style="padding: 10px 0; border-bottom: 1px solid #eee;">
            <strong style="color: #555;">Email:</strong>
            <span style="float: right;">{{ $student->email }}</span>
        </div>

        <div style="padding: 10px 0; border-bottom: 1px solid #eee;">
            <strong style="color: #555;">Phone:</strong>
            <span style="float: right;">{{ $student->phone }}</span>
        </div>

        <div style="padding: 10px 0; border-bottom: 1px solid #eee;">
            <strong style="color: #555;">Address:</strong>
            <span style="float: right;">{{ $student->address ?: 'Not provided' }}</span>
        </div>

        <div style="padding: 10px 0; border-bottom: 1px solid #eee;">
            <strong style="color: #555;">Date of Birth:</strong>
            <span style="float: right;">
                {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : 'Not provided' }}
            </span>
        </div>

        <div style="display: flex; justify-content: space-between; gap: 10px; margin-top: 25px; flex-wrap: wrap;">

            <a href="/students/{{ $student->id }}/edit"
                style="background-color: green; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">
                Edit Student
            </a>

            <a href="/students"
                style="background-color: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">
                Back to Students
            </a>

        </div>

    </div>
    ```

</body>

</html>