<?php

//database_connection.php

error_reporting(0);
ini_set('display_errors', 0);

$connect = new PDO("mysql:host=localhost;dbname=attendance","root","root@123");

$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost') . '/';
if (isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/student-attendance-system-in-php-using-ajax/') !== false) {
    $base_url .= 'student-attendance-system-in-php-using-ajax/';
}

function get_total_records($connect, $table_name)
{
	$query = "SELECT * FROM $table_name";
	$statement = $connect->prepare($query);
	$statement->execute();
	return $statement->rowCount();
}

function load_Class1_list($connect)
{
	$query = "
	SELECT * FROM tbl_Class1 ORDER BY Class1_name ASC
	";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	$output = '';
	foreach($result as $row)
	{
		$output .= '<option value="'.$row["Class1_id"].'">'.$row["Class1_name"].'</option>';
	}
	return $output;
}

function get_attendance_percentage($connect, $student_id)
{
	$query = "
	SELECT 
		ROUND((SELECT COUNT(*) FROM tbl_attendance 
		WHERE attendance_status = 'Present' 
		AND student_id = '".$student_id."') 
	* 100 / COUNT(*)) AS percentage FROM tbl_attendance 
	WHERE student_id = '".$student_id."'
	";

	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		if($row["percentage"] > 0)
		{
			return $row["percentage"] . '%';
		}
		else
		{
			return 'NA';
		}
	}
}

function Get_student_name($connect, $student_id)
{
	$query = "
	SELECT student_name FROM tbl_student 
	WHERE student_id = '".$student_id."'
	";

	$statement = $connect->prepare($query);

	$statement->execute();

	$result = $statement->fetchAll();

	foreach($result as $row)
	{
		return $row["student_name"];
	}
}

function Get_student_Class1_name($connect, $student_id)
{
	$query = "
	SELECT tbl_Class1.Class1_name FROM tbl_student 
	INNER JOIN tbl_Class1 
	ON tbl_Class1.Class1_id = tbl_student.student_Class1_id 
	WHERE tbl_student.student_id = '".$student_id."'
	";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		return $row['Class1_name'];
	}
}

function Get_student_teacher_name($connect, $student_id)
{
	$query = "
	SELECT tbl_teacher.teacher_name 
	FROM tbl_student 
	INNER JOIN tbl_Class1 
	ON tbl_Class1.Class1_id = tbl_student.student_Class1_id 
	INNER JOIN tbl_teacher 
	ON tbl_teacher.teacher_Class1_id = tbl_Class1.Class1_id 
	WHERE tbl_student.student_id = '".$student_id."'
	";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		return $row["teacher_name"];
	}
}

function Get_Class1_name($connect, $Class1_id)
{
	$query = "
	SELECT Class1_name FROM tbl_Class1 
	WHERE Class1_id = '".$Class1_id."'
	";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		return $row["Class1_name"];
	}
}

?>