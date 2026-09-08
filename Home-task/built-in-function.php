<?php

// 1. string function

$text = " Hello World! ";

// strlen() - finds the length of a string
echo strlen($text);

// str_word_count() - counts the number of words
echo str_word_count($text);

// str_contains() - checks if a string contains a word
if (str_contains($text, "World")) {
    echo "Found!";
}

// strpos() - finds the position of a word
echo strpos($text, "World");

// strtoupper() - changes the string to uppercase
echo strtoupper($text);

// strtolower() - changes the string to lowercase
echo strtolower($text);

// str_replace() - replaces a word with another word
echo str_replace("World", "PHP", $text);

// strrev() - reverses the string
echo strrev($text);

// trim() - removes extra spaces from both sides
$cleanText = trim($text);

// explode() - converts a string into an array
$arr = explode(" ", $cleanText);

// implode() - joins array elements into a string
echo implode("-", $arr);

// substr() - gets a part of a string
echo substr($cleanText, 0, 5);


// 2. data type and math functions 

$num = 42;
$floatNum = 3.14;

// is_int() - checks if the value is an integer
if (is_int($num)) {
    echo "It's an integer";
}

// is_float() - checks if the value is a float
if (is_float($floatNum)) {
    echo "It's a float";
}

// is_nan() - checks if the value is Not a Number
echo is_nan(acos(8));

// is_numeric() - checks if the value is numeric
if (is_numeric("100")) {
    echo "It's numeric";
}

// round() - rounds a decimal number
echo round(3.6);

// define() - creates a constant
define("SITE_NAME", "My PHP App");
echo SITE_NAME;


// 3. data and time function

// date() - shows the current date and time
echo date("Y-m-d H:i:s");

// strtotime() - converts a date string into a timestamp
$timestamp = strtotime("+1 day");

// time() - returns the current timestamp
echo time();

// sets the timezone
date_default_timezone_set("Asia/Dhaka");

// shows the current timezone
echo date_default_timezone_get();


// 4. file inclusion

// include - adds another PHP file
// include 'header.php';

// require - adds another PHP file and stops if the file is missing
// require 'config.php';


// 5. json function 

$data = [
    "name" => "Nayem",
    "role" => "Developer"
];

// json_encode() - converts an array into JSON
$jsonString = json_encode($data);
echo $jsonString;

// json_decode() - converts JSON back into a PHP array
$parsedData = json_decode($jsonString, true);


// 6. array function

// array() - creates an array
$numbers = array(10, 20, 30, 40);

// array_keys() - gets all the keys of an array
$keys = array_keys($data);

// array_merge() - combines two arrays
$merged = array_merge($numbers, [50, 60]);

// array_push() - adds a new value at the end
array_push($numbers, 50);

// array_reverse() - reverses the array
$reversed = array_reverse($numbers);

// sizeof() - counts the array elements
echo sizeof($numbers);

// count() - counts the array elements
echo count($numbers);

// sort() - sorts the array in ascending order
sort($numbers);

?>
