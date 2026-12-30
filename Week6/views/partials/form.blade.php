<form method="post" enctype="multipart/form-data">

    <label for="CourseName">Course Name</label>
    <input type="text" id="CourseName" name="CourseName" value="{{ $CourseName }}">

    <label for="Image">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="Image" name="Image" accept="image/jpeg,image/png,image/webp">

    <label for="Description">Description</label>
    <input type="text" id="Description" name="Description" value="{{ $Description }}">

    <label for="CourseLevel">Course Level</label>
    <select name="CourseLevel" id="CourseLevel" required>
        <option value="">Select Course Level</option>
        <option value="Easy" {{($_POST['CourseLevel'] ?? '') === 'Easy' ? 'selected' : '' }}>Easy</option>
        <option value="Medium" {{ ($_POST['CourseLevel'] ?? '') === 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Hard" {{ ($_POST['CourseLevel'] ?? '') === 'Hard' ? 'selected' : '' }}>Hard</option>
    </select>

    <label for="CourseLength">Course Length</label>
    <input type="text" id="CourseLength" name="CourseLength" value="{{ $CourseLength }}">
    
    <button type="submit">Add</button>
</form>