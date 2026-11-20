<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 30px; color: #333;">

    ```
    <div
        style="max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">

        <h1
            style="background-color: green; color: white; padding: 15px; text-align: center; border-radius: 5px; margin-top: 0;">
            Edit Student
        </h1>

        @if($errors->any())
            <div
                style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px;">

                <h3 style="margin-top: 0;">Please fix the following errors:</h3>

                <ul style="margin-bottom: 0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <form action="/students/{{ $student->id }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Name
                </label>

                <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px;"
                    required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Email
                </label>

                <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px;"
                    required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="phone" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Phone
                </label>

                <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px;"
                    required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="address" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Address
                </label>

                <textarea id="address" name="address"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; min-height: 80px;">{{ old('address', $student->address) }}</textarea>
            </div>

            <div style="margin-bottom: 25px;">
                <label for="date_of_birth" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Date of Birth
                </label>

                <input type="date" id="date_of_birth" name="date_of_birth"
                    value="{{ old('date_of_birth', $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px;">
            </div>

            <button type="submit"
                style="width: 100%; padding: 13px; background-color: green; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
                Update Student
            </button>

        </form>

        <div style="text-align: center; margin-top: 20px;">
            <a href="/students" style="color: #007bff; text-decoration: none;">
                Back to Students
            </a>
        </div>

    </div>
    ```

</body>

</html>