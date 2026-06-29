<?php
require 'student.php';
$student = new Student();

if (isset($_POST['action'])) {
    if($_POST['action'] == 'fetch'){
        $data = $student->all();
        foreach ($data as $row) {
           
            echo "
            <tr>
                <td>{$row['name']}</td>
                <td>{$row['course']}</td>
                <td>
                    <button class='btn btn-sm btn-warning edit' 
                        data-id='{$row['id']}'
                        data-name='{$row['name']}'
                        data-course='{$row['course']}'>Edit</button>
                    <button class='btn btn-sm btn-danger delete'
                        data-id='{$row['id']}'>Delete</button>
                </td>        
            </tr>";
        }
        exit;
    }

    if($_POST['action'] == 'store'){
        $student->store($_POST['name'], $_POST['course']);
        exit;
    }

    if($_POST['action'] == 'update'){
        $student->update($_POST['id'], $_POST['name'], $_POST['course']);
        exit;
    }
    if($_POST['action'] == 'delete'){
        $student->delete($_POST['id']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Crud</title>
    <link href="../bootstrap.css" rel="stylesheet">
</head>
<body class="container py-4">
    <h2>STUDENT CRUD</h2>
    <h3>Welcome Student!</h3>
    <div>
       
        <form id="studForm" class="mb-3">
            <input type="hidden" id="id">
            <input type="text" id="name" placeholder="Enter your name" class="form-control mb-2" required>
            <input type="text" id="course" placeholder="Enter your course" class="form-control mb-2" required>
            <button type="submit" class="btn btn-primary w-100">Save</button>
        </form>
    </div>
<table class="table table-bordered">
    <thead>
        <tr class="text-center">
            <th>Full Name</th>
            <th>Course</th>            
            <th width="150">Action</th>            
        </tr>
    </thead>
    <tbody id="studinfo"></tbody>
</table>


<script src="../jsquery.js"></script>
<script>
    const base_url = '';
</script>

<script>
function loadData() {
    $.ajax({
        url: base_url + 'index.php',
        type: 'POST',
        data: {
            action: 'fetch'
        },
        success: function (result){
            $('#studinfo').html(result);
        }
    });
}

loadData();

$('#studForm').on('submit', function (e) {
    e.preventDefault();

    let action = $('#id').val() ? 'update' : 'store';

    $.ajax({
        url: base_url + 'index.php',
        type: 'POST',
        data: { 
            action: action,
            id: $('#id').val(),
            name: $('#name').val(),
            course: $('#course').val()
        },
        success: function() {
            $('#studForm')[0].reset();
            $('#id').val('');
            loadData();
        }
    });
});

$(document).on('click', '.edit', function () {
    $('#id').val($(this).data('id'));
    $('#name').val($(this).data('name'));
    $('#course').val($(this).data('course'));
});

$(document).on('click', '.delete', function () {
    if (confirm('Delete this record?')) {
        $.ajax({
            url: base_url + 'index.php',
            type: 'POST',
            data: {
                action: 'delete',
                id: $(this).data('id')
            },
            success: function () {
                loadData();
            }   
        });
    }
});
</script>
</body>
</html>
