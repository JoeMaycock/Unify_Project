<?php
session_start();
include("connection.php");

// https://www.geeksforgeeks.org/php/how-to-parse-a-json-file-in-php/
$json = file_get_contents('UK0002.json');

if ($json === false) {
    die('Error reading the JSON file');
}

$json_data = json_decode($json);

// https://dev.to/webdeasy/json-in-javascript-and-php-read-get-send-convert-basics-1cf6
// https://stackoverflow.com/questions/10758897/parsing-json-array-with-php-foreach

foreach($json_data->pages->Courses->undergrad->courseGroups as $under)
    {
        foreach($under->courses as $course) {
            $name = $course->title;
            $qualification = $course->qualification;
            $length = $course->duration;
            $points = $course->ucasPoints;
            
            $sql = "INSERT INTO Course (CourseName, CourseQualification, CourseLength, UcasPoints, UniID)
            VALUES ('$name', '$qualification', '$length', '$points', '$uniID')";
        }
    }

foreach($json_data->pages->Courses->postgrad->courseGroups as $post)
    {
        foreach($post->courses as $postCourse) {
            echo $postCourse->title;
            echo $postCourse->qualification;
            echo $postCourse->duration;
            echo $postCourse->ucasPoints;
        }  
    }

$conn->query($sql);

$conn->close();
?>
