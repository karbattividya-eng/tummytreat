<?php

// Only start session if one doesn't already exist
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/kolkata');

class db_functions
 {
	function __construct()
	{
		//database connection
		$this->con = new mysqli("localhost","root","","tummytreat2");
		
		// Check connection
		if ($this->con->connect_error) {
			error_log("Database connection failed: " . $this->con->connect_error);
		}
	}
 

   function save_registration($var_full_name, $var_mob_no, $var_email_id, $var_pwd, $var_city)
   {
		$date = date("Y-m-d");
		$time = date("h:i:s a");
		
		if($stmt = $this->con->prepare("INSERT INTO `registration`(`full_name`, `mob_no`, `email_id`, `pwd`, `city`, `date`, `time`) VALUES (?,?,?,?,?,?,?)"))
	    
		{
			$stmt->bind_param("sssssss", $var_full_name, $var_mob_no, $var_email_id, $var_pwd, $var_city, $date, $time);
			
			if($stmt->execute())
			{
				return true;
			}
			return false;
				
		}
		

     }
   
	
	public function save_contact_us($var_full_name,$var_mobile_no,$var_address,$var_msg)
	 {
		 $date = date("Y-m-d");
		 $time = date("h:i:s a");
		 
		 if($stmt = $this->con->prepare("INSERT INTO `contact_us`( `full_name`, `mobile_no`, `address`, `msg`, `date`, `time`) VALUES (?,?,?,?,?,?)"))
		 
		 {
			 $stmt->bind_param("ssssss",$var_full_name,$var_mobile_no,$var_address,$var_msg,$date,$time);
			 
			 if($stmt->execute())
			 {
				 return true;
			 }
			 return false;
				 
		 }
		 
	 }

	 
 // Function to update password
 public function updatePassword($mob_no, $new_password) {
	// Hash the new password
	$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
	
	if($stmt = $this->con->prepare("UPDATE registration SET pwd = ? WHERE mob_no = ?")) {
		$stmt->bind_param("ss", $hashed_password, $mob_no);
		
		if($stmt->execute()) {
			return true;
		}
		return false;
	}
	return false;
}

	// Function to check if mobile number exists
	public function checkMobileNumber($mob_no) {
		if($stmt = $this->con->prepare("SELECT id FROM registration WHERE mob_no = ?")) {
			$stmt->bind_param("s", $mob_no);
			$stmt->execute();
			$stmt->store_result();
			
			if($stmt->num_rows > 0) {
				return true;
			}
			return false;
		}
		return false;
	}
	
	// Function to get contact us messages
	public function get_contact_messages($limit = null) {
		$sql = "SELECT * FROM contact_us ORDER BY date DESC, time DESC";
		
		if ($limit !== null && is_numeric($limit)) {
			$sql .= " LIMIT " . (int)$limit;
		}
		
		$result = $this->con->query($sql);
		$messages = [];
		
		if ($result && $result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
				$messages[] = $row;
			}
		}
		
		return $messages;
	}

	// Function to get unread contact message count
	public function get_unread_message_count() {
		$sql = "SELECT COUNT(*) as count FROM contact_us WHERE is_read = 0";
		$result = $this->con->query($sql);
		
		if ($result && $result->num_rows > 0) {
			return $result->fetch_assoc()['count'];
		}
		
		return 0;
	}

	// Function to mark message as read
	public function mark_message_as_read($message_id) {
		if($stmt = $this->con->prepare("UPDATE contact_us SET is_read = 1 WHERE id = ?")) {
			$stmt->bind_param("i", $message_id);
			
			if($stmt->execute()) {
				return true;
			}
			return false;
		}
		return false;
	}

	// Function to delete a message
	public function delete_message($message_id) {
		if($stmt = $this->con->prepare("DELETE FROM contact_us WHERE id = ?")) {
			$stmt->bind_param("i", $message_id);
			
			if($stmt->execute()) {
				return true;
			}
			return false;
		}
		return false;
	}
	
 }

	
	
 
?>



















