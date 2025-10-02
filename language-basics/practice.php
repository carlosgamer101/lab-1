<?php
$name = "Alice";
$age = 30;

echo "<h1> Hello, $name! </h1>";
echo "<p> You are $age years old. </p>";

$string = "Hello, World!";
echo " <p> $string </p> ";

// echo 'niaje mkuu';

$fruits = ["Apple", "Banana", "Cherry"];
sort($fruits);
$fruits2 = array("Mango", "Orange", "Pineapple");
echo "<p>$fruits[0] and $fruits2[1] are my favorite fruits.</p>";

$fruits[] = "Grapes";
echo "<p> Now I also like $fruits[3]. </p>";

$person = [
    "name" => "Bob",
    "age" => 25,
    "city" => "New York"
];
echo "<p> My name is {$person['name']}, I am {$person['age']} years old and I live in {$person['city']}. </p>";

$users = [
    ["name" => "Charlie", "age" => 28],
    ["name" => "Diana", "age" => 22],
    ["name" => "Eve", "age" => 35]
];

echo $users[1]['name'] . " is " . $users[1]['age'] . " years old."; // Outputs: Diana is 22 years old.

$mwaka = 20;

if ($mwaka < 18) {
    echo "<p> You are a minor. </p>";
} elseif ($mwaka >= 18 && $mwaka < 65) {
    echo "<p> You are an adult. </p>";
} else {
    echo "<p> You are a senior citizen. </p>";
}

$day = "Monday";

switch ($day) {
    case "Monday":
        echo "<p> Start of the work week. </p>";
        break;
    case "Friday":
        echo "<p> Last day of the work week. </p>";
        break;
    case "Saturday":
        echo "<p> sherehee </p>";
        break;
    case "Sunday":
        echo "<p> Church o'clock </p>";
        break;
    default:
        echo "<p> Just another weekday. </p>";
        break;
}

for ($i = 1; $i <= 5; $i++) {
    echo "<p> This is iteration number $i. </p>";
}

function greet(){
    echo "<p> Hello from the greet function! </p>";
}
greet();

function name($name){
    echo "<p> Hello, $name! </p>";
}
name("Frank");

function add($a, $b){
    return $a + $b;
}
$sum = add(5, 10);
echo "<p> The sum of 5 and 10 is $sum. </p>";