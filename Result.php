<?php

error_reporting(0); // Suppress error reporting

class Result
{
	 public $id;
	 public $name;
	 public $batch;

	 // Constructor to initialize values and call result method
	 public function __construct($id, $name, $batch)
	 {
	 	$this->id = $_POST['id']; // Get ID from form input
	 	$this->name = $name;
	 	$this->batch = $batch;
	 	$this->result($this->id); // Call result function with ID
	 }

	 // Function to read and show result from file
	 public function result($id)
	 {
	 	$file = fopen('result.txt', 'r'); // Open result.txt in read mode

	 	while (!feof($file)) // Loop through file until end
	 	{
	 	    $data = fgets($file); // Read a line
	 	    $marks = explode("=",$data); // Split line by "="

	 	    if($id == $marks[0]) // If ID matches
	 	    {
	 	    	// Display name, ID, batch and marks
	 	    	echo "Name: ".$marks[1]." "."ID:".$this->id.", Batch: ".$this->batch." has got ".$marks[2]." marks";
	 	    }
	 	}
	 }
}

?>

<!DOCTYPE html>
<html>
<head>
	<title>Student Result</title>
</head>
<body>

	<!-- Form to enter student ID -->
	<form method="post" action="">
		Enter ID:<input type="text" name="id"><br><br>
		<input type="submit" name="submit" value="Show Result">
	</form>

	<?php
		// Create Result object with hardcoded name and batch
		$obj = new Result($id,$name,64);
	?>

</body>
</html>
