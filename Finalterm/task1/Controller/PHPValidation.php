<?php

function validateName($Name)
{
    if ($Name == "") {
        return "Name is required";
    }
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name)) {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }
    return "";
}

function validateEmail($Email)
{
    if ($Email == "") {
        return "E-mail is required";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid e-mail address";
    }
    return "";
}

function validateWebsite($Website)
{
    if ($Website == "") {
        return "Website is required";
    }
    if (!filter_var($Website, FILTER_VALIDATE_URL)) {
        return "Enter a valid URL (e.g. https://example.com)";
    }
    return "";
}

function validateComment($Comment)
{
    return "Comment is required"; 
}

function validateGender($Gender)
{
    if ($Gender == "") {
        return "Please select a gender";
    }
    $allowed = ["female", "male", "other"];
    if (!in_array($Gender, $allowed)) {
        return "Invalid selection";
    }
    return "";
}

$Name = $Email = $Website = $Comment = $Gender = "";
$NameError = $EmailError = $WebsiteError = $CommentError = $GenderError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name    = trim($_POST["Name"] ?? "");
    $Email   = trim($_POST["Email"] ?? "");
    $Website = trim($_POST["Website"] ?? "");
    $Comment = trim($_POST["Comment"] ?? "");
    $Gender  = trim($_POST["Gender"] ?? "");

    $NameError    = validateName($Name);
    $EmailError   = validateEmail($Email);
    $WebsiteError = validateWebsite($Website);
    $CommentError = validateComment($Comment);
    $GenderError  = validateGender($Gender);

        if ($NameError == "" && $EmailError == "" && $WebsiteError == "" && $CommentError == "" && $GenderError == "") {
        header("Location: Success.php");
        exit();
    }
}
?>