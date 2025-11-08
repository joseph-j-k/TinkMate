<option>--Select--</option>
        <?php
		include("../Connection/Connection.php");
		$selqry="select * from tbl_place where district_id='".$_GET['did']."'";
		$rev=$Con->query($selqry);
		while($data=$rev->fetch_assoc())
		{
		?>
        <option value="<?php echo $data['place_id'];?>"><?php echo $data['place_name'];?></option>
<?php
		}
?>