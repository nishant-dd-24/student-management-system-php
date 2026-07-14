$errors = [];

if(empty($name)) {
$errors[] = "Name is required.";
}
if(!is_numeric($age) || $age<=0) {
$errors[] = "Please enter a valid age.";
}
if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$errors[] = "Please enter a valid email address.";
}
if(empty($course)) {
$errors[] = "Course is required.";
}

foreach ($errors as $error) {
echo "<p>$error</p>";
}