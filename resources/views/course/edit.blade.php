<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
</head>
<body>
    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <h1>Edit Course</h1>

    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')
        <p>
            <label>Name</label><br>
            <input type="text" name="name" value="{{ old('name', $course->name) }}">
        </p>
        <p>
            <label>Description</label><br>
            <textarea name="description">{{ old('description', $course->description) }}</textarea>
        </p>
        <p>
            <label>Duration (weeks)</label><br>
            <input type="number" min="1" name="duration" value="{{ old('duration', $course->duration) }}">
        </p>
        <p>
            <label>Fee</label><br>
            <input type="number" step="0.01" min="0" name="fee" value="{{ old('fee', $course->fee) }}">
        </p>
        <p>
            <label>Difficulty</label><br>
            <select name="difficulty">
                @foreach (['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
                @endforeach
            </select>
        </p>
        <p>
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $course->is_active))>
            <label for="is_active">Active</label>
        </p>
        <button type="submit">Update Course</button>
        <a href="/courses/{{ $course->id }}">Cancel</a>
    </form>
</body>
</html>
