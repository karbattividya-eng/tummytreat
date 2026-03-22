<?php

session_start();

date_default_timezone_set('Asia/kolkata');

class db_functions
 {
	function __construct()
	{
		//database connection_aborted
		$this->con = new mysqli("localhost","root","","tummytreat2");
	}
 

   function save_registration($var_full_name, $var_mob_no, $var_email_id, $var_pwd, $var_city)
   {
		$date = date("Y-m-d");
		$time = date("h:i:s a");
		
		if($stmt = $this->con->prepare("INSERT INTO `registration`(`id`, `full_name`, `mob_no`, `email_id`, `pwd`, `city`, `date`, `time`) VALUES (?,?,?,?,?,?,?)"))
	    
		{
			$stmt->bind_param("sssssss",$var_full_name,$var_mob_no,$var_email_id,$var_pwd,$city,$date,$time);
			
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

	 
 
	
	
	}

	
 
 
?>



















