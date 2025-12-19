<?php

$servername = "127.0.0.1";
$username = "root";
$password = "admin1234";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error) . "\n";
}
echo "Connected successfully\n";

$sql = "CREATE DATABASE IF NOT EXISTS Employee";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully\n";
} else {
    echo "\nError creating database: " . $conn->error . "\n";
}

$conn->select_db("Employee");

$employees = "CREATE TABLE IF NOT EXISTS employees (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(30) NOT NULL,
    last_name VARCHAR(30) NOT NULL,
    department_id INT(3)
)";

if ($conn->query($employees) === TRUE) {
    echo "Table Employees created successfully\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

$departments = "CREATE TABLE IF NOT EXISTS departments (
    id INT(3) PRIMARY KEY,
    department_name VARCHAR(30) NOT NULL
)";

if ($conn->query($departments) === TRUE) {
    echo "Table Departments created successfully\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

$salary = "CREATE TABLE IF NOT EXISTS salaries (
    employee_id INT(6) PRIMARY KEY,
    salary INT(6) NOT NULL,
    effective_date DATE NOT NULL
)";

if ($conn->query($salary) === TRUE) {
    echo "Table Salaries created successfully\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

// 1. Insert Departments
$insert_depts = "INSERT IGNORE INTO departments (id, department_name) VALUES 
    (1, 'Sistemas'),
    (2, 'Recursos Humanos'),
    (3, 'Ventas'),
    (4, 'Marketing')";

if ($conn->query($insert_depts) === TRUE) {
    echo "Departments data inserted successfully\n";
}

// 2. Insert Employees
$insert_employees = "INSERT IGNORE INTO employees (id, first_name, last_name, department_id) VALUES 
    (1, 'Rodrigo', 'Sanz', 1),
    (2, 'Maria', 'Gomez', 1),
    (3, 'Juan', 'Perez', 2),
    (4, 'Ana', 'Lopez', 3),
    (5, 'Carlos', 'Ruiz', 4)";

if ($conn->query($insert_employees) === TRUE) {
    echo "Employees data inserted successfully\n";
}

// 3. Insert Salaries
$insert_salaries = "INSERT IGNORE INTO salaries (employeer_id, salary, effective_date) VALUES 
    (1, 55000, '2023-01-01'),
    (2, 60000, '2023-02-15'),
    (3, 45000, '2023-03-10'),
    (4, 48000, '2023-01-20'),
    (5, 52000, '2023-04-05')";

if ($conn->query($insert_salaries) === TRUE) {
    echo "Salary data inserted successfully\n";
}

$conn->close();

?>