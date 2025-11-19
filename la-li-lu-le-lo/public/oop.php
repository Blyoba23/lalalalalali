<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Models\Student;
use App\Models\Teacher;

$student = new Student("Єгор", "egor@example.com");
$student->setGroup("KN-24");

$teacher = new Teacher("Іван Петрович", "petrovich@example.com");
$teacher->setSubject("PHP");

echo "<h3>Студент:</h3>";
echo "Ім'я: {$student->getName()}<br>";
echo "Email: {$student->getEmail()}<br>";
echo "Роль: {$student->getRole()}<br>";
echo "Група: {$student->getGroup()}<br><br>";

echo "<h3>Викладач:</h3>";
echo "Ім'я: {$teacher->getName()}<br>";
echo "Email: {$teacher->getEmail()}<br>";
echo "Роль: {$teacher->getRole()}<br>";
echo "Предмет: {$teacher->getSubject()}<br>";
