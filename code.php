<?php
session_start();

// الاتصال بنفس قاعدة البيانات الظاهرة في الصورة
$con = mysqli_connect("localhost", "root", "", "nile_university_db");

if(!$con){
    die("Connection Failed: " . mysqli_connect_error());
}

if(isset($_POST['update_all_btn']))
{
    $new_department = $_POST['major_selected'];

    // التعديل هنا: نحدث عمود Department لأنه هو الذي يحتوي على التخصصات
    $query = "UPDATE students SET Department = '$new_department' ";
    
    $query_run = mysqli_query($con, $query);

    if($query_run)
    {
        $_SESSION['message'] = "تم تحديث القسم (Department) لجميع الطلاب بنجاح!";
        header("Location: index.php");
        exit(0);
    }
    else
    {
        $_SESSION['message'] = "حدث خطأ: " . mysqli_error($con);
        header("Location: index.php");
        exit(0);
    }
}
?>