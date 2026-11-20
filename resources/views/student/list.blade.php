<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 20px; color: #333;">

    <h1 style="background-color: green; color: white; padding: 20px; border-radius: 5px;">
        Student Management
    </h1>

    @if (session('success'))
        <p style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 5px;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('students.create') }}"
        style="display: inline-block; background-color: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-bottom: 20px;">
        Create Student
    </a>

    <table border="1" cellpadding="10"
        style="width: 100%; border-collapse: collapse; background-color: white; border-color: #ddd;">

        <thead style="background-color: #343a40; color: white;">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>

                    <td>
                        <a href="{{ route('students.show', $student->id) }}" style="color: #007bff; text-decoration: none;">
                            View
                        </a>

                        |

                        <a href="{{ route('students.edit', $student->id) }}" style="color: #28a745; text-decoration: none;">
                            Edit
                        </a>

                        <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                            style="display: inline; margin-left: 5px;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                style="background-color: #dc3545; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer;"
                                onclick="return confirm('Are you sure you want to delete this student?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #777;">
                        No students found.
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

</body>

</html>