	<?php include 'includes/header.php'; ?> <!-- Header include -->
		
	<?php include 'includes/db_connect.php'; ?> <!-- Connecting to 'bwardwell_db' database -->

<?php


$field='course_id'; // First field
$sort='ASC';
if(isset($_GET['sorting']))
{
  if($_GET['sorting']=='ASC')
  {
  $sort='DESC';
  }
  else
  {
    $sort='ASC';
  }
}
if($_GET['field']=='course_id')
{
   $field = "course_id";
}
elseif($_GET['field']=='course_code')
{
   $field = "course_code";
}
elseif($_GET['course_code']=='course_code')
{
   $field="course_code";
}
$viewQuery = "SELECT course_id, course_code, course_title FROM courses ORDER BY $field $sort";
$result = mysql_query($viewQuery) or die(mysql_error());
echo'<table border="1">';
echo'<th><a href="table1.php?sorting='.$sort.'&field=course_id">Course ID</a></th>
     <th><a href="table1.php?sorting='.$sort.'&field=course_code">Course Code</a></th>
<th><a href="table1.php?sorting='.$sort.'&field=course_title">Course Title</a></th>';
while($row = mysql_fetch_array($result))
{
echo'<tr><td>'.$row['course_code'].'</td><td>'.$row['course_code'].'</td><td>'.$row['course_title'].'</td></tr>';
}
echo'</table>';
?>


