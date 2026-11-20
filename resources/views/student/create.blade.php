<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 30px; color: #333;">

    ```
    <div
        style="max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">

        <h1
            style="background-color: green; color: white; padding: 15px; text-align: center; border-radius: 5px; margin-top: 0;">
            Create Student A
        </h1>

        <form action="/students" method="POST">
            @csrf

            <div style="margin-bottom: 20px;">
                <label for="name" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Name
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px;"
                    required>

                @error('name')
                    <p style="color: red; font-size: 14px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Email
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px;"
                    required>

                @error('email')
                    <p style="color: red; font-size: 14px;">{{ $message }} h</p>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="phone" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Phone
                </label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px;"
                    required>

                @error('phone')
                    <p style="color: red; font-size: 14px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="address" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Address
                </label>
                <textarea id="address" name="address"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; min-height: 80px;">{{ old('address') }}</textarea>

                @error('address')
                    <p style="color: red; font-size: 14px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 25px;">
                <label for="date_of_birth" style="display: block; margin-bottom: 8px; font-weight: bold;">
                    Date of Birth
                </label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}"
                    style="width: 100%; padding: 12px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px;">

                @error('date_of_birth')
                    <p style="color: red; font-size: 14px;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                style="width: 100%; padding: 13px; background-color: green; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
                Create Student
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