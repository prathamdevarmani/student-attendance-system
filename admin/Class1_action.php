<?php

//Class1_action.php

include('database_connection.php');

session_start();
if(!isset($_SESSION["admin_id"]))
{
	exit("Access Denied");
}

$output = '';

if(isset($_POST["action"]))
{
	if($_POST["action"] == "fetch")
	{
		$query = "SELECT * FROM tbl_Class1 ";
		if(isset($_POST["search"]["value"]))
		{
			$query .= 'WHERE Class1_name LIKE "%'.$_POST["search"]["value"].'%" ';
		}
		if(isset($_POST["order"]) && !empty($_POST["order"]))
		{
			$query .= 'ORDER BY '.$_POST['order']['0']['column'].' '.$_POST['order']['0']['dir'].' ';
		}
		else
		{
			$query .= 'ORDER BY Class1_id DESC ';
		}
		if($_POST["length"] != -1)
		{
			$query .= 'LIMIT ' . $_POST['start'] . ', ' . $_POST['length'];
		}

		$statement = $connect->prepare($query);
		$statement->execute();
		$result = $statement->fetchAll();
		$data = array();
		$filtered_rows = $statement->rowCount();
		foreach($result as $row)
		{
			$sub_array = array();
			$sub_array[] = $row["Class1_name"];
			$sub_array[] = '<button type="button" name="edit_Class1" class="btn btn-primary btn-sm edit_Class1" id="'.$row["Class1_id"].'">Edit</button>';
			$sub_array[] = '<button type="button" name="delete_Class1" class="btn btn-danger btn-sm delete_Class1" id="'.$row["Class1_id"].'">Delete</button>';
			$data[] = $sub_array;
		}

		$output = array(
			"draw"			=>	intval($_POST["draw"]),
			"recordsTotal"		=> 	$filtered_rows,
			"recordsFiltered"	=>	get_total_records($connect, 'tbl_Class1'),
			"data"				=>	$data
		);

		
	}
	if($_POST["action"] == 'Add' || $_POST["action"] == "Edit")
	{
		$Class1_name = '';
		$error_Class1_name = '';
		$error = 0;
		if(empty($_POST["Class1_name"]))
		{
			$error_Class1_name = 'Class1 Name is required';
			$error++;
		}
		else
		{
			$Class1_name = $_POST["Class1_name"];
		}
		if($error > 0)
		{
			$output = array(
				'error'							=>	true,
				'error_Class1_name'				=>	$error_Class1_name
			);
		}
		else
		{
			if($_POST["action"] == "Add")
			{
				$data = array(
					':Class1_name'				=>	$Class1_name
				);
				$query = "
				INSERT INTO tbl_Class1 
				(Class1_name) 
				SELECT * FROM (SELECT :Class1_name) as temp 
				WHERE NOT EXISTS (
					SELECT Class1_name FROM tbl_Class1 WHERE Class1_name = :Class1_name
				) LIMIT 1
				";
				$statement = $connect->prepare($query);
				if($statement->execute($data))
				{
					if($statement->rowCount() > 0)
					{
						$output = array(
							'success'		=>	'Data Added Successfully',
						);
					}
					else
					{
						$output = array(
							'error'					=>	true,
							'error_Class1_name'		=>	'Class1 Name Already Exists'
						);
					}
				}
			}
			if($_POST["action"] == "Edit")
			{
				$data = array(
					':Class1_name'			=>	$Class1_name,
					':Class1_id'				=>	$_POST["Class1_id"]
				);

				$query = "
				UPDATE tbl_Class1 
				SET Class1_name = :Class1_name 
				WHERE Class1_id = :Class1_id
				";
				$statement = $connect->prepare($query);
				if($statement->execute($data))
				{
					$output = array(
						'success'		=>	'Data Updated Successfully',
					);
				}
			}
		}
	}

	if($_POST["action"] == "edit_fetch")
	{
		$query = "
		SELECT * FROM tbl_Class1 WHERE Class1_id = '".$_POST["Class1_id"]."'
		";
		$statement = $connect->prepare($query);
		if($statement->execute())
		{
			$result = $statement->fetchAll();
			foreach($result as $row)
			{
				$output["Class1_name"] = $row["Class1_name"];
				$output["Class1_id"] = $row["Class1_id"];
			}
		}
	}

	if($_POST["action"] == "delete")
	{
		$query = "
		DELETE FROM tbl_Class1 
		WHERE Class1_id = '".$_POST["Class1_id"]."'
		";
		$statement = $connect->prepare($query);
		if($statement->execute())
		{
			echo 'Data Deleted Successfully';
		}
	}

	echo json_encode($output);
}

?>