<?php
include("../config/config.php");

$password = password_hash("123456", PASSWORD_DEFAULT);

$teachers = [
["Prof. Aman Singh","aman@jd.com"],
["Prof. Rasika Samrit","rasika@jd.com"],
["Prof. Shreya Dhoke","shreya@jd.com"],
["Prof. Vanish Barewar","vanish@jd.com"],
["Prof. Rutuja Gautam","rutuja@jd.com"],
["Prof. Chitra Malode","chitra@jd.com"],
["Prof. Saurabh Hedau","saurabh@jd.com"],
["Prof. Rahul Ingle","rahul@jd.com"]
];

foreach($teachers as $t){

$name=$t[0];
$email=$t[1];

mysqli_query($conn,"
INSERT INTO users(full_name,email,password,role)
SELECT '$name','$email','$password','teacher'
WHERE NOT EXISTS(
SELECT 1 FROM users WHERE email='$email'
)");
}

echo "Teachers Created Successfully";
?>