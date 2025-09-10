
<?php
$name=$email=$date=$issue=$image=$id="";
$name_error = $email_error = $date_error=$issue_error=$image_error=$id_error="";
$valid_extension =['jpg'];

if($_SERVER["REQUEST_METHOD"] ==="POST")
{
    $name = $_POST["name"]??"";
    $email = $_POST["email"]??"";
    $date=$_POST["date"]??"";
    $issue=$_POST["issue"]??"";
    $id=$_POST["id"]??"";


    if($name ==="")
    {
        $name_error = "Name is required!";

    }
    if($email ==="")
        {
        $email_error="Email is required";
        }
        else{
            if (filter_var($email,FILTER_VALIDATE_EMAIL))
            {
                $email_error ="";
            }else{
                $email_error="Invalid Email!";
            }
        }
       if($id ==="")
    {
        $id_error = "Product Name or ID is required!";

    }

    if (empty($date))
    {
        $date_error=" Purchase date is required";
    }
    if(empty($issue))
    {
        $issue_error="issue is required";
    }
    if (!isset($_FILES["image"])|| $_FILES["image"]["error"]!==UPLOAD_ERR_OK ){
        $image_error = "image is not uploded or uplode error";
    }
    else{
        $file_temp=$_FILES["image"] ["tmp_name"];
        $file_name=$_FILES["image"] ["name"];
        $file_ext= strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        if (!in_array($file_ext,$valid_extension)){
            $image_error="invalid file type". $file_ext . " valid file extensions are" . implode('|',$valid_extension);
            
        } else{
            $image=$file_name;
        }
    }

}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Product Complaint Form</h2>
    <br>
    <form action="" method="POST" enctype="multipart/form-data" novalidate>
       <div >
         <p>Full Name: </p> <input type="text" name="name"> <br>
           <?php if ($name_error):?>
            <span style="color:red"> <?php echo $name_error?> </span> 
             <?php endif;?>
       </div>

        <div>
           <p> Email Address:</p>  <input type="email" name="email"> <br>
            <?php if ($email_error):?>
            <span style="color:red"> <?php echo $email_error?> </span> 
             <?php endif;?>
        </div>

        <div>
         <p>Product Name or ID: </p> <input type="text" name="id"> <br> 
           <?php if ($id_error):?>
            <span style="color:red"> <?php echo $id_error?> </span> 
             <?php endif;?>
       </div>



        <div>
            <p>date of Purchase: </p>
            <input type="date" name="date"> <br>
              <?php if ($date_error):?>
            <span style="color:red"> <?php echo $date_error?> </span> 
             <?php endif;?>
        </div>

        <div>
            <p>descride your issue:</p> 
            <textarea name="issue"></textarea> <br>
                <?php if ($issue_error):?>
            <span style="color:red"> <?php echo $issue_error?> </span> 
             <?php endif;?>
        </div>

        <div>
            <p>uplode Picture of damaged Product :</p> 
            <input type="file" name="image"> <br>

              <?php if ($image_error):?>
            <span style="color:red"> <?php echo $image_error?> </span> 
             <?php endif;?>
        </div><br> <br>

        <div>
            <button type="submit">submit Complaint</button>
        </div>


    </form>
    <?php
        if (!empty($name) && !empty($email) && !empty($date) && !empty($issue) && !empty($image))
        {
                        echo"your complaint is successfully submitted!";

        }
    ?>
</body>
</html>