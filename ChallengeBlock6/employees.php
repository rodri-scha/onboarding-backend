<?php

$servername = "127.0.0.1";
$username = "root";
$password = "admin1234";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error) . "\n";
}
echo "Connected successfully\n";

$conn->select_db("Employee");


# Employees with salary higher than $50.000
$employees_high_salary = "SELECT employees.first_name,employees.last_name, salaries.salary
  FROM employees
  INNER JOIN salaries
  ON employees.id = salaries.employeer_id
  WHERE salaries.salary > '50000';";

$result = $conn->query($employees_high_salary);

if ($result->num_rows > 0) {
    echo "\n--- Employees and their salaries ---\n";
    while($row = $result->fetch_assoc()) {
        echo "Full Name: " . $row["first_name"] . " " . $row["last_name"] . " | Salary: $" . $row["salary"] . "\n";
    }
} else {
    echo "No results found.\n";
}

# Count Employee per department

$number_employees_per_department = "SELECT department_id, COUNT(*) as total FROM employees GROUP BY department_id";
$result = $conn->query($number_employees_per_department);

echo "--- Number of employees per department ---\n";
while($row = $result->fetch_assoc()) {
    echo "Deptartment ID: " . $row['department_id'] . " | Employees: " . $row['total'] . "\n";
}

# Best paid employee

$best_paid_employee = "SELECT employees.first_name,employees.last_name, salaries.salary
  FROM employees
  INNER JOIN salaries
  ON employees.id = salaries.employeer_id
  ORDER BY salaries.salary DESC LIMIT 1;";

echo "--- Best paid Employee ---\n";
$result = $conn->query($best_paid_employee);
while($row = $result->fetch_assoc()) {
    echo "Full Name: " . $row["first_name"] . " " . $row["last_name"] . " | Salary: $" . $row["salary"] . "\n";
}

$conn->close();

?>