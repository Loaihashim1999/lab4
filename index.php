<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "nile_university_db");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Assignment 4 - Update All</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <?php 
        if(isset($_SESSION['message'])){
            echo '<div class="alert alert-success">'.$_SESSION['message'].'</div>';
            unset($_SESSION['message']);
        }
    ?>

    <div class="card">
        <div class="card-header">
            <h4>تحديث التخصصات (Update All)</h4>
        </div>
        <div class="card-body">
            
            <form action="code.php" method="POST" class="mb-4 p-3 bg-light border rounded">
                <div class="row">
                    <div class="col-md-8">
                        <label>اختر القسم الجديد للجميع:</label>
                        <select name="major_selected" class="form-control">
                            <option value="Software Engineering">Software Engineering</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Information Systems">Information Systems</option>
                            <option value="Cyber Security">Cyber Security</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <br>
                        <button type="submit" name="update_all_btn" class="btn btn-warning w-100">تحديث الكل (Update All)</button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>الاسم الكامل (FullName)</th>
                        <th>القسم (Department)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $query = "SELECT * FROM students";
                        $query_run = mysqli_query($con, $query);

                        if(mysqli_num_rows($query_run) > 0)
                        {
                            foreach($query_run as $student)
                            {
                                ?>
                                <tr>
                                    <td><?= $student['id']; ?></td>
                                    
                                    <td><?= $student['FullName']; ?></td>
                                    
                                    <td><?= $student['Department']; ?></td>
                                </tr>
                                <?php
                            }
                        }
                        else
                        {
                            echo "<tr><td colspan='3'>لا يوجد سجلات</td></tr>";
                        }
                    ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

</body>
</html>